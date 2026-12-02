<?php

namespace Database\Seeders;

use App\Enums\CourseStatus;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            [
                'name' => 'Pengembangan Web Laravel Fullstack',
                'slug' => 'pengembangan-web-laravel-fullstack',
                'level' => 'Menengah',
                'description' => 'Pelajari arsitektur MVC, Blade, Eloquent ORM, autentikasi, otorisasi, dan pengujian fitur menggunakan Laravel untuk membangun aplikasi web siap produksi.',
                'price' => 450000.00,
                'quota' => 20,
                'schedule' => 'Sabtu & Minggu, 09.00 - 11.30 WIB',
                'thumbnail_path' => 'courses/laravel-fullstack.png',
                'video_url' => 'https://www.youtube.com/embed/ImtZ5yENzgE',
                'status' => CourseStatus::ACTIVE,
                'colors' => [70, 95, 255, 38, 46, 137],
            ],
            [
                'name' => 'Desain Antarmuka UI/UX Modern',
                'slug' => 'desain-antarmuka-ui-ux-modern',
                'level' => 'Pemula',
                'description' => 'Kuasai prinsip hierarki visual, sistem desain, komponen responsif, dan prototipe interaktif untuk aplikasi web dan mobile.',
                'price' => 350000.00,
                'quota' => 15,
                'schedule' => 'Selasa & Kamis, 19.00 - 21.00 WIB',
                'thumbnail_path' => 'courses/ui-ux-modern.png',
                'video_url' => 'https://www.youtube.com/embed/c9Wg6Cb_YlU',
                'status' => CourseStatus::ACTIVE,
                'colors' => [11, 165, 236, 2, 106, 162],
            ],
            [
                'name' => 'Basis Data MySQL dan Optimasi Query',
                'slug' => 'basis-data-mysql-optimasi-query',
                'level' => 'Lanjut',
                'description' => 'Rancang skema relasional yang solid, normalisasi, indexing, transaksi ACID, serta penguncian baris untuk mencegah race condition.',
                'price' => 300000.00,
                'quota' => 25,
                'schedule' => 'Rabu & Jumat, 19.00 - 21.00 WIB',
                'thumbnail_path' => 'courses/mysql-optimasi.png',
                'video_url' => 'https://www.youtube.com/embed/7S_tz1z_5bA',
                'status' => CourseStatus::ACTIVE,
                'colors' => [18, 183, 106, 2, 122, 72],
            ],
            [
                'name' => 'Frontend Interaktif Tailwind CSS & Alpine.js',
                'slug' => 'frontend-tailwind-alpine',
                'level' => 'Menengah',
                'description' => 'Bangun antarmuka admin dan landing page responsif dengan Tailwind CSS v4 serta interaktivitas ringan memakai Alpine.js.',
                'price' => 275000.00,
                'quota' => 20,
                'schedule' => 'Senin & Rabu, 19.30 - 21.30 WIB',
                'thumbnail_path' => 'courses/tailwind-alpine.png',
                'video_url' => 'https://www.youtube.com/embed/ft30zcMlFao',
                'status' => CourseStatus::ACTIVE,
                'colors' => [122, 90, 248, 54, 65, 245],
            ],
            [
                'name' => 'Pengujian Aplikasi & Quality Assurance',
                'slug' => 'pengujian-aplikasi-quality-assurance',
                'level' => 'Menengah',
                'description' => 'Susun skenario uji UAT, feature test otomatis menggunakan Pest, validasi keamanan input, dan pelaporan bug terstruktur.',
                'price' => 400000.00,
                'quota' => 12,
                'schedule' => 'Sabtu, 13.30 - 16.30 WIB',
                'thumbnail_path' => 'courses/qa-testing.png',
                'video_url' => 'https://www.youtube.com/embed/u8vMu7viXo8',
                'status' => CourseStatus::ACTIVE,
                'colors' => [247, 144, 9, 181, 71, 8],
            ],
        ];

        foreach ($courses as $item) {
            $colors = $item['colors'];
            unset($item['colors']);

            $this->ensureThumbnail($item['thumbnail_path'], $item['name'], $colors);

            Course::updateOrCreate(
                ['slug' => $item['slug']],
                $item,
            );
        }
    }

    /**
     * Generate local PNG thumbnail for seeded courses so media always renders offline.
     *
     * @param  array{0:int,1:int,2:int,3:int,4:int,5:int}  $colors
     */
    private function ensureThumbnail(string $path, string $title, array $colors): void
    {
        if (Storage::disk('public')->exists($path) || ! function_exists('imagecreatetruecolor')) {
            return;
        }

        $width = 800;
        $height = 450;
        $image = imagecreatetruecolor($width, $height);

        for ($y = 0; $y < $height; $y++) {
            $ratio = $y / $height;
            $r = (int) round($colors[0] + ($colors[3] - $colors[0]) * $ratio);
            $g = (int) round($colors[1] + ($colors[4] - $colors[1]) * $ratio);
            $b = (int) round($colors[2] + ($colors[5] - $colors[2]) * $ratio);
            $lineColor = imagecolorallocate($image, $r, $g, $b);
            imageline($image, 0, $y, $width, $y, $lineColor);
        }

        $white = imagecolorallocate($image, 255, 255, 255);
        $muted = imagecolorallocate($image, 230, 238, 255);
        imagestring($image, 5, 40, 175, 'KELASIN COURSE', $muted);
        imagestring($image, 5, 40, 210, substr($title, 0, 48), $white);

        ob_start();
        imagepng($image);
        $binary = ob_get_clean();
        imagedestroy($image);

        if ($binary !== false) {
            Storage::disk('public')->put($path, $binary);
        }
    }
}
