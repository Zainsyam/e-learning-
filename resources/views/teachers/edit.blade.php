@extends('layouts.app-vertical')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h4>Edit Data Guru</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('teachers.update', $teacher) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="{{ $teacher->user->name }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="{{ $teacher->user->email }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password (Kosongkan jika tidak diubah)</label>
                            <input type="password" class="form-control" id="password" name="password">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nip" class="form-label">NIP</label>
                            <input type="text" class="form-control" id="nip" name="nip" 
                                   value="{{ $teacher->nip }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="mapel" class="form-label">Mata Pelajaran</label>
                            <input type="text" class="form-control" id="mapel" name="mapel" 
                                   value="{{ $teacher->mapel }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto Profil</label>
                            <input type="file" class="form-control" id="foto" name="foto">
                            @if($teacher->user->foto != 'profile.jpg')
                            <div class="mt-2">
                                <img src="{{ asset('storage/'.$teacher->user->foto) }}" 
                                     width="100" class="img-thumbnail">
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </div>
    </div>
</div>
@endsection