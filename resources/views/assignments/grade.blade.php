@extends('layouts.app-vertical')

@section('content')
<div class="container">
    <div class="row">
        {{-- Kolom Detail Jawaban --}}
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    {{-- PERBAIKAN DI SINI: Menggunakan nullsafe operator untuk relasi bertingkat --}}
                    <h4>Detail Jawaban: {{ $submission->student?->user?->name ?? 'Siswa Tidak Ditemukan' }}</h4>
                </div>
                <div class="card-body">
                    <h5>Tugas: {{ $assignment->title }}</h5>
                    <hr>
                    
                    @if($submission->answer)
                        <h6>Jawaban Teks:</h6>
                        <p class="p-3 bg-light rounded">{{ $submission->answer }}</p>
                    @endif

                    @if($submission->file_path)
                        <h6>File Terlampir:</h6>
                        <a href="{{ asset('storage/'.$submission->file_path) }}" 
                           class="btn btn-primary" download>
                            <i class="bi bi-download"></i> Download File
                        </a>
                    @else
                        <p class="text-muted">Tidak ada file yang dilampirkan.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Kolom Form Penilaian --}}
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h4>Form Penilaian</h4>
                </div>
                <div class="card-body">
                    {{-- PERBAIKAN DI SINI: Menghapus parameter $class dari route() --}}
                    <form action="{{ route('classes.assignments.grade-submission', [$assignment, $submission]) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="score" class="form-label">
                                Berikan Nilai (Maks: {{ $assignment->total_points }})
                            </label>
                            <input type="number" 
                                   class="form-control @error('score') is-invalid @enderror" 
                                   id="score" 
                                   name="score" 
                                   value="{{ old('score', $submission->score) }}"
                                   min="0"
                                   max="{{ $assignment->total_points }}"
                                   required>
                            @error('score')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-check-circle"></i> Simpan Nilai
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
