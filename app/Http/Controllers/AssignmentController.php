<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\ClassModel;
use App\Models\Student;
// Di bagian atas file AssignmentController.php
use App\Models\User;
use App\Models\StudentAssignment;
use App\Models\StudentPoint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    // Menampilkan daftar tugas di kelas
public function index(ClassModel $class)
    {
        // 1. Ambil semua materi untuk kelas ini, diurutkan dari yang terbaru.
        $materials = $class->materials()->latest()->get();

        // 2. Ambil semua tugas, dan muat data submission milik siswa yang sedang login.
        // Ini berguna untuk menandai tugas mana yang sudah dikerjakan.
        $assignments = $class->assignments()
                            ->with(['submissions' => function($query) {
                                // Pastikan user memiliki profil siswa sebelum menjalankan query
                                if (Auth::user() && Auth::user()->student) {
                                    $query->where('student_id', Auth::user()->student->id);
                                }
                            }])
                            ->latest()
                            ->get();
        
        // 3. Ambil data diskusi dengan paginasi, beserta data pembuat dan jumlah balasan.
        $discussions = $class->discussions() // Menggunakan relasi dari model Class
                            ->with(['user', 'replies'])
                            ->withCount('replies')
                            ->latest()
                            ->paginate(10);
        
        // 4. Kirim semua data ke view.
        // Nama view 'materials.index' digunakan sesuai contoh Anda.
        return view('materials.index', compact(
            'class', 
            'materials', 
            'assignments', 
            'discussions'
        ));
    }
    // Form buat tugas baru
    public function create(ClassModel $class)
    {
        return view('assignments.create', compact('class'));
    }

    // Simpan tugas baru
    public function store(Request $request, ClassModel $class)
    {
        if ($request->has('questions')) {
            return app(QuizController::class)->store($request, $class);
        }
            $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:assignment,quiz',
            'due_date' => 'required|date',
            'total_points' => 'required|integer|min:1'
        ]);

        Assignment::create([
            'class_id' => $class->id,
            'teacher_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'type' => $request->type,
            'due_date' => $request->due_date,
            'total_points' => $request->total_points,
            'is_group_assignment' => $request->boolean('is_group_assignment'),
        ]);

        return redirect()->route('classes.assignments.index', $class)
            ->with('success', 'Tugas berhasil dibuat!');
    }

    // Detail tugas
    public function show(ClassModel $class, Assignment $assignment)
    {
        $user = Auth::user();
        $submission = null;
        $submissions = collect(); // Default ke koleksi kosong

        // Jika yang login adalah siswa, ambil data submission miliknya
        if ($user->role === 'student' && $user->student) {
            $submission = $assignment->submissions()
                                    ->where('student_id', $user->student->id)
                                    ->first();
        } 
        // Jika guru atau admin, ambil semua data submission untuk tugas ini
        else {
            $submissions = $assignment->submissions()
                                    ->with('student') // Eager loading untuk efisiensi
                                    ->latest('submitted_at')
                                    ->get();
        }

        return view('assignments.show', compact('class', 'assignment', 'submission', 'submissions'));
    }

    // Form submit jawaban
    public function submit(ClassModel $class, Assignment $assignment)
    {
        if ($assignment->isSubmittedByStudent(Auth::id())) {
            return redirect()->route('classes.assignments.show', [$class, $assignment])
                ->with('error', 'Anda sudah mengumpulkan tugas ini!');
        }

        return view('assignments.submit', compact('class', 'assignment'));
    }

    // Proses submit jawaban
    public function storeSubmission(Request $request, ClassModel $class, Assignment $assignment)
    {
        $user = Auth::user();

        // Pastikan user adalah seorang siswa
        if (!$user->student) {
            return back()->with('error', 'Hanya siswa yang bisa mengumpulkan tugas.');
        }

        // Gunakan student_id untuk pengecekan, bukan user_id
        if ($assignment->isSubmittedByStudent($user->student->id)) {
            return back()->with('error', 'Anda sudah mengumpulkan tugas ini!');
        }

        $request->validate([
            'answer' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,txt|max:10240' // 10MB
        ]);

        DB::transaction(function () use ($request, $assignment, $class, $user) {
            $filePath = null;
            if ($request->hasFile('file')) {
                $filePath = $request->file('file')->store('submissions/files', 'public');
            }
            
            // Buat submission menggunakan student_id
            StudentAssignment::create([
                'assignment_id' => $assignment->id,
                'student_id' => $user->student->id, // <-- DIPERBAIKI
                'answer' => $request->answer,
                'file_path' => $filePath,
                'submitted_at' => now()
            ]);

            // --- BLOK LOGIKA POIN YANG DIPERBAIKI ---

            // 1. Ambil record poin siswa yang sebenarnya, bukan hanya jumlahnya
            $pointRecord = \App\Models\StudentPoint::firstOrCreate(
                [
                    'student_id' => $user->student->id,
                    'class_id' => $class->id
                ],
                ['points' => 0, 'level' => 1]
            );

            $oldLevel = $pointRecord->level;
            
            // 2. Tentukan poin yang didapat
            $pointsEarned = 50; // Poin dasar untuk mengumpulkan tugas

            // 3. Tambahkan poin ke record
            $pointRecord->increment('points', $pointsEarned);
            
            // 4. Hitung dan perbarui level
            $newLevel = \App\Models\StudentPoint::calculateLevel($pointRecord->points);
            $pointRecord->update(['level' => $newLevel]);
            
            // 5. Catat aktivitas melalui relasi student
            $user->student->activities()->create([ // <-- DIPERBAIKI
                'class_id' => $class->id,
                'activity_type' => 'assignment_submission',
                'description' => 'Mengumpulkan tugas: ' . $assignment->title,
                'points' => $pointsEarned
            ]);

            // --- AKHIR BLOK LOGIKA POIN ---

            // Cek dan berikan badge
            \App\Services\BadgeService::checkAndAwardBadges($user, $class->id);
            \App\Services\BadgeService::awardAssignmentBadge($user, $class->id, $assignment->id);
            
            // Badge khusus untuk pengumpulan lebih awal
            if ($assignment->due_date && now()->lt($assignment->due_date)) {
                \App\Services\BadgeService::awardEarlySubmissionBadge($user, $class->id);
            }

            // Cek kenaikan level
            if ($newLevel > $oldLevel) {
                event(new \App\Events\LevelUp($user, $class, $newLevel));
            }

            // Update leaderboard
            // event(new \App\Events\LeaderboardUpdated($class));
        });

        return redirect()->route('classes.assignments.show', [$class, $assignment])
                        ->with('success', 'Tugas berhasil dikumpulkan! Anda mendapat 50 poin!');
    }


    // Hapus tugas
    public function destroy(ClassModel $class, Assignment $assignment)
    {
        // Hapus file submission jika ada
        foreach ($assignment->submissions as $submission) {
            if ($submission->file_path) {
                Storage::disk('public')->delete($submission->file_path);
            }
        }

        $assignment->delete();

        return redirect()->route('classes.assignments.index', $class)
            ->with('success', 'Tugas berhasil dihapus!');
    }

    public function showSubmission(ClassModel $class, Assignment $assignment, StudentAssignment $submission)
    {
        // Pastikan submission yang diakses benar-benar milik tugas yang bersangkutan
        if ($submission->assignment_id != $assignment->id) {
            abort(404);
        }

        // Eager load relasi student dan user untuk ditampilkan di view
        $submission->load('student');

        // dd($submission);


        return view('assignments.grade', compact('class', 'assignment', 'submission'));
    }

/**
 * Menyimpan nilai untuk sebuah submission.
 *
 * @param Request $request
 * @param ClassModel $class
 * @param Assignment $assignment
 * @param StudentAssignment $submission
 * @return \Illuminate\Http\RedirectResponse
 */
public function gradeSubmission(Request $request, Assignment $assignment, StudentAssignment $submission)
{
    $request->validate([
        // Pastikan nilai adalah angka dan tidak melebihi nilai maksimal tugas
        'score' => 'required|numeric|min:0|max:' . $assignment->total_points,
    ]);

    DB::transaction(function () use ($request, $assignment, $submission) {
        // 1. Update nilai pada record submission utama.
        // Nilai ini akan sama untuk semua anggota kelompok.
        $submission->update([
            'score' => $request->score
        ]);

        // 2. Cek apakah ini tugas kelompok atau individu.
        if ($assignment->is_group_assignment) {
            // Jika TUGAS KELOMPOK:
            // Ambil semua anggota yang terhubung dengan submission ini.
            foreach ($submission->members as $member) {
                // Terapkan poin dan gamifikasi untuk SETIAP anggota.
                $this->applyGamification($member->user, $assignment, $request->score);
            }
        } else {
            // Jika TUGAS INDIVIDU:
            // Terapkan poin dan gamifikasi hanya untuk satu siswa.
            $this->applyGamification($submission->student->user, $assignment, $request->score);
        }
    });

    // Redirect kembali ke halaman detail tugas.
    return redirect()->route('classes.assignments.show', [$assignment->class, $assignment])
                     ->with('success', 'Tugas berhasil dinilai!');
}

/**
 * Helper terpusat untuk menerapkan poin, level, badge, dan event gamifikasi.
 * (Fungsi ini diasumsikan sudah ada dan benar di controller Anda)
 */
private function applyGamification(User $studentUser, Assignment $assignment, float $score)
{
    if (!$studentUser || !$studentUser->student) {
        return; // Lewati jika user atau profil siswa tidak ditemukan
    }

    $class = $assignment->class;
    
    $pointRecord = \App\Models\StudentPoint::firstOrCreate(
        ['student_id' => $studentUser->student->id, 'class_id' => $class->id],
        ['points' => 0, 'level' => 1]
    );

    $oldLevel = $pointRecord->level;
    $pointsEarned = $score * 2;

    $pointRecord->increment('points', $pointsEarned);
    
    $newLevel = \App\Models\StudentPoint::calculateLevel($pointRecord->points);
    $pointRecord->update(['level' => $newLevel]);
    
    $studentUser->student->activities()->create([
        'class_id' => $class->id,
        'activity_type' => 'assignment_graded',
        'description' => 'Tugas dinilai: ' . $assignment->title . ' - Nilai: ' . $score,
        'points' => $pointsEarned,
    ]);

    \App\Services\BadgeService::checkAndAwardBadges($studentUser, $class->id);

    if ($newLevel > $oldLevel) {
        event(new \App\Events\LevelUp($studentUser, $class, $newLevel));
    }

    // event(new \App\Events\LeaderboardUpdated($class));
}



public function submitGroupAssignment(ClassModel $class, Assignment $assignment)
{
    // Pastikan ini benar-benar tugas kelompok
    if (!$assignment->is_group_assignment) {
        abort(404);
    }

    // Ambil semua siswa di kelas tersebut untuk ditampilkan di dropdown
    $classStudents = $class->students()->with('user')->get();

    return view('assignments.submit-group', compact('class', 'assignment', 'classStudents'));
}

/**
 * Menyimpan submission untuk tugas kelompok.
 *
 * @param Request $request
 * @param ClassModel $class
 * @param Assignment $assignment
 * @return \Illuminate\Http\RedirectResponse
 */
public function storeGroupSubmission(Request $request, ClassModel $class, Assignment $assignment)
{
    $request->validate([
        'answer' => 'nullable|string',
        'file' => 'nullable|file|mimes:pdf,doc,docx,txt|max:10240', // 10MB
        'members' => 'required|array|min:1', // Validasi anggota kelompok
        'members.*' => 'exists:students,id' // Pastikan ID siswa valid
    ]);

    DB::transaction(function () use ($request, $assignment, $class) {
        $user = Auth::user();
        $filePath = null;

        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('submissions/files', 'public');
        }
        
        // 1. Buat submission utama
        $submission = StudentAssignment::create([
            'assignment_id' => $assignment->id,
            'student_id' => $user->student->id, // ID siswa yang mengumpulkan
            'answer' => $request->answer,
            'file_path' => $filePath,
            'submitted_at' => now()
        ]);

        // 2. Hubungkan submission ini ke semua anggota kelompok yang dipilih
        $submission->members()->attach($request->members);

        // 3. (Opsional) Terapkan gamifikasi awal untuk pengumpulan
        // Di sini kita hanya terapkan pada si pengumpul
        $this->applyInitialSubmissionGamification($user, $class, $assignment);
    });

    return redirect()->route('classes.assignments.show', [$class, $assignment])
                     ->with('success', 'Tugas kelompok berhasil dikumpulkan!');
}

/**
 * Helper untuk gamifikasi awal (hanya poin submit, tanpa nilai)
 */
private function applyInitialSubmissionGamification(\App\Models\User $user, ClassModel $class, Assignment $assignment)
{
    // Anda bisa menambahkan logika poin dasar untuk submit di sini jika perlu
    // Contoh: +10 poin karena telah mengumpulkan
}

public function createGroupAssignment($class_id)
{
    // Coba temukan kelas secara manual
    $class = \App\Models\ClassModel::find($class_id);

    // Hentikan eksekusi dan tampilkan hasilnya
    // Baris di bawah ini tidak akan dieksekusi untuk sementara
    return view('assignments.create-group', compact('class'));
}


}