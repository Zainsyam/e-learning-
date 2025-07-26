@extends('layouts.app-vertical')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Daftar Kelas</h4>
            @if(auth()->user()->role === 'teacher' || auth()->user()->role === 'admin')
                <a href="{{ route('classes.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Buat Kelas Baru
                </a>
            @endif
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nama Kelas</th>
                            <th>Pengajar</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($classes as $class)
                        <tr>
                            <td>{{ $class->name }}</td>
                            <td>{{ $class->teacher->name }}</td>
                            <td>{{ Str::limit($class->description, 50) }}</td>
                            <td class="d-flex flex-wrap gap-1">
    <a href="{{ route('classes.show', $class) }}" class="btn btn-sm btn-info">
        <i class="bi bi-eye"></i> Detail
    </a>

    <a href="{{ route('classes.leaderboard.show', $class->id) }}" class="btn btn-sm btn-secondary">
        <i class="bi bi-bar-chart-line"></i> Leaderboard
    </a>

    <a href="{{ route('classes.badges.show', $class->id) }}" class="btn btn-sm btn-warning">
        <i class="bi bi-award-fill"></i> Badge
    </a>

    @if(auth()->user()->role === 'teacher' && auth()->id() === $class->teacher_id)
        <form action="{{ route('classes.destroy', $class) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus kelas ini?')">
                <i class="bi bi-trash"></i> Hapus
            </button>
        </form>
    @endif
</td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada kelas</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection