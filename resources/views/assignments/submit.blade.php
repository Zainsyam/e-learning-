@extends('layouts.app-vertical')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h4>Kumpulkan Tugas: {{ $assignment->title }}</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('classes.assignments.store-submission', [$class, $assignment]) }}" 
                  method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="answer" class="form-label">Jawaban (Text)</label>
                    <textarea class="form-control" id="answer" name="answer" rows="5"></textarea>
                </div>
                <div class="mb-3">
                    <label for="file" class="form-label">Atau Upload File</label>
                    <input type="file" class="form-control" id="file" name="file">
                    <small class="text-muted">Format: PDF, DOC, DOCX, TXT (Max: 10MB)</small>
                </div>
                <div class="alert alert-info">
                    <strong>Perhatian:</strong> Anda hanya bisa mengumpulkan sekali. Pastikan jawaban sudah benar.
                </div>
                <button type="submit" class="btn btn-primary">Kumpulkan</button>
            </form>
        </div>
    </div>
</div>
@endsection