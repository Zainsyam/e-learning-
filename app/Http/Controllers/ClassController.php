<?php

namespace App\Http\Controllers;

use App\Models\ClassModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClassController extends Controller
{
    public function index()
    {
        $classes = ClassModel::with('teacher')->get(); // menampilkan semua kelas + relasi guru

        return view('classes.index', compact('classes'));
    }

    public function create()
    {
        return view('classes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        ClassModel::create([
            'name' => $request->name,
            'description' => $request->description,
            'teacher_id' => Auth::id(),
        ]);

        return redirect()->route('classes.index')->with('success', 'Kelas berhasil dibuat!');
    }

    public function show(ClassModel $class)
{
    // Mengambil siswa dari kelas ini melalui relasi hasMany
    $students = $class->students()->with('user')->paginate(15);

    $isEnrolled = false;
    if (Auth::check()) {
        // Pengecekan ini sekarang akan menghasilkan query yang benar:
        // SELECT ... FROM students WHERE students.class_id = ? AND students.user_id = ?
        $isEnrolled = $class->students()->where('user_id', Auth::id())->exists();
    }
    
    return view('classes.show', compact('class', 'students', 'isEnrolled'));
}

    public function join(Request $request, ClassModel $class)
    {
        $request->validate(['code' => 'required']);

        if ($request->code === $class->code) {
            $class->students()->attach(Auth::id());
            return redirect()->route('classes.show', $class)->with('success', 'Berhasil bergabung ke kelas!');
        }

        return back()->with('error', 'Kode kelas tidak valid!');
    }

    public function destroy(ClassModel $class)
    {
        $class->delete();
        return redirect()->route('classes.index')->with('success', 'Kelas berhasil dihapus!');
    }
}