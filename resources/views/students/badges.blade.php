@extends('layouts.app-vertical')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h4>Lencana Penghargaan - {{ $class->name }}</h4>
        </div>
        <div class="card-body">
            <div class="row">
                @foreach($badges as $badge)
                <div class="col-md-3 mb-4">
                    <div class="card text-center h-100">
                        <img src="{{ asset('storage/'.$badge->image_path) }}" 
                             class="card-img-top p-3" alt="{{ $badge->name }}"
                             style="height: 150px; object-fit: contain;">
                        <div class="card-body">
                            <h5 class="card-title">{{ $badge->name }}</h5>
                            <p class="card-text">{{ $badge->description }}</p>
                            @if($badge->pivot->awarded_at)
                                <small class="text-muted">
                                    Diperoleh: {{ $badge->pivot->awarded_at->format('d M Y') }}
                                </small>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
                
                @if($badges->isEmpty())
                <div class="col-12">
                    <div class="alert alert-info">
                        Belum ada lencana yang diperoleh
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection