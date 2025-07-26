<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\ClassModel;
use App\Models\QuizQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    // Menampilkan form buat kuis
    public function create(ClassModel $class)
    {
        return view('assignments.quiz-create', compact('class'));
    }

    // Menyimpan kuis baru
    public function store(Request $request, ClassModel $class)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
            'total_points' => 'required|integer|min:1',
            'questions' => 'required|array|min:1',
            'questions.*.question' => 'required|string',
            'questions.*.options' => 'required|array|min:2',
            'questions.*.correct_answer' => 'required|string',
            'questions.*.point_value' => 'required|integer|min:1'
        ]);

        DB::transaction(function () use ($request, $class) {
            $assignment = $class->assignments()->create([
                'teacher_id' => auth()->id(),
                'title' => $request->title,
                'description' => $request->description,
                'type' => 'quiz',
                'due_date' => $request->due_date,
                'total_points' => $request->total_points
            ]);

            foreach ($request->questions as $questionData) {
                $assignment->quizQuestions()->create([
                    'question' => $questionData['question'],
                    'options' => $questionData['options'],
                    'correct_answer' => $questionData['correct_answer'],
                    'point_value' => $questionData['point_value']
                ]);
            }
        });

        return redirect()->route('classes.assignments.index', $class)
            ->with('success', 'Kuis berhasil dibuat!');
    }

    // Menampilkan halaman kuis untuk siswa
    public function show(ClassModel $class, Assignment $assignment)
    {
        if ($assignment->type !== 'quiz') {
            abort(404);
        }

        $questions = $assignment->quizQuestions()->get();
        $submission = $assignment->submissions()
                               ->where('student_id', auth()->id())
                               ->first();

        return view('assignments.quiz-show', compact('class', 'assignment', 'questions', 'submission'));
    }

    // Submit jawaban kuis
 public function submit(Request $request, ClassModel $class, Assignment $assignment)
{
    if ($assignment->type !== 'quiz') {
        abort(404);
    }

    $user = auth()->user();

    // Pastikan user memiliki profil siswa
    if (!$user->student) {
        return back()->with('error', 'Hanya siswa yang bisa mengumpulkan kuis.');
    }

    // Gunakan student_id untuk pengecekan
    if ($assignment->isSubmittedByStudent($user->student->id)) {
        return back()->with('error', 'Anda sudah mengumpulkan kuis ini!');
    }

    $request->validate([
        'answers' => 'required|array',
        'answers.*' => 'sometimes|string|nullable' // Izinkan jawaban kosong
    ]);

    DB::transaction(function () use ($request, $assignment, $class, $user) {
        // Gunakan ID dari tabel students, bukan users
        $submission = $assignment->submissions()->create([
            'student_id' => $user->student->id,
            'submitted_at' => now()
        ]);

        $questions = $assignment->quizQuestions()->get();
        $score = 0;

        foreach ($questions as $question) {
            $answer = $request->answers[$question->id] ?? null;
            // Pengecekan jawaban tidak case-sensitive dan mengabaikan spasi
            $isCorrect = strtolower(trim($answer)) === strtolower(trim($question->correct_answer));

            $submission->quizAnswers()->create([
                'question_id' => $question->id,
                'answer' => $answer,
                'is_correct' => $isCorrect
            ]);

            if ($isCorrect) {
                $score += $question->point_value;
            }
        }

        // Hitung skor akhir
        $totalPossibleScore = $questions->sum('point_value');
        $finalScore = ($totalPossibleScore > 0) ? ($score / $totalPossibleScore) * $assignment->total_points : 0;
        $finalScore = round($finalScore, 2);

        $submission->update(['score' => $finalScore]);

        // --- BLOK LOGIKA POIN, LEVEL, DAN AKTIVITAS ---
        
        // 1. Cari atau buat record poin untuk siswa di kelas ini menggunakan student_id
        $pointRecord = \App\Models\StudentPoint::firstOrCreate(
            [
                'student_id' => $user->student->id, 
                'class_id' => $class->id
            ],
            ['points' => 0, 'level' => 1] // Nilai default jika baru dibuat
        );

        $oldLevel = $pointRecord->level;
        
        // 2. Hitung poin yang didapat dari kuis ini
        $pointsEarned = $finalScore * 2;

        // 3. Tambahkan poin ke record
        $pointRecord->increment('points', $pointsEarned);
        
        // 4. Hitung dan perbarui level
        $newLevel = \App\Models\StudentPoint::calculateLevel($pointRecord->points);
        $pointRecord->update(['level' => $newLevel]);
        
        // 5. Catat aktivitas (tetap menggunakan user_id karena berelasi dengan tabel users)
        $user->activities()->create([
            'class_id' => $class->id,
            'activity_type' => 'quiz_submission',
            'description' => 'Mengumpulkan kuis: ' . $assignment->title . ' - Nilai: ' . $finalScore,
            'points' => $pointsEarned
        ]);

        // --- AKHIR BLOK LOGIKA POIN ---

        // Cek dan berikan badge
        \App\Services\BadgeService::checkAndAwardBadges($user, $class->id);
        
        // Badge khusus untuk nilai sempurna
        if ($finalScore >= $assignment->total_points) {
            \App\Services\BadgeService::awardPerfectQuizBadge($user, $class->id);
        }

        // Cek kenaikan level
        if ($newLevel > $oldLevel) {
            event(new \App\Events\LevelUp($user, $class, $newLevel));
        }

      
    });

    return redirect()->route('classes.assignments.show', [$class, $assignment])
                     ->with('success', 'Kuis berhasil dikumpulkan!');
}


}