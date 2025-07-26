@extends('layouts.app-vertical')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Daftar Lencana</h4>
            <a href="{{ route('badges.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Buat Lencana Baru
            </a>
           
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th>Kriteria</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($badges as $badge)
                        <tr>
                            <td>
                                <img src="{{ asset('storage/'.$badge->image_path) }}" 
                                     alt="{{ $badge->name }}" 
                                     style="width: 50px; height: 50px; object-fit: contain;">
                            </td>
                            <td>{{ $badge->name }}</td>
                            <td>{{ $badge->description }}</td>
                            <td>
                                <span class="badge bg-info">
                                    {{ $badge->criteria_type }}: {{ $badge->criteria_value }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('badges.show', $badge) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('badges.edit', $badge) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                 <a href="{{ route('badges.award-form', $badge) }}" class="btn btn-primary">
                Berikan Lencana
            </a>
                                <form action="{{ route('badges.destroy', $badge) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Hapus lencana ini?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">
                {{ $badges->links() }}
            </div>
        </div>
    </div>
</div>
@endsection