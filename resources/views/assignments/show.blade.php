@extends('layouts.app-vertical')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>{{ $assignment->title }}</h4>
            <div>
                <span class="badge bg-{{ $assignment->type === 'quiz' ? 'info' : 'primary' }}">
                    {{ $assignment->type === 'quiz' ? 'Kuis' : 'Tugas' }}
                </span>
                {{-- Tambahkan penanda jika ini tugas kelompok --}}
                @if($assignment->is_group_assignment)
                    <span class="badge bg-success ms-1">Kelompok</span>
                @endif
            </div>
        </div>
        <div class="card-body">
            <div class="mb-4">
                <p>{!! $assignment->description !!}</p>
                @if($assignment->due_date)
                <div class="alert alert-secondary">
                    <strong>Batas Waktu:</strong> {{ \Carbon\Carbon::parse($assignment->due_date)->format('d M Y H:i') }} | 
                    <strong>Nilai Maksimal:</strong> {{ $assignment->total_points }}
                </div>
                @endif
            </div>

            {{-- Tampilan untuk Siswa --}}
            @if(auth()->user()->role === 'student')
                @if($submission)
                    <div class="alert alert-success">
                        {{-- Sesuaikan judul untuk tugas kelompok --}}
                        <h5>{{ $assignment->is_group_assignment ? 'Jawaban Kelompok Anda' : 'Jawaban Anda' }}</h5>
                        @if($assignment->is_group_assignment)
                            <p class="mb-1"><strong>Dikumpulkan oleh:</strong> {{ $submission->student->user->name ?? 'N/A' }}</p>
                        @endif
                        <hr>
                        <p>{{ $submission->answer }}</p>
                        @if($submission->file_path)
                            <a href="{{ asset('storage/'.$submission->file_path) }}" 
                               class="btn btn-sm btn-primary" download>
                                <i class="bi bi-download"></i> Download File Jawaban
                            </a>
                        @endif
                        <p class="mt-2 mb-0">
                            <small>
                                Dikumpulkan pada: {{ $submission->submitted_at->format('d M Y H:i') }}
                                @if(!is_null($submission->score))
                                    | Nilai: <strong>{{ $submission->score }}</strong> / {{ $assignment->total_points }}
                                @else
                                    | Belum dinilai
                                @endif
                            </small>
                        </p>
                    </div>
                @else
                    <div class="alert alert-warning">
                        <p>Anda belum mengumpulkan tugas ini.</p>
                        {{-- Logika tombol kumpulkan yang sudah membedakan jenis tugas --}}
                        @if($assignment->is_group_assignment)
                            <a href="{{ route('classes.assignments.submit-group', [$class, $assignment]) }}" class="btn btn-success">
                                <i class="bi bi-people-fill"></i> Kumpulkan Tugas Kelompok
                            </a>
                        @elseif($assignment->type === 'quiz')
                             <a href="{{ route('classes.quizzes.show', [$class, $assignment]) }}" class="btn btn-info">
                                <i class="bi bi-pencil-square"></i> Kerjakan Kuis
                            </a>
                        @else
                             <a href="{{ route('classes.assignments.submit', [$class, $assignment]) }}" class="btn btn-primary">
                                <i class="bi bi-send"></i> Kumpulkan Tugas
                            </a>
                        @endif
                    </div>
                @endif
            
            {{-- Tampilan untuk Guru/Admin --}}
            @else
                @if($assignment->is_group_assignment)
                    {{-- Tampilan KHUSUS untuk Tugas Kelompok --}}
                    <h5 class="mb-3">Daftar Kelompok yang Sudah Mengumpulkan ({{ $submissions->count() }})</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Anggota Kelompok</th>
                                    <th>Dikumpulkan oleh</th>
                                    <th>Waktu</th>
                                    <th>Nilai</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($submissions as $sub)
                                    <tr>
                                        <td>
                                            {{-- Tampilkan semua anggota kelompok --}}
                                            @foreach($sub->members as $member)
                                                <span class="badge bg-light text-dark d-inline-block me-1 mb-1">{{ $member->user->name ?? 'Siswa Dihapus' }}</span>
                                            @endforeach
                                        </td>
                                        <td>{{ $sub->student->user->name ?? 'N/A' }}</td>
                                        <td>{{ $sub->submitted_at->format('d M Y H:i') }}</td>
                                        <td>
                                            @if(!is_null($sub->score))
                                                <span class="badge bg-success">{{ $sub->score }}</span>
                                            @else
                                                <span class="badge bg-secondary">Belum dinilai</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('classes.assignments.show-submission', [$assignment, $sub]) }}" class="btn btn-sm btn-info">
                                                Lihat & Nilai
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">Belum ada kelompok yang mengumpulkan tugas ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @else
                    {{-- Tampilan untuk Tugas Individu (kode asli yang sudah benar) --}}
                    <h5 class="mb-3">Daftar Siswa yang Sudah Mengumpulkan ({{ $submissions->count() }})</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Nama Siswa</th>
                                    <th>Waktu Pengumpulan</th>
                                    <th>Nilai</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($submissions as $sub)
                                    <tr>
                                        <td>{{ $sub->student->user->name ?? 'Siswa tidak ditemukan' }}</td>
                                        <td>{{ $sub->submitted_at->format('d M Y H:i') }}</td>
                                        <td>
                                            @if(!is_null($sub->score))
                                                <span class="badge bg-success">{{ $sub->score }}</span>
                                            @else
                                                <span class="badge bg-secondary">Belum dinilai</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('classes.assignments.show-submission', [$assignment, $sub]) }}" class="btn btn-sm btn-info">
                                                Lihat & Nilai
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">Belum ada siswa yang mengumpulkan tugas ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
