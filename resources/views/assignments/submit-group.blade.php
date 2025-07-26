@extends('layouts.app-vertical')

{{-- PERBAIKAN: Menggunakan @push('css') agar sesuai dengan @stack('css') di layout --}}
@push('css')
{{-- Menambahkan CSS untuk Tom Select --}}
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.css" rel="stylesheet">
@endpush

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h4>Kumpulkan Tugas Kelompok: {{ $assignment->title }}</h4>
            <p class="text-muted mb-0">Kelas: {{ $class->name }}</p>
        </div>
        <div class="card-body">
            <form action="{{ route('classes.assignments.store-group-submission', [$class, $assignment]) }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Input untuk memilih anggota kelompok dengan Tom Select --}}
                <div class="mb-4">
                    <label for="members" class="form-label">
                        Anggota Kelompok <span class="text-danger">*</span>
                    </label>
                    <p class="text-muted small">Pilih semua anggota kelompok Anda, termasuk diri Anda sendiri.</p>
                    <select name="members[]" id="members" class="form-control" multiple required>
                        {{-- Opsi kosong untuk placeholder --}}
                        <option value="">Ketik untuk mencari nama siswa...</option>
                        @foreach($classStudents as $student)
                            <option value="{{ $student->id }}" 
                                {{-- Pilih otomatis user yang sedang login atau jika ada data lama --}}
                                {{ (old('members') && in_array($student->id, old('members'))) || auth()->user()->student->id == $student->id ? 'selected' : '' }}>
                                {{ $student->user->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('members')
                        <div class="text-danger mt-1 small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Input jawaban teks --}}
                <div class="mb-3">
                    <label for="answer" class="form-label">Jawaban Teks (jika ada)</label>
                    <textarea name="answer" id="answer" rows="5" class="form-control @error('answer') is-invalid @enderror">{{ old('answer') }}</textarea>
                    @error('answer')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Input file --}}
                <div class="mb-3">
                    <label for="file" class="form-label">Unggah File (jika ada)</label>
                    <input type="file" name="file" id="file" class="form-control @error('file') is-invalid @enderror">
                    @error('file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr>
                <div class="d-flex justify-content-end">
                    <a href="{{ route('classes.assignments.show', [$class, $assignment]) }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send"></i> Kumpulkan Tugas Kelompok
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

{{-- PERBAIKAN: Menggunakan @push('js') agar sesuai dengan @stack('js') di layout --}}
@push('js')
{{-- Menambahkan JS untuk Tom Select --}}
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inisialisasi Tom Select pada dropdown anggota
        new TomSelect('#members',{
            plugins: ['remove_button'],
            create: false,
            sortField: {
                field: "text",
                direction: "asc"
            }
        });
    });
</script>
@endpush
