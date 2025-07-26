@extends('layouts.app-vertical')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h4>Upload Materi Baru</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('classes.materials.store', $class) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="title" class="form-label">Judul Materi</label>
                    <input type="text" class="form-control" id="title" name="title" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label for="file" class="form-label">File Materi</label>
                    <input type="file" class="form-control" id="file" name="file" required>
                    <small class="text-muted">Format: PDF, MP4, DOC, PPT (Max: 20MB)</small>
                </div>
                <button type="submit" class="btn btn-primary">Upload</button>
            </form>
        </div>
    </div>
</div>
@endsection