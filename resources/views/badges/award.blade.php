@extends('layouts.app-vertical')

@push('css')
{{-- Menambahkan CSS untuk Tom Select agar dropdown lebih interaktif --}}
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.css" rel="stylesheet">
@endpush

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h4>Berikan Lencana: {{ $badge->name }}</h4>
            <p class="text-muted mb-0">Berikan lencana ini secara manual kepada siswa di kelas tertentu.</p>
        </div>
        <div class="card-body">
            <div class="d-flex align-items-center mb-4">
                <img src="{{ asset('storage/' . $badge->image_path) }}" alt="Ikon Lencana" class="img-thumbnail me-3" width="80">
                <p class="mb-0">{{ $badge->description }}</p>
            </div>

            <form action="{{ route('badges.award', $badge) }}" method="POST">
                @csrf

                {{-- Dropdown untuk memilih siswa --}}
                <div class="mb-3">
                    <label for="user_id" class="form-label">Pilih Siswa <span class="text-danger">*</span></label>
                    <select id="user_id" name="user_id" required>
                        <option value="">Ketik untuk mencari siswa...</option>
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}" {{ old('user_id') == $student->id ? 'selected' : '' }}>
                                {{ $student->name }} ({{ $student->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <div class="text-danger mt-1 small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Dropdown untuk memilih kelas --}}
                <div class="mb-3">
                    <label for="class_id" class="form-label">Berikan di Kelas <span class="text-danger">*</span></label>
                    <select id="class_id" name="class_id" required>
                        <option value="">Pilih kelas...</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('class_id')
                        <div class="text-danger mt-1 small">{{ $message }}</div>
                    @enderror
                </div>

                <hr>
                <div class="d-flex justify-content-end">
                    <a href="{{ route('badges.show', $badge) }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-award"></i> Berikan Lencana
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('js')
{{-- Menambahkan JS untuk Tom Select --}}
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inisialisasi Tom Select pada dropdown siswa
        new TomSelect('#user_id',{
            create: false,
            sortField: {
                field: "text",
                direction: "asc"
            }
        });

        // Inisialisasi Tom Select pada dropdown kelas
        new TomSelect('#class_id',{
            create: false,
            sortField: {
                field: "text",
                direction: "asc"
            }
        });
    });
</script>
@endpush
