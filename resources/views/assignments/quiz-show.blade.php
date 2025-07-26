@extends('layouts.app-vertical')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h4>{{ $assignment->title }}</h4>
            <div class="alert alert-secondary mt-2 mb-0">
                <strong>Batas Waktu:</strong> {{ $assignment->due_date->format('d M Y H:i') }} | 
                <strong>Nilai Maksimal:</strong> {{ $assignment->total_points }}
            </div>
        </div>
        
        @if($submission)
            <div class="card-body">
                <div class="alert alert-success">
                    <h5><i class="bi bi-check-circle"></i> Anda sudah mengumpulkan kuis ini</h5>
                    <p class="mb-1">Nilai: 
                        @if($submission->score !== null)
                            <strong>{{ $submission->score }}/{{ $assignment->total_points }}</strong>
                        @else
                            <span class="text-muted">Sedang diproses</span>
                        @endif
                    </p>
                    <p class="mb-0">
                        <small>
                            Dikumpulkan pada: {{ $submission->submitted_at->format('d M Y H:i') }}
                        </small>
                    </p>
                </div>
                
                <h5 class="mt-4">Review Jawaban:</h5>
                @foreach($questions as $question)
                    @php
                        $answer = $submission->quizAnswers->where('question_id', $question->id)->first();
                        $isCorrect = $answer ? $answer->is_correct : false;
                    @endphp
                    <div class="card mb-3 border-{{ $isCorrect ? 'success' : 'danger' }}">
                        <div class="card-header bg-{{ $isCorrect ? 'success' : 'danger' }} bg-opacity-10">
                            <h6 class="mb-0">Pertanyaan #{{ $loop->iteration }}</h6>
                        </div>
                        <div class="card-body">
                            <p class="card-text">{{ $question->question }}</p>
                            
                            <div class="list-group">
                                @foreach($question->options as $key => $option)
                                    <div class="list-group-item {{ $key === $question->correct_answer ? 'list-group-item-success' : '' }} 
                                        {{ $answer && $key === $answer->answer && !$isCorrect ? 'list-group-item-danger' : '' }}">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" disabled 
                                                {{ $answer && $key === $answer->answer ? 'checked' : '' }}>
                                            <label class="form-check-label">
                                                {{ $key }}. {{ $option }}
                                                @if($key === $question->correct_answer)
                                                    <span class="badge bg-success ms-2">Jawaban Benar</span>
                                                @endif
                                                @if($answer && $key === $answer->answer && !$isCorrect)
                                                    <span class="badge bg-danger ms-2">Jawaban Anda</span>
                                                @endif
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            
                            <div class="mt-3">
                                <span class="badge bg-primary">Point: {{ $question->point_value }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <form action="{{ route('classes.quizzes.submit', [$class, $assignment]) }}" method="POST">
                @csrf
                <div class="card-body">
                    @foreach($questions as $question)
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="mb-0">Pertanyaan #{{ $loop->iteration }}</h6>
                            </div>
                            <div class="card-body">
                                <p class="card-text">{{ $question->question }}</p>
                                
                                <div class="list-group">
                                    @foreach($question->options as $key => $option)
                                        <label class="list-group-item">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" 
                                                    name="answers[{{ $question->id }}]" value="{{ $key }}" required>
                                                <label class="form-check-label">
                                                    {{ $key }}. {{ $option }}
                                                </label>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                                
                                <div class="mt-3">
                                    <span class="badge bg-primary">Point: {{ $question->point_value }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    
                    <div class="alert alert-warning">
                        <strong>Perhatian:</strong> Anda hanya bisa mengumpulkan sekali. Pastikan semua jawaban sudah benar.
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send"></i> Kumpulkan Kuis
                        </button>
                    </div>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection