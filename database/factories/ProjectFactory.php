<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $projects = [
            'E-Commerce Batik Nusantara',
            'Sistem Informasi Akademik',
            'Landing Page Startup Agrikultur',
            'Aplikasi Kasir UMKM',
            'Portal Berita Daerah',
            'Company Profile BUMN',
            'Marketplace Jasa Tukang',
            'Sistem Booking Hotel'
        ];

        $clients = [
            'PT Maju Mundur',
            'CV Sejahtera',
            'Dinas Pariwisata',
            'Universitas Teknologi',
            'StartUp Indo',
            'Kementerian Digital',
            'Toko Berkah',
            'Hotel Bintang Lima'
        ];

        $categories = ['Web Development', 'Mobile App', 'UI/UX Design', 'Digital Marketing'];

        $baseTitle = $this->faker->randomElement($projects);

        return [
            'title' => $baseTitle,
            'slug' => \Illuminate\Support\Str::slug($baseTitle) . '-' . $this->faker->unique()->numberBetween(1, 1000),
            'client' => $this->faker->randomElement($clients),
            'category' => $this->faker->randomElement($categories),
            'description' => 'Proyek ini dikerjakan dengan standar kualitas tinggi, menggunakan teknologi terbaru untuk memastikan performa maksimal dan keamanan data pengguna. Solusi yang kami tawarkan membantu klien mencapai target bisnis mereka.',
            'url' => $this->faker->url(),
            'is_published' => true,
        ];
    }
}
