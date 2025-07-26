@extends('layouts.app-vertical')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h4><i class="iconly-boldShield-Done me-2 text-primary"></i>Papan Peringkat - {{ $class->name }}</h4>
                @if($studentRank)
                    <span class="badge bg-primary fs-6">
                        Peringkat Anda: #{{ $studentRank->rank }}
                    </span>
                @endif
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="80">Peringkat</th>
                            <th>Siswa</th>
                            <th class="text-center">Level</th>
                            <th>Poin</th>
                            <th class="text-center">Lencana</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leaderboard as $student)
                        {{-- Menyorot baris pengguna yang sedang login --}}
                        <tr class="align-middle {{ optional(auth()->user()->student)->id == $student->student_id ? 'table-info' : '' }}">
                            <td class="text-center fw-bold fs-5">
                                {{-- PERBAIKAN: Menampilkan nomor peringkat di sebelah ikon --}}
                                @if($student->rank == 1)
                                    <span class="text-warning" title="Peringkat 1"><i class="iconly-boldStar"></i> {{ $student->rank }}</span>
                                @elseif($student->rank == 2)
                                    <span class="text-muted" title="Peringkat 2"><i class="iconly-boldStar"></i> {{ $student->rank }}</span>
                                @elseif($student->rank == 3)
                                    <span style="color: #cd7f32;" title="Peringkat 3"><i class="iconly-boldStar"></i> {{ $student->rank }}</span>
                                @else
                                    <span>#{{ $student->rank }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-lg me-3">
                                        {{-- Menambahkan gambar default jika foto tidak ada --}}
                                        <img src="{{ optional($student->student)->foto ? asset('img/profile/'.$student->student->foto) : '/img/profile.jpg' }}" 
                                             alt="{{ optional($student->student)->name }}">
                                    </div>
                                    <p class="font-bold ms-3 mb-0">{{ optional($student->student)->name ?? 'Siswa Dihapus' }}</p>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info">
                                    Level {{ $student->level }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="me-2 fw-bold">{{ $student->points }}</span>
                                    <div class="progress flex-grow-1" style="height: 10px;">
                                        <div class="progress-bar bg-success" 
                                             role="progressbar" 
                                             style="width: {{ $student->points % 100 }}%"
                                             aria-valuenow="{{ $student->points % 100 }}" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                @php
                                    // Catatan: Logika ini sebaiknya di-eager load di controller untuk performa lebih baik
                                    $badgeCount = optional($student->student)->badges()->wherePivot('class_id', $class->id)->count() ?? 0;
                                @endphp
                                @if($badgeCount > 0)
                                    <span class="badge bg-warning text-dark">
                                        <i class="iconly-boldShield-Done"></i> {{ $badgeCount }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <p class="mb-0">Belum ada data di papan peringkat.</p>
                                <small class="text-muted">Jadilah yang pertama!</small>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($leaderboard->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $leaderboard->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
