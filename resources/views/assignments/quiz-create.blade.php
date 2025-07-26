@extends('layouts.app-vertical')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h4>Buat Kuis Baru</h4>
        </div>
        <div class="card-body">
            <form id="quizForm" action="{{ route('classes.quizzes.store', $class) }}" method="POST">
                @csrf
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="title" class="form-label">Judul Kuis</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="col-md-6">
                        <label for="total_points" class="form-label">Nilai Maksimal</label>
                        <input type="number" class="form-control" id="total_points" name="total_points" value="100" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="description" name="description" rows="2"></textarea>
                </div>
                <div class="mb-3">
                    <label for="due_date" class="form-label">Batas Waktu</label>
                    <input type="datetime-local" class="form-control" id="due_date" name="due_date" required>
                </div>

                <hr class="my-4">

                <h5 class="mb-3">Pertanyaan Kuis</h5>
                <div id="questionsContainer">
                    <!-- Pertanyaan akan ditambahkan di sini -->
                </div>

                <button type="button" id="addQuestionBtn" class="btn btn-secondary mt-3">
                    <i class="bi bi-plus-circle"></i> Tambah Pertanyaan
                </button>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Kuis
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Template untuk pertanyaan -->
<template id="questionTemplate">
    <div class="question-card card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Pertanyaan #<span class="question-number">1</span></h6>
            <button type="button" class="btn btn-sm btn-danger remove-question">
                <i class="bi bi-trash"></i> Hapus
            </button>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Pertanyaan</label>
                <textarea class="form-control question-text" name="questions[0][question]" rows="2" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Point Nilai</label>
                <input type="number" class="form-control question-point" name="questions[0][point_value]" value="1" min="1" required>
            </div>
            <div class="options-container mb-3">
                <label class="form-label">Pilihan Jawaban</label>
                <div class="option-item mb-2">
                    <div class="input-group">
                        <span class="input-group-text">
                            <input type="radio" name="questions[0][correct_answer]" value="A" required>
                        </span>
                        <input type="text" class="form-control" name="questions[0][options][A]" placeholder="Jawaban A" required>
                    </div>
                </div>
                <div class="option-item mb-2">
                    <div class="input-group">
                        <span class="input-group-text">
                            <input type="radio" name="questions[0][correct_answer]" value="B">
                        </span>
                        <input type="text" class="form-control" name="questions[0][options][B]" placeholder="Jawaban B" required>
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary add-option">
                <i class="bi bi-plus"></i> Tambah Pilihan
            </button>
        </div>
    </div>
</template>

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const questionsContainer = document.getElementById('questionsContainer');
        const addQuestionBtn = document.getElementById('addQuestionBtn');
        const questionTemplate = document.getElementById('questionTemplate');
        let questionCount = 0;

        // Tambah pertanyaan pertama saat load
        addQuestion();

        // Event listener untuk tombol tambah pertanyaan
        addQuestionBtn.addEventListener('click', addQuestion);

        // Event delegation untuk tombol hapus dan tambah pilihan
        questionsContainer.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-question')) {
                e.target.closest('.question-card').remove();
                updateQuestionNumbers();
            } else if (e.target.classList.contains('add-option')) {
                addOption(e.target.closest('.question-card'));
            }
        });

        function addQuestion() {
            const questionClone = document.importNode(questionTemplate.content, true);
            const questionCard = questionClone.querySelector('.question-card');
            
            // Update nomor pertanyaan
            questionCount++;
            questionCard.querySelector('.question-number').textContent = questionCount;
            
            // Update semua atribut name dengan index baru
            const inputs = questionCard.querySelectorAll('[name]');
            inputs.forEach(input => {
                const name = input.getAttribute('name')
                    .replace(/questions\[\d+\]/, `questions[${questionCount-1}]`);
                input.setAttribute('name', name);
            });
            
            questionsContainer.appendChild(questionCard);
        }

        function addOption(questionCard) {
            const optionsContainer = questionCard.querySelector('.options-container');
            const optionLetters = ['A', 'B', 'C', 'D', 'E', 'F'];
            const nextOptionLetter = optionLetters[optionsContainer.children.length];
            
            if (!nextOptionLetter) return; // Batasi maksimal 6 pilihan
            
            const optionItem = document.createElement('div');
            optionItem.className = 'option-item mb-2';
            optionItem.innerHTML = `
                <div class="input-group">
                    <span class="input-group-text">
                        <input type="radio" name="${questionCard.querySelector('[name^="questions["]').name.split('[')[0]}[correct_answer]" value="${nextOptionLetter}">
                    </span>
                    <input type="text" class="form-control" name="${questionCard.querySelector('[name^="questions["]').name.split('[')[0]}[options][${nextOptionLetter}]" placeholder="Jawaban ${nextOptionLetter}" required>
                </div>
            `;
            
            optionsContainer.appendChild(optionItem);
        }

        function updateQuestionNumbers() {
            const questionCards = questionsContainer.querySelectorAll('.question-card');
            questionCards.forEach((card, index) => {
                card.querySelector('.question-number').textContent = index + 1;
            });
        }
    });
</script>
@endpush
@endsection