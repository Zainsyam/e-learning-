@extends('layouts.app-vertical')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Daftar Kelas</h2>
        @if(auth()->user()->role === 'teacher' || auth()->user()->role === 'admin')
            <a href="{{ route('classes.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Buat Kelas Baru
            </a>
        @endif
    </div>

    <div class="row">
        @foreach($classes as $class)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">{{ $class->name }}</h5>
                </div>
                <div class="card-body">
                    <p class="card-text text-muted">
                        <small>
                            <i class="bi bi-person-fill"></i> {{ $class->teacher->name }} | 
                            <i class="bi bi-file-earmark-text"></i> {{ $class->materials_count }} Materi
                        </small>
                    </p>
                    
                    <p class="card-text">{{ Str::limit($class->description, 100) }}</p>
                    
                    @if($class->materials->count() > 0)
                    <div class="mb-3">
                        <h6>Materi Terbaru:</h6>
                        <ul class="list-group list-group-flush">
                            @foreach($class->materials as $material)
                            <li class="list-group-item small p-2">
                                <i class="bi bi-file-earmark-{{ $material->file_type === 'pdf' ? 'pdf' : 'text' }}"></i>
                                {{ Str::limit($material->title, 30) }}
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>
                <div class="card-footer bg-transparent">
                    <a href="{{ route('classes.materials.index', $class) }}" class="btn btn-sm btn-primary">
                        Lihat Kelas
                    </a>
                    <span class="float-end badge bg-secondary">
                        Kode: {{ $class->code }}
                    </span>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $classes->links() }}
    </div>
</div>
@endsection