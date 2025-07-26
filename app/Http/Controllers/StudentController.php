<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use App\Models\ClassModel; // <-- DITAMBAHKAN: Import model Class
use App\Http\ViewModels\LeaderboardViewModel;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index()
    {
        // Eager load relasi user dan class untuk efisiensi
        $students = Student::with('user', 'class')->get();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        // Mengirim daftar kelas ke view untuk dropdown
        $classes = ClassModel::orderBy('name')->get();
        return view('students.create', compact('classes'));
    }

    public function store(Request $request)
    {
        // Validasi diubah dari 'kelas' menjadi 'class_id'
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'nisn' => 'required|unique:students,nisn',
            'class_id' => 'required|exists:classes,id', // <-- DIPERBAIKI
            'jurusan' => 'required|string|max:100',
            'tahun_masuk' => 'required|digits:4'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'student'
        ]);

        // Penyimpanan data diubah dari 'kelas' menjadi 'class_id'
        $user->student()->create([
            'nisn' => $request->nisn,
            'id_kelas' => $request->class_id, // <-- DIPERBAIKI
            'jurusan' => $request->jurusan,
            'tahun_masuk' => $request->tahun_masuk
        ]);

        return redirect()->route('students.index')->with('success', 'Siswa berhasil ditambahkan');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        // Mengirim daftar kelas ke view untuk dropdown
        $classes = ClassModel::orderBy('name')->get();
        return view('students.edit', compact('student', 'classes'));
    }

    public function update(Request $request, Student $student)
    {
        // Validasi diubah dari 'kelas' menjadi 'class_id'
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$student->user_id,
            'nisn' => 'required|unique:students,nisn,'.$student->id,
            'id_kelas' => 'required|exists:classes,id', // <-- DIPERBAIKI
            'jurusan' => 'required|string|max:100',
            'tahun_masuk' => 'required|digits:4'
        ]);

        $student->user->update([
            'name' => $request->name,
            'email' => $request->email
        ]);

        // Update data diubah dari 'kelas' menjadi 'class_id'
        $student->update([
            'nisn' => $request->nisn,
            'id_kelas' => $request->id_kelas, // <-- DIPERBAIKI
            'jurusan' => $request->jurusan,
            'tahun_masuk' => $request->tahun_masuk
        ]);

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil diperbarui');
    }

    public function destroy(Student $student)
    {
        // Pastikan user-nya juga terhapus untuk menjaga kebersihan data
        $student->user()->delete(); 
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Siswa berhasil dihapus');
    }

    // Metode lain tidak perlu diubah karena sudah menggunakan relasi yang benar
    public function showPoints(ClassModel $class)
    {
        $studentPoint = auth()->user()->getPoints($class->id);
        $activities = auth()->user()->activities()
                            ->where('class_id', $class->id)
                            ->latest()
                            ->paginate(10);

        return view('students.points', compact('class', 'studentPoint', 'activities'));
    }

    public function showBadges(ClassModel $class)
    {
        $badges = auth()->user()->getBadges($class->id);
        return view('students.badges', compact('class', 'badges'));
    }

    public function showLeaderboard(ClassModel $class)
    {
        $leaderboard = LeaderboardViewModel::getLeaderboard($class);
        $studentRank = LeaderboardViewModel::getStudentRank(auth()->user(), $class);
        
        return view('students.leaderboard', compact(
            'class',
            'leaderboard',
            'studentRank'
        ));
    }
}
