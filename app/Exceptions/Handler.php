<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        // Catch semua error 404 (halaman tidak ditemukan)
        $this->renderable(function (NotFoundHttpException $e) {
            // Tampilkan halaman 404 kustom dengan data tambahan
            return response()->view('errors.404', [
                'error_code' => '404',
                'error_message' => 'Halaman tidak ditemukan',
                'error_description' => 'URL yang Anda akses tidak terdaftar dalam sistem kami. Silakan periksa kembali alamat URL atau kembali ke halaman utama.',
                'requested_url' => request()->url() // URL yang diakses user
            ], 404);
        });

        // Catch throwable errors (general error handler)
        $this->reportable(function (Throwable $e) {
            //
        });

        // Catch 429 Too Many Requests for web pages and show a friendly alert
        $this->renderable(function (ThrottleRequestsException $e) {
            if (request()->expectsJson()) {
                return null;
            }

            $headers = $e->getHeaders();
            $retryAfterSeconds = null;
            if (isset($headers['Retry-After'])) {
                $retryAfterSeconds = (int) $headers['Retry-After'];
            }

            $suffix = '';
            if ($retryAfterSeconds && $retryAfterSeconds > 0) {
                $suffix = ' Coba lagi dalam ' . $retryAfterSeconds . ' detik.';
            }

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terlalu banyak permintaan (429). Silakan tunggu sebentar dan cek inbox / spam email Anda.' . $suffix);
        });
    }
}
