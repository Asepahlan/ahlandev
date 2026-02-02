<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks to allow truncation
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();

        // Clear existing data
        \App\Models\Service::truncate();
        \App\Models\Project::truncate();
        \App\Models\Testimonial::truncate();
        \App\Models\Post::truncate();
        \App\Models\Subscriber::truncate();
        \App\Models\Message::truncate();

        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        // 1. Services
        \App\Models\Service::factory()->create([
            'title' => 'Pengembangan Website',
            'description' => 'Membangun website responsif, cepat, dan aman yang disesuaikan dengan kebutuhan bisnis Anda menggunakan teknologi terkini.',
        ]);
        \App\Models\Service::factory()->create([
            'title' => 'Pengembangan Aplikasi Mobile',
            'description' => 'Membuat aplikasi seluler yang intuitif dan canggih untuk platform iOS dan Android agar dapat menjangkau pengguna Anda di mana saja.',
        ]);
        \App\Models\Service::factory(4)->create(); // Random others

        // 2. Projects
        \App\Models\Project::factory()->create([
            'title' => 'Website Agensi Ahlan Dev',
            'slug' => Str::slug('Website Agensi Ahlan Dev'),
            'client' => 'Internal Project',
            'category' => 'Web Development',
        ]);
        \App\Models\Project::factory(9)->create();

        // 3. Testimonials
        \App\Models\Testimonial::factory(10)->create();

        // 4. Blog Posts
        \App\Models\Post::factory(20)->create();

        // 5. Subscribers
        \App\Models\Subscriber::factory(50)->create();

        // 6. Messages (Inquiries)
        \App\Models\Message::factory(30)->create();
    }
}
