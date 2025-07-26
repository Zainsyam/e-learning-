@extends('layouts.app-vertical')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Daftar Siswa</h4>
            <a href="{{ route('students.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Siswa
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="students-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama</th>
                            <th>NISN</th>
                            <th>Kelas</th>
                            <th>Jurusan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $index => $student)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <img src="{{ asset('storage/'.$student->user->foto) }}" 
                                     class="rounded-circle" width="40" height="40" 
                                     alt="{{ $student->user->name }}">
                            </td>
                            <td>{{ $student->user->name }}</td>
                            <td>{{ $student->nisn }}</td>
                            <td>{{ $student->class->name }}</td>
                            <td>{{ $student->jurusan }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('students.edit', $student) }}" 
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('students.destroy', $student) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                onclick="return confirm('Hapus data siswa ini?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#students-table').DataTable({
            responsive: true,
            columnDefs: [
                { responsivePriority: 1, targets: 2 }, // Nama
                { responsivePriority: 2, targets: 6 }, // Aksi
                { orderable: false, targets: [0, 1, 6] } // Non-orderable columns
            ]
        });
    });
</script>
@endsection