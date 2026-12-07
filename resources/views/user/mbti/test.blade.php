@extends('user.layout.default')

@section('title', 'Test MBTI - MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <!-- Progress Card -->
        <div class="card mb-3" style="border: none; box-shadow: 0 3px 15px rgba(0,0,0,0.08); border-radius: 15px;">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted"><strong>Progress Test</strong></span>
                    <span id="progress-text" class="text-primary"><strong>0/{{ $questions->count() }}</strong></span>
                </div>
                <div class="progress" style="height: 10px; border-radius: 10px;">
                    <div id="progress-bar" class="progress-bar" style="background: linear-gradient(135deg, #cf0f8f, #a4da10); width: 0%; transition: width 0.3s ease;"></div>
                </div>
            </div>
        </div>

        <!-- Question Card -->
        <div class="card" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea, #764ba2); border: none; padding: 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-white"><i data-feather="help-circle"></i> Test Kepribadian MBTI</h5>
                </div>
            </div>
            <div class="card-body" style="padding: 20px;">
                <!-- Navigation Buttons - Pindah ke atas -->
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <button id="btn-back" class="btn btn-back" style="display: none;">
                        <i data-feather="arrow-left" style="width: 18px; height: 18px;"></i> Kembali
                    </button>
                    <button id="btn-submit" class="btn btn-submit" style="display: none;">
                        Selesai & Lihat Hasil <i data-feather="check-circle" style="width: 18px; height: 18px;"></i>
                    </button>
                </div>

                <div id="question-container" style="min-height: 300px;">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hidden questions data -->
<div id="questions-data" style="display: none;">
    @foreach($questions as $q)
    <div class="question-item"
         data-id="{{ $q->id }}"
         data-question="{{ $q->question }}"
         data-dimension="{{ $q->dimension }}"
         data-direction="{{ $q->direction }}">
    </div>
    @endforeach
</div>

<div id="answered-ids" style="display: none;">{{ json_encode($answeredIds) }}</div>
<div id="test-session-id" style="display: none;">{{ $testSessionId }}</div>

@endsection

@section('scripts')
<script>
feather.replace();

let currentIndex = 0;
let questions = [];
let answeredIds = [];
let answers = {};
let isProcessing = false; // Flag untuk prevent multiple clicks
let testSessionId = ''; // Unique ID untuk test session ini

$(document).ready(function() {
    // Load questions
    $('.question-item').each(function() {
        questions.push({
            id: $(this).data('id'),
            question: $(this).data('question'),
            dimension: $(this).data('dimension'),
            direction: $(this).data('direction')
        });
    });

    answeredIds = JSON.parse($('#answered-ids').text() || '[]');
    testSessionId = $('#test-session-id').text() || '';

    // Check if there are questions
    if (questions.length === 0) {
        $('#question-container').html('<div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-2"></i>Tidak ada pertanyaan MBTI yang tersedia. Silakan hubungi administrator.</div>');
        return;
    }

    // Load jawaban dari localStorage (untuk handle refresh)
    loadAnswersFromStorage();
});

function loadAnswersFromStorage() {
    console.log('=== LOAD ANSWERS FROM STORAGE ===');

    // Load dari localStorage
    const savedAnswers = localStorage.getItem('mbti_test_answers');
    const savedIndex = localStorage.getItem('mbti_current_index');
    const savedSessionId = localStorage.getItem('mbti_test_session_id');

    // Validasi: hanya load jika session ID sama (test yang sama)
    if (savedSessionId && savedSessionId !== testSessionId) {
        console.log('Different test session detected. Clearing old data.');
        console.log('Current session:', testSessionId, 'Saved session:', savedSessionId);
        localStorage.removeItem('mbti_test_answers');
        localStorage.removeItem('mbti_current_index');
        localStorage.removeItem('mbti_test_session_id');
        // Don't load old data, start fresh
    } else if (savedAnswers) {
        try {
            const parsedAnswers = JSON.parse(savedAnswers);
            console.log('Loaded answers from localStorage:', parsedAnswers);

            // Restore answers
            Object.keys(parsedAnswers).forEach(function(questionId) {
                answers[questionId] = parsedAnswers[questionId];
            });
        } catch (e) {
            console.error('Failed to parse saved answers:', e);
        }
    }

    // Restore currentIndex dari localStorage
    if (savedIndex !== null) {
        currentIndex = parseInt(savedIndex);
        console.log('Restored currentIndex from localStorage:', currentIndex);
    } else {
        // Jika tidak ada savedIndex, cari pertanyaan pertama yang belum dijawab
        currentIndex = 0;
        for (let i = 0; i < questions.length; i++) {
            if (!answers[questions[i].id]) {
                currentIndex = i;
                console.log('Found first unanswered question at index:', i);
                break;
            }
            // Jika semua sudah dijawab, set ke pertanyaan terakhir
            if (i === questions.length - 1) {
                currentIndex = questions.length - 1;
                console.log('All questions answered, set to last index:', currentIndex);
            }
        }
    }

    console.log('Final currentIndex:', currentIndex);
    console.log('Total answers saved:', Object.keys(answers).length);
    console.log('=== END LOAD ===');

    // Panggil showQuestion setelah currentIndex diset
    showQuestion();
}

function showQuestion() {
    if (currentIndex >= questions.length || questions.length === 0) {
        return;
    }

    const q = questions[currentIndex];
    const totalQuestions = questions.length;

    // Update progress berdasarkan posisi saat ini (bukan jumlah jawaban)
    const currentPosition = currentIndex + 1;
    const progress = totalQuestions > 0 ? (currentPosition / totalQuestions) * 100 : 0;

    // Update progress text dan bar
    $('#progress-text').text(currentPosition + '/' + totalQuestions);
    $('#progress-bar').css('width', progress + '%');

    console.log('showQuestion - currentIndex:', currentIndex);
    console.log('showQuestion - currentPosition:', currentPosition);
    console.log('showQuestion - progress:', progress + '%');

    // Show/hide back button - SELALU tampilkan jika bukan pertanyaan pertama
    if (currentIndex > 0) {
        console.log('Showing back button - currentIndex:', currentIndex);
        $('#btn-back').show().prop('disabled', false).removeClass('disabled').css('pointer-events', 'auto').css('opacity', '1');
    } else {
        console.log('Hiding back button - at first question');
        $('#btn-back').hide();
    }

    // Cek jika sudah pertanyaan terakhir DAN sudah dijawab semua
    const answeredCount = Object.keys(answers).length;
    const allAnswered = answeredCount >= totalQuestions;
    if (currentIndex === totalQuestions - 1 && allAnswered) {
        $('#btn-submit').show();
    } else {
        $('#btn-submit').hide();
    }

    // Cek apakah pertanyaan ini sudah pernah dijawab
    const previousAnswer = answers[q.id];

    // Render question
    const html = `
        <div class="text-center mb-4">
            <h3 class="mb-4" style="font-size: clamp(1.1rem, 4vw, 1.5rem); font-weight: 600; color: #374151; line-height: 1.4;">
                ${q.question}
            </h3>
        </div>

        <div class="d-flex flex-column align-items-center gap-3">
            <span class="text-danger fw-semibold" style="font-size: clamp(0.85rem, 3vw, 1rem);">Sangat Tidak Setuju</span>

            <div class="d-flex gap-2 gap-md-3 align-items-center justify-content-center flex-wrap">
                <label class="radio-option" data-value="1">
                    <input type="radio" name="answer" value="1" class="d-none">
                    <div class="radio-circle" style="width: clamp(48px, 15vw, 64px); height: clamp(48px, 15vw, 64px); border: 3px solid #ef4444; background: transparent; cursor: pointer; transition: all 0.2s;"></div>
                </label>

                <label class="radio-option" data-value="2">
                    <input type="radio" name="answer" value="2" class="d-none">
                    <div class="radio-circle" style="width: clamp(42px, 13vw, 54px); height: clamp(42px, 13vw, 54px); border: 3px solid #f97316; background: transparent; cursor: pointer; transition: all 0.2s;"></div>
                </label>

                <label class="radio-option" data-value="3">
                    <input type="radio" name="answer" value="3" class="d-none">
                    <div class="radio-circle" style="width: clamp(36px, 11vw, 44px); height: clamp(36px, 11vw, 44px); border: 3px solid #9ca3af; background: transparent; cursor: pointer; transition: all 0.2s;"></div>
                </label>

                <label class="radio-option" data-value="4">
                    <input type="radio" name="answer" value="4" class="d-none">
                    <div class="radio-circle" style="width: clamp(42px, 13vw, 54px); height: clamp(42px, 13vw, 54px); border: 3px solid #34d399; background: transparent; cursor: pointer; transition: all 0.2s;"></div>
                </label>

                <label class="radio-option" data-value="5">
                    <input type="radio" name="answer" value="5" class="d-none">
                    <div class="radio-circle" style="width: clamp(48px, 15vw, 64px); height: clamp(48px, 15vw, 64px); border: 3px solid #10b981; background: transparent; cursor: pointer; transition: all 0.2s;"></div>
                </label>
            </div>

            <span class="text-success fw-semibold" style="font-size: clamp(0.85rem, 3vw, 1rem);">Sangat Setuju</span>
        </div>
    `;

    $('#question-container').html(html);

    // Tampilkan jawaban sebelumnya jika ada
    if (previousAnswer) {
        console.log('Restoring previous answer:', previousAnswer, 'for question:', q.id);
        const selectedOption = $(`.radio-option[data-value="${previousAnswer}"]`);
        const borderColor = selectedOption.find('.radio-circle').css('border-color');
        selectedOption.find('.radio-circle').css('background', borderColor);
    }

    // Replace feather icons setelah render
    setTimeout(function() {
        feather.replace();
    }, 50);

    // Event handler untuk pilihan
    $('.radio-option').on('click', function() {
        // Cegah klik jika sedang processing
        if (isProcessing) {
            return;
        }

        const value = $(this).data('value');
        const questionId = q.id;

        // Visual feedback
        $('.radio-circle').css('background', 'transparent');
        $(this).find('.radio-circle').css('background', $(this).find('.radio-circle').css('border-color'));

        // Save answer
        saveAnswer(questionId, value);
    });
}

function saveAnswer(questionId, value) {
    // Cegah multiple submission
    if (isProcessing) {
        return;
    }

    // Set flag processing
    isProcessing = true;

    // SIMPAN JAWABAN DULU sebelum kirim AJAX
    answers[questionId] = value;

    // Simpan juga ke localStorage untuk persistence
    localStorage.setItem('mbti_test_answers', JSON.stringify(answers));
    localStorage.setItem('mbti_current_index', currentIndex.toString());
    localStorage.setItem('mbti_test_session_id', testSessionId);

    // Disable semua pilihan dan tombol back
    $('.radio-option').css('pointer-events', 'none');
    $('#btn-back').prop('disabled', true).addClass('disabled');
    const selectedOption = $(`.radio-option[data-value="${value}"]`);
    selectedOption.find('.radio-circle').addClass('processing');

    $.ajax({
        url: "{{ route('user.mbti.answer') }}",
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            question_id: questionId,
            value: value
        },
        timeout: 10000, // 10 detik timeout
        success: function(res) {
            // Reset processing flag
            isProcessing = false;

            // Re-enable radio options dan back button
            $('.radio-option').css('pointer-events', 'auto');
            if (currentIndex > 0) {
                $('#btn-back').prop('disabled', false).removeClass('disabled').css('pointer-events', 'auto').css('opacity', '1');
            }

            // Cek apakah ini pertanyaan terakhir
            const isLastQuestion = (currentIndex === questions.length - 1);
            const allAnswered = Object.keys(answers).length >= questions.length;

            if (isLastQuestion && allAnswered) {
                // Pertanyaan terakhir - tampilkan tombol submit
                setTimeout(function() {
                    showQuestion(); // Refresh untuk tampilkan tombol submit
                }, 300);
            } else if (currentIndex < questions.length - 1) {
                // Belum pertanyaan terakhir - lanjut otomatis
                currentIndex++;
                // Simpan currentIndex baru ke localStorage
                localStorage.setItem('mbti_current_index', currentIndex.toString());
                setTimeout(function() {
                    showQuestion();
                }, 300);
            }
        },
        error: function(err) {
            console.log('Error:', err);

            // Hapus jawaban yang gagal disimpan
            delete answers[questionId];

            // Update localStorage
            localStorage.setItem('mbti_test_answers', JSON.stringify(answers));

            // Reset state
            isProcessing = false;
            $('.radio-option').css('pointer-events', 'auto');
            if (currentIndex > 0) {
                $('#btn-back').prop('disabled', false).removeClass('disabled').css('pointer-events', 'auto').css('opacity', '1');
            }

            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: 'Terjadi kesalahan. Silakan coba lagi.',
                confirmButtonColor: '#667eea'
            });
        }
    });
}

// Back button
$(document).on('click', '#btn-back', function() {
    console.log('Back button clicked');
    console.log('isProcessing:', isProcessing);
    console.log('currentIndex:', currentIndex);

    // Cegah klik back jika sedang processing
    if (isProcessing) {
        console.log('Blocked: isProcessing is true');
        return;
    }

    if (currentIndex > 0) {
        currentIndex--;
        // Simpan currentIndex baru ke localStorage
        localStorage.setItem('mbti_current_index', currentIndex.toString());
        console.log('Going back to index:', currentIndex);
        showQuestion();
    } else {
        console.log('Already at first question');
    }
});

// Submit button
$(document).on('click', '#btn-submit', function() {
    console.log('Submit button clicked');
    console.log('Total answers:', Object.keys(answers).length);
    console.log('Total questions:', questions.length);
    console.log('Answers object:', answers);

    if (isProcessing) {
        console.log('Blocked: isProcessing is true');
        return;
    }

    isProcessing = true;
    $(this).prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Memproses...');

    $.ajax({
        url: "{{ route('user.mbti.finish') }}",
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}"
        },
        success: function(res) {
            if (res.success) {
                // Clear localStorage setelah test selesai
                localStorage.removeItem('mbti_test_answers');
                localStorage.removeItem('mbti_current_index');

                Swal.fire({
                    icon: 'success',
                    title: 'Test Selesai!',
                    text: 'Hasil test Anda sedang diproses...',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href = res.redirect;
                });
            }
        },
        error: function(xhr, status, error) {
            isProcessing = false;
            $('#btn-submit').prop('disabled', false).html('Selesai & Lihat Hasil <i data-feather="check-circle" style="width: 18px; height: 18px;"></i>');
            feather.replace();

            console.log('Submit Error:', xhr.responseText);
            console.log('Status:', status);
            console.log('Error:', error);

            let errorMessage = 'Terjadi kesalahan. Silakan coba lagi.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMessage = xhr.responseJSON.message;
            }

            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: errorMessage,
                confirmButtonColor: '#667eea'
            });
        }
    });
});
</script>

<style>
.radio-option {
    cursor: pointer;
    transition: all 0.2s ease;
}

.radio-option:hover .radio-circle {
    transform: scale(1.1);
}

.radio-circle {
    border-radius: 50%;
    transition: all 0.3s ease;
    cursor: pointer;
}

.radio-circle.processing {
    animation: pulse 1s infinite;
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.5;
    }
}

/* Button Back Styling */
.btn-back {
    background: #6c757d !important;
    color: white !important;
    border: none !important;
    padding: 10px 20px !important;
    border-radius: 8px !important;
    font-weight: 500 !important;
    transition: all 0.3s ease !important;
    cursor: pointer !important;
    font-size: 0.9rem !important;
}

.btn-back:hover:not(:disabled):not(.disabled) {
    background: #5a6268 !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
}

.btn-back:disabled,
.btn-back.disabled {
    cursor: not-allowed !important;
    opacity: 0.5 !important;
    pointer-events: none !important;
}

/* Button Submit Styling */
.btn-submit {
    background: linear-gradient(135deg, #667eea, #764ba2) !important;
    color: white !important;
    border: none !important;
    padding: 10px 30px !important;
    border-radius: 8px !important;
    font-weight: 600 !important;
    transition: all 0.3s ease !important;
    cursor: pointer !important;
    font-size: 0.9rem !important;
}

.btn-submit:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
}

.btn-submit:disabled {
    cursor: not-allowed !important;
    opacity: 0.7 !important;
}

/* Radio Option Hover Effect */
.radio-option {
    cursor: pointer;
    display: inline-block;
}

.radio-circle:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

/* Mobile Responsive */
@media (max-width: 576px) {
    .card-body {
        padding: 15px !important;
    }

    .btn-back,
    .btn-submit {
        padding: 8px 15px !important;
        font-size: 0.85rem !important;
    }

    #question-container {
        min-height: 250px !important;
    }
}

@media (max-width: 768px) {
    .card-header h5 {
        font-size: 1rem;
    }
}
</style>
@endsection
