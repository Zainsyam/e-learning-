@extends('layouts.app-vertical')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Daftar Guru</h4>
            <a href="{{ route('teachers.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Guru
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="teachers-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama</th>
                            <th>NIP</th>
                            <th>Mata Pelajaran</th>
                            <th>Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($teachers as $index => $teacher)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <img src="{{ asset('storage/'.$teacher->user->foto) }}" 
                                     class="rounded-circle" width="40" height="40" 
                                     alt="{{ $teacher->user->name }}">
                            </td>
                            <td>{{ $teacher->user->name }}</td>
                            <td>{{ $teacher->nip }}</td>
                            <td>{{ $teacher->mapel }}</td>
                            <td>{{ $teacher->user->email }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('teachers.edit', $teacher) }}" 
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('teachers.destroy', $teacher) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                onclick="return confirm('Hapus data guru ini?')">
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
        $('#teachers-table').DataTable({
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