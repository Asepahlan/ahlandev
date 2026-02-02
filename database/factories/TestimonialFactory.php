<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Testimonial>
 */
class TestimonialFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $contents = [
            'Sangat puas dengan hasil kerjanya. Tim profesional dan responsif.',
            'Website yang dibuat sangat cepat dan desainnya modern. Terima kasih Ahlan Dev!',
            'Solusi yang diberikan benar-benar membantu efisiensi bisnis kami.',
            'Komunikasi lancar, pengerjaan tepat waktu, dan hasilnya memuaskan.',
            'Rekomendasi terbaik untuk jasa pembuatan aplikasi di Indonesia.',
            'Kualitas kode sangat rapi dan mudah di-maintenance.',
            'Desain UI/UX nya juara, user kami sangat suka.',
            'Dukungan teknis purna jual sangat membantu kami.'
        ];

        return [
            'client_name' => $this->faker->name(),
            'client_role' => $this->faker->jobTitle() . ' di ' . $this->faker->company(),
            'content' => $this->faker->randomElement($contents),
            'rating' => $this->faker->numberBetween(4, 5),
            'is_published' => true,
        ];
    }
}
