<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SmtpSettingsController extends Controller
{
    /**
     * Tampilkan halaman SMTP settings
     */
    public function index()
    {
        $env = $this->getEnvValues();

        return view('admin.smtp-settings.index', compact('env'));
    }

    /**
     * Update SMTP settings ke .env file
     *
     * PENTING:
     * - Ya, update ini langsung mengubah file .env
     * - Perubahan akan langsung berlaku setelah config:clear
     * - migrate:fresh AMAN karena SMTP disimpan di .env, bukan database
     * - Backup .env secara berkala untuk keamanan
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'MAIL_MAILER' => 'required|string',
            'MAIL_HOST' => 'required|string',
            'MAIL_PORT' => 'required|integer',
            'MAIL_USERNAME' => 'required|email',
            'MAIL_PASSWORD' => 'required|string',
            'MAIL_ENCRYPTION' => 'required|in:tls,ssl,null',
            'MAIL_FROM_ADDRESS' => 'required|email',
            'MAIL_FROM_NAME' => 'required|string',
        ]);

        try {
            $this->updateEnvFile($validated);

            // Clear config cache
            \Artisan::call('config:clear');

            return redirect()->route('admin.smtp.settings')
                ->with('success', 'Pengaturan SMTP berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->route('admin.smtp.settings')
                ->with('error', 'Gagal memperbarui SMTP: ' . $e->getMessage());
        }
    }

    /**
     * Ambil nilai dari .env file
     */
    private function getEnvValues()
    {
        $envPath = base_path('.env');
        $envContent = File::get($envPath);

        $values = [];
        $keys = [
            'MAIL_MAILER',
            'MAIL_HOST',
            'MAIL_PORT',
            'MAIL_USERNAME',
            'MAIL_PASSWORD',
            'MAIL_ENCRYPTION',
            'MAIL_FROM_ADDRESS',
            'MAIL_FROM_NAME'
        ];

        foreach ($keys as $key) {
            if (preg_match("/^{$key}=(.*)$/m", $envContent, $matches)) {
                $values[$key] = trim($matches[1], '"');
            } else {
                $values[$key] = '';
            }
        }

        return $values;
    }

    /**
     * Update .env file dengan nilai baru
     */
    private function updateEnvFile($data)
    {
        $envPath = base_path('.env');
        $envContent = File::get($envPath);

        foreach ($data as $key => $value) {
            // Escape special characters
            $value = str_replace('"', '\"', $value);

            // Add quotes if value contains spaces
            if (strpos($value, ' ') !== false || $key === 'MAIL_PASSWORD') {
                $value = '"' . $value . '"';
            }

            // Check if key exists in .env
            if (preg_match("/^{$key}=.*$/m", $envContent)) {
                // Replace existing value
                $envContent = preg_replace(
                    "/^{$key}=.*$/m",
                    "{$key}={$value}",
                    $envContent
                );
            } else {
                // Append new key-value pair
                $envContent .= "\n{$key}={$value}";
            }
        }

        File::put($envPath, $envContent);
    }

    /**
     * Test SMTP configuration by sending a test email
     */
    public function testEmail(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email'
        ]);

        try {
            \Mail::raw('This is a test email from MindFit SMTP configuration. If you receive this, your SMTP settings are working correctly! 🎉', function ($message) use ($validated) {
                $message->to($validated['email'])
                    ->subject('MindFit - Test SMTP Configuration');
            });

            return response()->json([
                'success' => true,
                'message' => 'Test email berhasil dikirim! Cek inbox email Anda.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim email: ' . $e->getMessage()
            ], 500);
        }
    }
}
