@extends('layouts.app-vertical')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">{{ $discussion->title }}</h4>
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
                    <i class="bi bi-trash"></i> Hapus Diskusi
                </button>
            </form>
            @endif
        </div>
        <div class="card-body">
            <div class="mb-4 p-3 bg-light rounded">
                <p class="mb-0">{{ $discussion->content }}</p>
            </div>

            <h5 class="mb-3">Balasan ({{ $discussion->replies->count() }})</h5>

            @foreach($discussion->replies as $reply)
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $reply->user->name }}</strong>
                        <small class="text-muted ms-2">{{ $reply->created_at->diffForHumans() }}</small>
                    </div>
                    @if($reply->user_id == Auth::id() || Auth::user()->isAdmin())
                    <form action="{{ route('classes.discussions.replies.destroy', [$class, $discussion, $reply]) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" 
                                onclick="return confirm('Hapus balasan ini?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                    @endif
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $reply->content }}</p>
                </div>
            </div>
            @endforeach

            <div class="mt-4">
                <h5>Tambahkan Balasan</h5>
                <form action="{{ route('classes.discussions.reply', [$class, $discussion]) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <textarea class="form-control" name="content" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Kirim Balasan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection