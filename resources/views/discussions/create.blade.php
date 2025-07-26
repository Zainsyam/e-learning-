@extends('layouts.app-vertical')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h4>Buat Diskusi Baru</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('classes.discussions.store', $class) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="title" class="form-label">Judul Diskusi</label>
                    <input type="text" class="form-control" id="title" name="title" required>
                </div>
                <div class="mb-3">
                    <label for="content" class="form-label">Isi Diskusi</label>
                    <textarea class="form-control" id="content" name="content" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Buat Diskusi</button>
            </form>
        </div>
    </div>
</div>
@endsection