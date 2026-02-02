<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Message>
 */
class MessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subjects = [
            'Tanya harga website',
            'Penawaran kerjasama',
            'Konsultasi masalah server',
            'Request fitur baru',
            'Lamaran magang',
            'Pertanyaan umum',
            'Jadwal meeting',
            'Feedback layanan'
        ];

        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->safeEmail(),
            'subject' => $this->faker->randomElement($subjects),
            'message' => 'Halo, saya tertarik dengan layanan Anda. Bisakah kita jadwalkan waktu untuk diskusi lebih lanjut? Terima kasih.',
            'is_read' => $this->faker->boolean(20), // 20% chance of being read
        ];
    }
}
