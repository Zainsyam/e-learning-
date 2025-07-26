@extends('layouts.app-vertical')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Detail Lencana: {{ $badge->name }}</h4>
            <div>
                <a href="{{ route('badges.edit', $badge) }}" class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Edit
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 text-center">
                    <img src="{{ asset('storage/'.$badge->image_path) }}" 
                         alt="{{ $badge->name }}" 
                         class="img-fluid mb-3" 
                         style="max-height: 200px;">
                    
                    <h5>Kriteria</h5>
                    <p>
                        <span class="badge bg-primary">
                            {{ $badge->criteria_type }}: {{ $badge->criteria_value }}
                        </span>
                    </p>
                </div>
                <div class="col-md-8">
                    <h5>Deskripsi</h5>
                    <p>{{ $badge->description }}</p>
                    
                    <hr>
                    
                    <h5>Siswa yang Memiliki</h5>
                    @if($awardedStudents->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Tanggal Diberikan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($awardedStudents as $student)
                                <tr>
                                    <td>{{ $student->name }}</td>
                                    <td>{{ $student->pivot->class->name ?? '-' }}</td>
                                    <td>{{ $student->pivot->awarded_at }}</td>
                                    <td>
                                        <form action="{{ route('badges.revoke', $badge) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="student_id" value="{{ $student->id }}">
                                            <input type="hidden" name="class_id" value="{{ $student->pivot->class_id }}">
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Cabut lencana dari siswa ini?')">
                                                <i class="bi bi-x-circle"></i> Cabut
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center mt-3">
                        {{ $awardedStudents->links() }}
                    </div>
                    @else
                    <div class="alert alert-info">
                        Belum ada siswa yang mendapatkan lencana ini.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection