@extends('user.layout.default')

@section('title', 'Test Body Fat - MindFit')

@section('content')
<div class="row" style="margin-top: 20px;">
    <div class="col-12">
        <!-- Header Card -->
        <div class="card mb-4" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border-radius: 15px; overflow: hidden;">
            <div class="card-header" style="background: #6fa8ff; border: none; padding: 20px;">
                <h4 class="mb-0 text-white"><i data-feather="activity"></i> Cek Kepribadian Anda</h4>
            </div>
            <div class=""card-body" style="padding: 30px;"">
                <div class="row g-3">
                    <div class="col-md-4 col-sm-6">
                        <div class="card h-100" style="border: none; box-shadow: 0 3px 15px rgba(102, 126, 234, 0.15); border-radius: 15px; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 25px rgba(102, 126, 234, 0.25)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 3px 15px rgba(102, 126, 234, 0.15)'">
                            <div class="card-body text-center" style="padding: 25px;">
                                <div class="mb-3" style="width: 60px; height: 60px; margin: 0 auto; border-radius: 50%; background: #FFD966; display: flex; align-items: center; justify-content: center;">
                                    <i data-feather="star" style="color: white; width: 30px; height: 30px;"></i>
                                </div>
                                <h3 class="mb-2" style="color: #FFD966; font-weight: bold;">Lakukan dan Selesaikan Test</h3>
                                <p class="mb-0 text-muted">Kenali diri Anda secara utuh dan jawablah dengan jujur agar tipe kepribadian Anda dapat dikenali.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-6">
                        <div class="card h-100" style="border: none; box-shadow: 0 3px 15px rgba(16, 185, 129, 0.15); border-radius: 15px; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 25px rgba(16, 185, 129, 0.25)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 3px 15px rgba(16, 185, 129, 0.15)'">
                            <div class="card-body text-center" style="padding: 25px;">
                                <div class="mb-3" style="width: 60px; height: 60px; margin: 0 auto; border-radius: 50%; background: #4F8CFF; display: flex; align-items: center; justify-content: center;">
                                    <i data-feather="clock" style="color: white; width: 30px; height: 30px;"></i>
                                </div>
                                <h3 class="mb-2" style="color: #4F8CFF; font-weight: bold;">Lihat Hasil Test Secara Rinci</h3>
                                <p class="mb-0 text-muted">Pahami bagaimana tipe kepribadian tersebut memengaruhi berbagai aspek kehidupan Anda.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-6">
                        <div class="card h-100" style="border: none; box-shadow: 0 3px 15px rgba(245, 158, 11, 0.15); border-radius: 15px; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 25px rgba(245, 158, 11, 0.25)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 3px 15px rgba(245, 158, 11, 0.15)'">
                            <div class="card-body text-center" style="padding: 25px;">
                                <div class="mb-3" style="width: 60px; height: 60px; margin: 0 auto; border-radius: 50%; background: #FF6B6B; display: flex; align-items: center; justify-content: center;">
                                    <i data-feather="calendar" style="color: white; width: 30px; height: 30px;"></i>
                                </div>
                                <h3 class="mb-2" style="color: #FF6B6B; font-weight: bold;">Maksimalkan Potensi Anda</h3>
                                <p class="mb-0 text-muted">Kembangkan potensi diri menuju pribadi yang Anda cita-citakan melalui beragam materi premium pilihan.</p>
                            </div>
                        </div>
                    </div>

                    <div class="" style="text-align: center; margin-top: 3%; font-size:20px ">
                        <button onclick="confirmStartTest()" class="btn-mulai" style="background: #6fa8ff; padding: 15px 30px; border-radius: 15px; color:white; border: none; cursor: pointer;">
                            <i data-feather="send"></i> Mulai Test (1 Token)
                        </button>
                    </div>

                    <form id="start-test-form" action="{{ route('user.mbti.start') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    feather.replace();

    function confirmStartTest() {
        const userTokens = {{ $user->free_tokens }};

        if (userTokens < 1) {
            Swal.fire({
                icon: 'error',
                title: 'Token Tidak Cukup!',
                text: 'Anda memerlukan minimal 1 token untuk mengikuti test MBTI. Silakan beli token terlebih dahulu.',
                confirmButtonColor: '#667eea',
                confirmButtonText: 'OK'
            });
            return;
        }

        Swal.fire({
            title: 'Mulai Test MBTI?',
            html: `Test ini akan menggunakan <strong>1 Token</strong><br>Sisa token Anda saat ini: <strong>${userTokens}</strong>`,
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#667eea',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Mulai Test!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Clear localStorage untuk test baru (fresh start)
                localStorage.removeItem('mbti_test_answers');
                localStorage.removeItem('mbti_current_index');
                console.log('localStorage cleared for new test');

                document.getElementById('start-test-form').submit();
            }
        });
    }
</script>
<style>
    .btn-mulai {
        transition: all 0.3s ease;
    }

    .btn-mulai:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
    }

    .btn-mulai:active {
        transform: translateY(-1px);
    }

    /* Card hover effects */
    .card {
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.12) !important;
    }
</style>
@endsection
