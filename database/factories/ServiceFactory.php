<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $titles = [
            'Optimasi SEO Website',
            'Konsultasi Transformasi Digital',
            'Pembuatan Sistem ERP',
            'Audit Keamanan Cyber',
            'Integrasi API Payment',
            'Manajemen Server Cloud',
            'Analisis Data Bisnis',
            'Desain UI/UX Premium'
        ];

        $descriptions = [
            'Meningkatkan visibilitas online bisnis Anda dengan strategi SEO terukur.',
            'Membantu perusahaan beralih ke ekosistem digital yang efisien dan modern.',
            'Sistem manajemen sumber daya perusahaan yang terintegrasi penuh.',
            'Mengamankan aset digital Anda dari ancaman siber terbaru.',
            'Solusi pembayaran digital yang mulus untuk pelanggan Anda.',
            'Infrastruktur skala besar yang handal dan hemat biaya.',
            'Mengubah data mentah menjadi wawasan bisnis yang berharga.',
            'Tampilan antarmuka yang memukau dan pengalaman pengguna yang intuitif.'
        ];

        return [
            'title' => $this->faker->randomElement($titles),
            'description' => $this->faker->randomElement($descriptions),
            'icon' => 'heroicon-o-check-circle', // Placeholder icon
            'is_published' => true,
        ];
    }
}
