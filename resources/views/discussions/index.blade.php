@extends('layouts.app-vertical')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Forum Diskusi - {{ $class->name }}</h4>
            <a href="{{ route('classes.discussions.create', $class) }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Buat Diskusi
            </a>
        </div>
        <div class="card-body">
            @foreach($discussions as $discussion)
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">{{ $discussion->title }}</h5>
                        <small class="text-muted">
                            Oleh: {{ $discussion->user->name }} | 
                            {{ $discussion->created_at->diffForHumans() }}
                        </small>
                    </div>
                    @if($discussion->user_id == Auth::id() || Auth::user()->isAdmin())
                    <form action="{{ route('classes.discussions.destroy', [$class, $discussion]) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" 
                                onclick="return confirm('Hapus diskusi ini?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                    @endif
                </div>
                <div class="card-body">
                    <p>{{ $discussion->content }}</p>
                    <a href="{{ route('classes.discussions.show', [$class, $discussion]) }}" 
                       class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-chat-left-text"></i> 
                        {{ $discussion->replies->count() }} Balasan
                    </a>
                </div>
            </div>
            @endforeach

            <div class="d-flex justify-content-center mt-3">
                {{ $discussions->links() }}
            </div>
        </div>
    </div>
</div>
@endsection