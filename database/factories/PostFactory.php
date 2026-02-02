<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $titles = [
            'Tren Teknologi Web 2026',
            'Cara Optimasi Kecepatan Website',
            'Pentingnya UI/UX untuk Startup',
            'Keamanan Cyber di Era AI',
            'Tips Digital Marketing Efektif',
            'Mengenal Framework Laravel 12',
            'Strategi Branding Modern',
            'Membangun Tim IT yang Solid'
        ];

        $baseTitle = $this->faker->randomElement($titles) . ' - Panduan Lengkap';

        return [
            'title' => $baseTitle,
            'slug' => \Illuminate\Support\Str::slug($baseTitle) . '-' . $this->faker->unique()->numberBetween(1, 1000),
            'excerpt' => 'Artikel ini membahas secara mendalam tentang topik tersebut dan bagaimana penerapannya dalam bisnis modern.',
            'content' => '<p>Di era digital yang serba cepat ini, topik pembahasan ini menjadi sangat krusial. Banyak perusahaan berlomba-lomba untuk mengimplementasikannya.</p><p>Simak pembahasan lengkap kami berikut ini untuk mendapatkan wawasan terbaru dan strategi jitu.</p><p>Jangan lupa untuk berkonsultasi dengan ahli kami jika Anda membutuhkan bantuan implementasi.</p>',
            'category' => $this->faker->randomElement(['Teknologi', 'Bisnis', 'Desain', 'Tutorial']),
            'is_published' => true,
            'published_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
