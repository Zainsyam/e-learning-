@extends('layouts.app-vertical')


@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Daftar Tugas/Kuis - {{ $class->name }}</h4>
            @if(auth()->user()->role === 'teacher')
                <a href="{{ route('classes.assignments.create', $class) }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Buat Tugas Baru
                </a>
            @endif
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Tipe</th>
                            <th>Batas Waktu</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assignments as $assignment)
                        <tr>
                            <td>{{ $assignment->title }}</td>
                            <td>
                                <span class="badge bg-{{ $assignment->type === 'quiz' ? 'info' : 'primary' }}">
                                    {{ $assignment->type === 'quiz' ? 'Kuis' : 'Tugas' }}
                                </span>
                            </td>
                            <td>
                                {{ $assignment->due_date->format('d M Y H:i') }}
                                @if($assignment->due_date->isPast())
                                    <span class="badge bg-danger">Terlambat</span>
                                @endif
                            </td>
                            <td>
                                @if(auth()->user()->role === 'student')
                                    @if($assignment->isSubmittedByStudent(auth()->id()))
                                        <span class="badge bg-success">Terkumpul</span>
                                    @else
                                        <span class="badge bg-warning">Belum dikumpulkan</span>
                                    @endif
                                @else
                                    <span>{{ $assignment->submissions->count() }} dari {{ $class->students->count() }} siswa</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('classes.assignments.show', [$class, $assignment]) }}" 
                                   class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                                @if(auth()->user()->role === 'teacher' && auth()->id() === $assignment->teacher_id)
                                    <form action="{{ route('classes.assignments.destroy', [$class, $assignment]) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                onclick="return confirm('Hapus tugas ini?')">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada tugas</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection