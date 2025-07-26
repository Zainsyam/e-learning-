<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\ClassModel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BadgeController extends Controller
{
    /**
     * Display a listing of the badges.
     */
    public function index()
    {
        $badges = Badge::latest()->paginate(10);
        return view('badges.index', compact('badges'));
    }

    /**
     * Show the form for creating a new badge.
     */
    public function create()
    {
        $criteriaTypes = [
            'points' => 'Total Poin',
            'level' => 'Level Tertentu',
            'assignment' => 'Menyelesaikan Tugas',
            'perfect_assignment' => 'Nilai Sempurna pada Tugas',
            'quiz' => 'Menyelesaikan Kuis',
            'perfect_quiz' => 'Nilai Sempurna pada Kuis',
            'early_submission' => 'Pengumpulan Awal',
            'discussion' => 'Partisipasi Diskusi',
            'other' => 'Kriteria Lain'
        ];

        return view('badges.create', compact('criteriaTypes'));
    }

    /**
     * Store a newly created badge in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:500',
            'criteria_type' => 'required|string',
            'criteria_value' => 'required|integer|min:0',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        DB::transaction(function () use ($validated, $request) {
            $imagePath = $request->file('image')->store('badges', 'public');

            Badge::create([
                'name' => $validated['name'],
                'description' => $validated['description'],
                'image_path' => $imagePath,
                'criteria_type' => $validated['criteria_type'],
                'criteria_value' => $validated['criteria_value']
            ]);
        });

        return redirect()->route('badges.index')
            ->with('success', 'Lencana berhasil dibuat!');
    }

    /**
     * Display the specified badge.
     */
// Di dalam file app/Http/Controllers/BadgeController.php

public function show(Badge $badge)
{
    // 1. Ambil data siswa yang dipaginasi seperti biasa
    $awardedStudents = $badge->students()
                           ->withPivot('class_id', 'awarded_at')
                           ->paginate(10);

    // 2. Ambil semua ID kelas yang unik dari hasil paginasi
    $classIds = $awardedStudents->pluck('pivot.class_id')->unique();

    // 3. Ambil semua data kelas yang relevan dalam SATU query
    $classes = \App\Models\ClassModel::whereIn('id', $classIds)->get()->keyBy('id');

    // 4. Lampirkan objek kelas ke setiap data pivot siswa
    foreach ($awardedStudents as $student) {
        if (isset($student->pivot->class_id)) {
            $student->pivot->class = $classes->get($student->pivot->class_id);
        }
    }

    return view('badges.show', compact('badge', 'awardedStudents'));
}

    /**
     * Show the form for editing the specified badge.
     */
    public function edit(Badge $badge)
    {
        $criteriaTypes = [
            'points' => 'Total Poin',
            'level' => 'Level Tertentu',
            'assignment' => 'Menyelesaikan Tugas',
            'perfect_assignment' => 'Nilai Sempurna pada Tugas',
            'quiz' => 'Menyelesaikan Kuis',
            'perfect_quiz' => 'Nilai Sempurna pada Kuis',
            'early_submission' => 'Pengumpulan Awal',
            'discussion' => 'Partisipasi Diskusi',
            'other' => 'Kriteria Lain'
        ];

        return view('badges.edit', compact('badge', 'criteriaTypes'));
    }

    /**
     * Update the specified badge in storage.
     */
    public function update(Request $request, Badge $badge)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:500',
            'criteria_type' => 'required|string',
            'criteria_value' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        DB::transaction(function () use ($validated, $request, $badge) {
            $updateData = [
                'name' => $validated['name'],
                'description' => $validated['description'],
                'criteria_type' => $validated['criteria_type'],
                'criteria_value' => $validated['criteria_value']
            ];

            if ($request->hasFile('image')) {
                Storage::disk('public')->delete($badge->image_path);
                $updateData['image_path'] = $request->file('image')->store('badges', 'public');
            }

            $badge->update($updateData);
        });

        return redirect()->route('badges.index')
            ->with('success', 'Lencana berhasil diperbarui!');
    }

    /**
     * Remove the specified badge from storage.
     */
    public function destroy(Badge $badge)
    {
        DB::transaction(function () use ($badge) {
            Storage::disk('public')->delete($badge->image_path);
            $badge->students()->detach();
            $badge->delete();
        });

        return redirect()->route('badges.index')
            ->with('success', 'Lencana berhasil dihapus!');
    }

    /**
     * Show the form for manually awarding a badge.
     */
    public function awardForm(Badge $badge)
    {
        $students = User::whereHas('student')->orderBy('name')->get();
        $classes = ClassModel::orderBy('name')->get();

        return view('badges.award', compact('badge', 'students', 'classes'));
    }

    /**
     * Manually award a badge to a student.
     */
    public function award(Request $request, Badge $badge)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'class_id' => 'required|exists:classes,id',
        ]);

        $user = User::find($validated['user_id']);

        if (!$user || !$user->student) {
            return back()->with('error', 'User yang dipilih bukan seorang siswa.');
        }
        
        $student = $user->student;

        $alreadyHasBadge = $student->badges()
                                ->where('badge_id', $badge->id)
                                ->wherePivot('class_id', $validated['class_id'])
                                ->exists();

        if ($alreadyHasBadge) {
            return back()->with('error', 'Siswa ini sudah memiliki lencana tersebut di kelas ini.');
        }

        $student->badges()->attach($badge->id, [
            'class_id' => $validated['class_id'],
            'awarded_at' => now(),
        ]);
        
        event(new \App\Events\BadgeAwarded($user, $badge, (int)$validated['class_id']));

        return redirect()->route('badges.show', $badge)->with('success', 'Lencana berhasil diberikan kepada siswa!');
    }

    /**
     * Revoke a badge from a student
     */
    public function revoke(Request $request, Badge $badge)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'class_id' => 'required|exists:classes,id'
        ]);

        $badge->students()->detach($request->student_id, ['class_id' => $request->class_id]);

        return back()->with('success', 'Lencana berhasil dicabut dari siswa!');
    }
}
