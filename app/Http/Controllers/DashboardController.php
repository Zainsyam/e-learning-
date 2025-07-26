<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ClassModel;
use App\Models\User;
use App\Models\Assignment;
use App\Models\Student;
use App\Models\StudentPoint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard yang sesuai berdasarkan peran pengguna.
     */
    public function __invoke(Request $request)
    {
        $user = Auth::user();
        $viewData = []; // Inisialisasi array kosong untuk data view

        // --- AMBIL DATA UNTUK ADMIN ---
        if ($user->role === 'admin') {
            $viewData = [
                'totalUsers' => User::count(),
                'totalTeachers' => User::where('role', 'teacher')->count(),
                'totalStudents' => User::where('role', 'student')->count(),
                'totalClasses' => ClassModel::count(),
                // -- DATA BARU DITAMBAHKAN --
                'recentActivities' => Activity::with('student.user', 'class')->latest()->take(5)->get(),
            ];
        }

        // --- AMBIL DATA UNTUK GURU ---
        if ($user->role === 'teacher') {
            $teacherClasses = ClassModel::where('teacher_id', $user->id)->withCount('students')->get();
            
            $viewData = [
                'classCount' => $teacherClasses->count(),
                'studentCount' => $teacherClasses->sum('students_count'),
                'assignmentCount' => Assignment::where('teacher_id', $user->id)->count(),
                'recentClasses' => $teacherClasses->take(5),
            ];
        }

        // --- AMBIL DATA UNTUK SISWA ---
        if ($user->role === 'student') {
            $student = $user->student;

            if ($student) {
                $pointsData = StudentPoint::where('student_id', $student->id)->get();
                
                // Ambil semua kelas yang diikuti siswa
                $classIds = $student->class ? [$student->id_kelas] : [];

                $viewData = [
                    'totalPoints' => $pointsData->sum('points'),
                    'currentLevel' => $pointsData->max('level') ?? 1,
                    'badgeCount' => $student->badges()->count(),
                    'upcomingAssignments' => Assignment::whereIn('class_id', $classIds)
                                                        ->where('due_date', '>', now())
                                                        ->orderBy('due_date', 'asc')
                                                        ->take(5)
                                                        ->get(),
                ];
            } else {
                // Jika profil siswa belum lengkap, kirim data kosong
                $viewData = [
                    'totalPoints' => 0,
                    'currentLevel' => 1,
                    'badgeCount' => 0,
                    'upcomingAssignments' => collect(),
                ];
            }
        }

        // Mengirim semua data yang terkumpul ke SATU view yang sama
        return view('pages.dashboard.index', $viewData);
    }
}
