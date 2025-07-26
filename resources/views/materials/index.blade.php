@extends('layouts.app-vertical')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Materi Kelas: {{ $class->name }}</h4>
            <div>
                @if(auth()->user()->role === 'teacher' || auth()->user()->role === 'admin')
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-journal-plus"></i> Buat Tugas
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="{{ route('classes.assignments.create', $class) }}">
                                    <i class="bi bi-pencil-square"></i> Tugas Reguler
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('classes.assignments.create-group', $class) }}">
                                    <i class="bi bi-people"></i> Tugas Kelompok
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('classes.quizzes.create', $class) }}">
                                    <i class="bi bi-question-square"></i> Kuis
                                </a>
                            </li>
                        </ul>
                    </div>
                    <a href="{{ route('classes.materials.create', $class) }}" class="btn btn-primary ms-2">
                        <i class="bi bi-upload"></i> Upload Materi
                    </a>
                @endif
                <a href="{{ route('classes.discussions.create', $class) }}" class="btn btn-info ms-2">
                    <i class="bi bi-chat-left-text"></i> Buat Diskusi
                </a>
            </div>
        </div>
        <div class="card-body">
            <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="materials-tab" data-bs-toggle="tab" data-bs-target="#materials" type="button" role="tab">
                        <i class="bi bi-file-earmark-text"></i> Materi Pembelajaran
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="assignments-tab" data-bs-toggle="tab" data-bs-target="#assignments" type="button" role="tab">
                        <i class="bi bi-journal-check"></i> Daftar Tugas
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="discussions-tab" data-bs-toggle="tab" data-bs-target="#discussions" type="button" role="tab">
                        <i class="bi bi-chat-left-text"></i> Forum Diskusi
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="myTabContent">
                <!-- Materials Tab -->
                <div class="tab-pane fade show active" id="materials" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Deskripsi</th>
                                    <th>Tipe File</th>
                                    <th>Tanggal Upload</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($materials as $material)
                                <tr>
                                    <td>{{ $material->title }}</td>
                                    <td>{{ Str::limit($material->description, 50) }}</td>
                                    <td>{{ strtoupper(optional($material)->file_type) }}</td>
                                    <td>{{ $material->created_at->format('d M Y') }}</td>
                                    <td>
                                        <a href="{{ route('classes.materials.show', [$class, $material]) }}" 
                                           class="btn btn-sm btn-info">
                                            <i class="bi bi-eye"></i> Lihat
                                        </a>
                                        @if(auth()->user()->id === $material->teacher_id || auth()->user()->role === 'admin')
                                        <form action="{{ route('classes.materials.destroy', [$class, $material]) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" 
                                                    onclick="return confirm('Hapus materi ini?')">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada materi</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Assignments Tab (Dikembalikan ke versi sederhana) -->
                <div class="tab-pane fade" id="assignments" role="tabpanel">
                    @if($assignments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Judul Tugas</th>
                                    <th>Tipe</th>
                                    <th>Batas Waktu</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($assignments as $assignment)
                                <tr>
                                    <td>{{ $assignment->title }}</td>
                                    <td>
                                        <span class="badge bg-{{ $assignment->type === 'quiz' ? 'info' : 'primary' }}">
                                            {{ $assignment->type === 'quiz' ? 'Kuis' : 'Tugas' }}
                                        </span>
                                        @if($assignment->is_group_assignment)
                                            <span class="badge bg-success">Kelompok</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ optional($assignment->due_date)->format('d M Y H:i') }}
                                        @if(optional($assignment->due_date)->isPast())
                                            <span class="badge bg-danger">Terlambat</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if(auth()->user()->role === 'student')
                                            {{-- Logika status ini mungkin perlu disempurnakan di controller untuk tugas kelompok --}}
                                            @if($assignment->submissions->isNotEmpty())
                                                <span class="badge bg-success">Terkumpul</span>
                                            @else
                                                <span class="badge bg-warning">Belum dikumpulkan</span>
                                            @endif
                                        @else
                                            <span>{{ $assignment->submissions->count() }} submission</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('classes.assignments.show', [$class, $assignment]) }}" 
                                           class="btn btn-sm btn-info">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                        {{-- Tampilkan tombol kumpulkan hanya jika siswa belum mengumpulkan --}}
                                        @if(auth()->user()->role === 'student' && $assignment->submissions->isEmpty())
                                            @if($assignment->is_group_assignment)
                                                <a href="{{ route('classes.assignments.submit-group', [$class, $assignment]) }}" class="btn btn-sm btn-success"><i class="bi bi-people"></i> Kumpulkan</a>
                                            @elseif($assignment->type === 'quiz')
                                                <a href="{{ route('classes.quizzes.show', [$class, $assignment]) }}" class="btn btn-sm btn-warning"><i class="bi bi-patch-question"></i> Kerjakan</a>
                                            @else
                                                <a href="{{ route('classes.assignments.submit', [$class, $assignment]) }}" class="btn btn-sm btn-primary"><i class="bi bi-send"></i> Kumpulkan</a>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="alert alert-info">
                        Belum ada tugas untuk kelas ini.
                    </div>
                    @endif
                </div>

                <!-- Discussions Tab -->
                <div class="tab-pane fade" id="discussions" role="tabpanel">
                    @if($discussions->count() > 0)
                        @foreach($discussions as $discussion)
                        <div class="card mb-3">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-0">{{ $discussion->title }}</h5>
                                    <small class="text-muted">
                                        Oleh: {{ $discussion->user->name }} | 
                                        {{ $discussion->created_at->diffForHumans() }}
                                    </small>
                                </div>
                                @if($discussion->user_id == Auth::id() || Auth::user()->role === 'admin')
                                <form action="{{ route('classes.discussions.destroy', [$class, $discussion]) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Hapus diskusi ini?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                            <div class="card-body">
                                <p>{{ $discussion->content }}</p>
                                <a href="{{ route('classes.discussions.show', [$class, $discussion]) }}" 
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-chat-left-text"></i> 
                                    {{ $discussion->replies_count }} Balasan
                                </a>
                            </div>
                        </div>
                        @endforeach

                        <div class="d-flex justify-content-center mt-3">
                            {{ $discussions->links() }}
                        </div>
                    @else
                        <div class="alert alert-info">
                            Belum ada diskusi untuk kelas ini
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@section('js')
<script>
    // Aktifkan tab berdasarkan hash URL
    document.addEventListener('DOMContentLoaded', function() {
        if (window.location.hash) {
            const tabTrigger = new bootstrap.Tab(document.querySelector(
                `[data-bs-target="${window.location.hash}"]`
            ));
            tabTrigger.show();
        }
    });
</script>
@endsection
@endsection
