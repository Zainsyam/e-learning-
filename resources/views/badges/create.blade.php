@extends('layouts.app-vertical')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h4>Buat Lencana Baru</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('badges.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lencana</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="criteria_type" class="form-label">Jenis Kriteria</label>
                            <select class="form-select" id="criteria_type" name="criteria_type" required>
                                @foreach($criteriaTypes as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="criteria_value" class="form-label">Nilai Kriteria</label>
                            <input type="number" class="form-control" id="criteria_value" name="criteria_value" min="0" required>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Gambar Lencana</label>
                            <input type="file" class="form-control" id="image" name="image" required>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection