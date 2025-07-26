@extends('layouts.app-vertical')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h4>Buat Tugas/Kuis Baru</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('classes.assignments.store', $class) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="title" class="form-label">Judul</label>
                    <input type="text" class="form-control" id="title" name="title" required>
                </div>
                <div class="mb-3">
                    <label for="type" class="form-label">Tipe</label>
                    <select class="form-select" id="type" name="type" required>
                        <option value="assignment">Tugas</option>
                        <option value="quiz">Kuis</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label for="due_date" class="form-label">Batas Waktu</label>
                    <input type="datetime-local" class="form-control" id="due_date" name="due_date" required>
                </div>
                <div class="mb-3">
                    <label for="total_points" class="form-label">Nilai Maksimal</label>
                    <input type="number" class="form-control" id="total_points" name="total_points" value="100" required>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection