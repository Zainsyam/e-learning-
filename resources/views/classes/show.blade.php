@extends('layouts.app-vertical')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>{{ $class->name }}</h4>
            <span class="badge bg-primary">Kode: {{ $class->code }}</span>
        </div>
        <div class="card-body">
            <p>{{ $class->description }}</p>
            
            @if(!$isEnrolled && auth()->user()->role === 'student')
            <div class="mb-4">
                <form action="{{ route('classes.join', $class) }}" method="POST">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="code" class="form-control" placeholder="Masukkan Kode Kelas" required>
                        <button class="btn btn-success" type="submit">Gabung</button>
                    </div>
                </form>
            </div>
            @endif

            <h5>Anggota Kelas</h5>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $class->teacher->name }}</td>
                            <td><span class="badge bg-primary">Guru</span></td>
                        </tr>
                        @foreach($students as $student)
                        <tr>
                            <td>{{ $student->user->name }}</td>
                            <td><span class="badge bg-secondary">Siswa</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection