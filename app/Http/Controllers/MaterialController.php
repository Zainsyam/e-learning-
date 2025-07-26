<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\ClassModel;
use App\Models\Discussion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{
    // Menampilkan daftar materi di kelas tertentu
   // MaterialController.php
  public function index(ClassModel $class)
{
    $user = Auth::user();
    $studentId = $user->student ? $user->student->id : null;

    // 1. Ambil semua tugas untuk kelas ini
    $assignments = $class->assignments()->latest()->get();

    // 2. Jika yang login adalah siswa, kita tambahkan status pengumpulan untuk setiap tugas
    if ($studentId) {
        foreach ($assignments as $assignment) {
            // Lakukan pengecekan yang lebih cerdas
            $isSubmitted = $assignment->submissions()
                ->where(function ($query) use ($studentId) {
                    // Kondisi 1: Siswa adalah pengumpul utama (untuk tugas individu atau kelompok)
                    $query->where('student_id', $studentId)
                          // Kondisi 2: ATAU siswa adalah anggota dari sebuah submission kelompok
                          ->orWhereHas('members', function ($subQuery) use ($studentId) {
                              $subQuery->where('students.id', $studentId);
                          });
                })->exists();
            
            // Tambahkan properti baru ke objek assignment
            $assignment->is_submitted_by_user = $isSubmitted;
        }
    }

    // Ambil data lain seperti biasa
    $materials = $class->materials()->latest()->get();
    $discussions = $class->discussions()->with('user')->withCount('replies')->latest()->paginate(10);

    return view('materials.index', compact(
        'class',
        'materials',
        'assignments',
        'discussions'
    ));
}
    public function allClassesWithMaterials()
    {
        // Ambil semua kelas dengan jumlah materi dan guru pengajar
        $classes = ClassModel::withCount('materials')
                    ->with(['teacher', 'materials' => function($query) {
                        $query->latest()->limit(3); // Ambil 3 materi terbaru
                    }])
                    ->paginate(12); // Pagination 12 kelas per halaman

        return view('materials.all-classes', compact('classes'));
    }

    // Form upload materi baru
    public function create(ClassModel $class)
    {
        return view('materials.create', compact('class'));
    }

    // Proses upload materi
    public function store(Request $request, ClassModel $class)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'required|file|mimes:pdf,mp4,doc,docx,ppt,pptx|max:20480', // Max 20MB
        ]);

        $file = $request->file('file');
        $filePath = $file->store('materials', 'public');

        Material::create([
            'title' => $request->title,
            'description' => $request->description,
            'class_id' => $class->id,
            'teacher_id' => Auth::id(),
            'file_path' => $filePath,
            'file_type' => $file->getClientOriginalExtension(),
        ]);

        return redirect()->route('classes.materials.index', $class)
            ->with('success', 'Materi berhasil diupload!');
    }

    // Menampilkan detail materi
    public function show(ClassModel $class, Material $material)
    {
        return view('materials.show', compact('class', 'material'));
    }

    // Hapus materi
    public function destroy(ClassModel $class, Material $material)
    {
        Storage::disk('public')->delete($material->file_path);
        $material->delete();

        return back()->with('success', 'Materi berhasil dihapus!');
    }
}