@extends('layouts.app-vertical')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h4>Buat Tugas Kelompok Baru untuk Kelas: {{ $class->name }}</h4>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('classes.assignments.store', $class) }}" method="POST">
                @csrf
                {{-- Input tersembunyi untuk menandai ini sebagai tugas kelompok --}}
                <input type="hidden" name="is_group_assignment" value="1">
                <input type="hidden" name="type" value="assignment"> {{-- Set tipe default --}}

                <div class="mb-3">
                    <label for="title" class="form-label">Judul Tugas</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="due_date" class="form-label">Batas Waktu</label>
                            <input type="datetime-local" class="form-control" id="due_date" name="due_date" value="{{ old('due_date') }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="total_points" class="form-label">Poin Maksimal</label>
                            <input type="number" class="form-control" id="total_points" name="total_points" value="{{ old('total_points', 100) }}" required>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Tugas Kelompok</button>
                
                {{-- PERBAIKAN: Mengarahkan tombol Batal ke route 'classes.show' yang lebih standar untuk halaman detail kelas --}}
                <a href="{{ route('classes.show', $class) }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
