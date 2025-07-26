@extends('layouts.app-vertical')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h4>Poin dan Level Siswa - {{ $class->name }}</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="card text-center bg-light">
                        <div class="card-body">
                            <h5 class="card-title">Level Saat Ini</h5>
                            <div class="display-4 text-primary">{{ $studentPoint->level }}</div>
                            <div class="mt-2">
                                <div class="progress">
                                    <div class="progress-bar bg-success" 
                                         style="width: {{ ($studentPoint->points % 100) }}%">
                                    </div>
                                </div>
                                <small>{{ $studentPoint->points % 100 }} / 100 poin menuju level {{ $studentPoint->level + 1 }}</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <h5>Aktivitas Terakhir</h5>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Aktivitas</th>
                                <th>Poin</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($activities as $activity)
                            <tr>
                                <td>{{ $activity->created_at->format('d M Y') }}</td>
                                <td>{{ $activity->description }}</td>
                                <td>+{{ $activity->points }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection