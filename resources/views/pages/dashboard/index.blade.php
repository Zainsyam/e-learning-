@extends('layouts.app-vertical')

@section('page-title')
    <x-page-title-vertical :title="'Dashboard'" :btnBack="false"></x-page-title-vertical>
@endsection

@push('css')
  <link rel="stylesheet" href="/mazer/assets/compiled/css/iconly.css">
@endpush

@section('content')

{{-- Pesan Selamat Datang Umum --}}
<div class="card">
    <div class="card-body">
        <h4>Selamat Datang Kembali, {{ auth()->user()->name }}!</h4>
        <p class="text-muted mb-0">Berikut adalah ringkasan aktivitas dan statistik di platform e-learning.</p>
    </div>
</div>

{{-- ================================================================================================================= --}}
{{-- --- TAMPILAN UNTUK ADMIN --- --}}
{{-- ================================================================================================================= --}}
@if(auth()->user()->role === 'admin')
<div class="row">
    <div class="col-6 col-lg-3 col-md-6">
        <div class="card">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-center align-items-center">
                        <div class="stats-icon purple mb-2">
                            <i class="iconly-boldUser"></i>
                        </div>
                    </div>
                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                        <h6 class="text-muted font-semibold">Total Pengguna</h6>
                        <h6 class="font-extrabold mb-0">{{ $totalUsers ?? 0 }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3 col-md-6">
        <div class="card">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-center align-items-center">
                        <div class="stats-icon blue mb-2">
                            <i class="iconly-boldProfile"></i>
                        </div>
                    </div>
                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                        <h6 class="text-muted font-semibold">Total Guru</h6>
                        <h6 class="font-extrabold mb-0">{{ $totalTeachers ?? 0 }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3 col-md-6">
        <div class="card">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-center align-items-center">
                        <div class="stats-icon green mb-2">
                            <i class="iconly-boldProfile"></i>
                        </div>
                    </div>
                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                        <h6 class="text-muted font-semibold">Total Siswa</h6>
                        <h6 class="font-extrabold mb-0">{{ $totalStudents ?? 0 }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3 col-md-6">
        <div class="card">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-center align-items-center">
                        <div class="stats-icon red mb-2">
                           <i class="iconly-boldBookmark"></i>
                        </div>
                    </div>
                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                        <h6 class="text-muted font-semibold">Total Kelas</h6>
                        <h6 class="font-extrabold mb-0">{{ $totalClasses ?? 0 }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <h4>Komposisi Pengguna</h4>
            </div>
            <div class="card-body">
                <div id="admin-user-chart"></div>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card">
            <div class="card-header">
                <h4>Aktivitas Siswa Terbaru</h4>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @forelse($recentActivities as $activity)
                        <li class="list-group-item">
                            <div class="d-flex align-items-center">
                                 <div class="avatar avatar-sm me-3">
                                    <img src="{{ optional(optional($activity->student)->user)->foto ? asset('/img/profile/' . $activity->student->user->foto) : '/img/profile.jpg' }}" alt="Avatar">
                                </div>
                                <div>
                                    <p class="mb-0 text-sm">
                                        <strong>{{ optional(optional($activity->student)->user)->name ?? 'Siswa' }}</strong>
                                        @if($activity->activity_type === 'assignment_submission')
                                            telah mengumpulkan tugas
                                        @elseif($activity->activity_type === 'quiz_submission')
                                            telah menyelesaikan kuis
                                        @elseif($activity->activity_type === 'assignment_graded')
                                            mendapat nilai untuk tugas
                                        @else
                                            melakukan aktivitas
                                        @endif
                                        "{{ Str::limit(explode(':', $activity->description)[0], 20) }}"
                                        di kelas <strong>{{ optional($activity->class)->name ?? '' }}</strong>.
                                    </p>
                                    <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </li>
                    @empty
                        <li class="list-group-item text-center">Belum ada aktivitas siswa.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endif

{{-- ================================================================================================================= --}}
{{-- --- TAMPILAN UNTUK GURU --- --}}
{{-- ================================================================================================================= --}}
@if(auth()->user()->role === 'teacher')
<div class="row">
    <div class="col-6 col-lg-4 col-md-6">
        <div class="card">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-center align-items-center">
                        <div class="stats-icon purple mb-2">
                            <i class="iconly-boldBookmark"></i>
                        </div>
                    </div>
                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                        <h6 class="text-muted font-semibold">Jumlah Kelas</h6>
                        <h6 class="font-extrabold mb-0">{{ $classCount ?? 0 }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-4 col-md-6">
        <div class="card">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-center align-items-center">
                        <div class="stats-icon blue mb-2">
                            <i class="iconly-boldUser"></i>
                        </div>
                    </div>
                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                        <h6 class="text-muted font-semibold">Total Siswa</h6>
                        <h6 class="font-extrabold mb-0">{{ $studentCount ?? 0 }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-4 col-md-6">
        <div class="card">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-center align-items-center">
                        <div class="stats-icon green mb-2">
                            <i class="iconly-boldDocument"></i>
                        </div>
                    </div>
                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                        <h6 class="text-muted font-semibold">Tugas Dibuat</h6>
                        <h6 class="font-extrabold mb-0">{{ $assignmentCount ?? 0 }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4>Kelas Terbaru Anda</h4>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @forelse($recentClasses as $class)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <a href="{{ route('materials.index', $class) }}">{{ $class->name }}</a>
                        <span class="badge bg-primary rounded-pill">{{ $class->students_count }} Siswa</span>
                    </li>
                    @empty
                    <li class="list-group-item text-center">Anda belum membuat kelas.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-6">
         <div class="card">
            <div class="card-header">
                <h4>Ringkasan Aktivitas</h4>
            </div>
            <div class="card-body">
                <div id="teacher-summary-chart"></div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- ================================================================================================================= --}}
{{-- --- TAMPILAN UNTUK SISWA --- --}}
{{-- ================================================================================================================= --}}
@if(auth()->user()->role === 'student')
<div class="row">
    <div class="col-6 col-lg-4 col-md-6">
        <div class="card">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-center align-items-center">
                        <div class="stats-icon purple mb-2">
                            <i class="iconly-boldStar"></i>
                        </div>
                    </div>
                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                        <h6 class="text-muted font-semibold">Total Poin</h6>
                        <h6 class="font-extrabold mb-0">{{ $totalPoints ?? 0 }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-4 col-md-6">
        <div class="card">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-center align-items-center">
                        <div class="stats-icon blue mb-2">
                            <i class="iconly-boldGraph"></i>
                        </div>
                    </div>
                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                        <h6 class="text-muted font-semibold">Level Saat Ini</h6>
                        <h6 class="font-extrabold mb-0">{{ $currentLevel ?? 1 }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-4 col-md-6">
        <div class="card">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-center align-items-center">
                        <div class="stats-icon green mb-2">
                            <i class="iconly-boldShield-Done"></i>
                        </div>
                    </div>
                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                        <h6 class="text-muted font-semibold">Lencana Dimiliki</h6>
                        <h6 class="font-extrabold mb-0">{{ $badgeCount ?? 0 }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Progres Level Anda</h4>
            </div>
            <div class="card-body">
                @php
                    // Asumsi: 100 poin dibutuhkan untuk naik ke level berikutnya.
                    $pointsNeeded = 100;
                    $pointsForCurrentLevel = ($totalPoints ?? 0) % $pointsNeeded;
                    $progressPercentage = ($pointsForCurrentLevel / $pointsNeeded) * 100;
                @endphp
                <div class="progress progress-lg">
                    <div class="progress-bar" role="progressbar" style="width: {{ $progressPercentage }}%" aria-valuenow="{{ $progressPercentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <small class="text-muted">{{ $pointsForCurrentLevel }} / {{ $pointsNeeded }} Poin Menuju Level Berikutnya</small>
            </div>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-header">
        <h4>Tugas Mendatang</h4>
    </div>
    <div class="card-body">
        <ul class="list-group list-group-flush">
             @forelse($upcomingAssignments as $assignment)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <a href="{{ route('classes.assignments.show', [$assignment->class, $assignment]) }}">{{ $assignment->title }}</a>
                        <br>
                        <small class="text-muted"><i class="iconly-boldDocument me-1"></i> {{ $assignment->class->name }}</small>
                    </div>
                    <span class="badge bg-light-danger">
                        Batas: {{ \Carbon\Carbon::parse($assignment->due_date)->diffForHumans() }}
                    </span>
                </li>
            @empty
                <li class="list-group-item text-center">Tidak ada tugas yang akan datang. Santai sejenak!</li>
            @endforelse
        </ul>
    </div>
</div>
@endif

@endsection

@push('js')
{{-- Hanya muat ApexCharts jika dibutuhkan --}}
@if(auth()->user()->role === 'admin' || auth()->user()->role === 'teacher')
<script src="/mazer/assets/extensions/apexcharts/apexcharts.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {

        @if(auth()->user()->role === 'admin')
        // Grafik untuk Admin
        var adminChartOptions = {
            series: [{{ $totalTeachers ?? 0 }}, {{ $totalStudents ?? 0 }}],
            labels: ["Guru", "Siswa"],
            colors: ['#435ebe', '#5ddab4'],
            chart: {
                type: 'donut',
                width: '100%',
                height: '350px'
            },
            legend: {
                position: 'bottom'
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: '30%'
                    }
                }
            }
        };
        var adminChart = new ApexCharts(document.querySelector("#admin-user-chart"), adminChartOptions);
        adminChart.render();
        @endif

        @if(auth()->user()->role === 'teacher')
        // Grafik untuk Guru
        var teacherChartOptions = {
            series: [{
                name: 'Jumlah',
                data: [{{ $classCount ?? 0 }}, {{ $studentCount ?? 0 }}, {{ $assignmentCount ?? 0 }}]
            }],
            chart: {
                type: 'bar',
                height: 350,
                toolbar: {
                    show: false
                }
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '55%',
                    endingShape: 'rounded'
                },
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                show: true,
                width: 2,
                colors: ['transparent']
            },
            xaxis: {
                categories: ['Kelas Dikelola', 'Total Siswa', 'Tugas Dibuat'],
            },
            yaxis: {
                title: {
                    text: 'Jumlah'
                }
            },
            fill: {
                opacity: 1
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return val
                    }
                }
            }
        };
        var teacherChart = new ApexCharts(document.querySelector("#teacher-summary-chart"), teacherChartOptions);
        teacherChart.render();
        @endif
    });
</script>
@endif
@endpush
