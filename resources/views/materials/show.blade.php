@extends('layouts.app-vertical')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h4>{{ $material->title }}</h4>
        </div>
        <div class="card-body">
            <p>{{ $material->description }}</p>
            
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> 
                Tipe File: {{ strtoupper($material->file_type) }} | 
                Diupload oleh: {{ $material->teacher->name }} | 
                Tanggal: {{ $material->created_at->format('d M Y H:i') }}
            </div>

            @if(in_array($material->file_type, ['pdf', 'doc', 'docx', 'ppt', 'pptx']))
                <iframe src="{{ asset('storage/'.$material->file_path) }}" 
                        width="100%" height="600px" style="border: none;"></iframe>
            @elseif($material->file_type === 'mp4')
                <video width="100%" controls>
                    <source src="{{ asset('storage/'.$material->file_path) }}" type="video/mp4">
                    Browser tidak mendukung pemutar video.
                </video>
            @endif

            <div class="mt-3">
                <a href="{{ asset('storage/'.$material->file_path) }}" 
                   class="btn btn-success" download>
                    <i class="bi bi-download"></i> Download File
                </a>
            </div>
        </div>
    </div>
</div>
@endsection