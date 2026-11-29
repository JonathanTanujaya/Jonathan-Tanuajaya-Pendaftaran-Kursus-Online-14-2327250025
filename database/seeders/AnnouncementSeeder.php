<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', UserRole::ADMIN)->first();

        if (! $admin) {
            return;
        }

        $bannerPath = 'announcements/pembukaan-pendaftaran.png';
        $this->ensureBanner($bannerPath);

        $announcements = [
            [
                'title' => 'Pembukaan Pendaftaran Kursus Batch Baru',
                'content' => 'Pendaftaran peserta baru untuk seluruh kelas aktif telah dibuka. Pastikan akun Anda sudah diverifikasi oleh Admin sebelum memilih kelas dan mengunggah bukti transfer.',
                'image_path' => $bannerPath,
            ],
            [
                'title' => 'Panduan Verifikasi Akun dan Konfirmasi Pembayaran',
                'content' => 'Setelah pendaftaran kelas disetujui Admin, segera lakukan transfer sesuai nominal harga kelas dan unggah bukti pembayaran berformat JPG, PNG, atau PDF maksimal 2 MB.',
                'image_path' => null,
            ],
        ];

        foreach ($announcements as $item) {
            Announcement::updateOrCreate(
                ['title' => $item['title']],
                [
                    'admin_id' => $admin->id,
                    'content' => $item['content'],
                    'image_path' => $item['image_path'],
                ],
            );
        }
    }

    private function ensureBanner(string $path): void
    {
        if (Storage::disk('public')->exists($path) || ! function_exists('imagecreatetruecolor')) {
            return;
        }

        $width = 960;
        $height = 400;
        $image = imagecreatetruecolor($width, $height);
        $bg = imagecolorallocate($image, 38, 46, 137);
        $accent = imagecolorallocate($image, 70, 95, 255);
        $white = imagecolorallocate($image, 255, 255, 255);

        imagefill($image, 0, 0, $bg);
        imagefilledrectangle($image, 0, 0, 24, $height, $accent);
        imagestring($image, 5, 56, 165, 'PENGUMUMAN RESMI KELASIN', $white);
        imagestring($image, 4, 56, 200, 'Pendaftaran Kursus Online Batch Terbaru Telah Dibuka', $white);

        ob_start();
        imagepng($image);
        $binary = ob_get_clean();
        imagedestroy($image);

        if ($binary !== false) {
            Storage::disk('public')->put($path, $binary);
        }
    }
}
