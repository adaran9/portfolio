<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ProjectSeeder extends Seeder
{
    /**
     * Starter projects. Text and screenshots live in database/seeders/content/{slug}.
     */
    public function run(): void
    {
        $projects = [
            [
                'slug' => 'liveauction',
                'title' => 'LiveAuction',
                'summary' => 'A real-time car auction marketplace with live bidding over WebSockets, proxy bids, anti-sniping, simulated payments and a full admin back office. Covered by 300+ automated tests.',
                'stack' => 'Laravel 13, PHP 8.4, Inertia 3, Vue 3, TypeScript, Tailwind CSS 4, shadcn-vue, Laravel Reverb, Pest 4, Playwright, GitHub Actions',
                'github_url' => 'https://github.com/adaran9/LiveAuction',
                'sort_order' => 1,
            ],
            [
                'slug' => 'digimart',
                'title' => 'DigiMart',
                'summary' => 'A marketplace for digital products where approved authors sell themes and plugins, buyers pay by card or wallet, and the platform takes a commission on every sale.',
                'stack' => 'Laravel 12, PHP 8.4, MySQL, Blade, JavaScript, Bootstrap, Stripe Checkout',
                'github_url' => null,
                'sort_order' => 2,
            ],
        ];

        foreach ($projects as $data) {
            $source = database_path('seeders/content/'.$data['slug']);
            $images = [];

            foreach (File::glob($source.'/*.webp') as $file) {
                $path = 'projects/'.$data['slug'].'/'.basename($file);
                Storage::disk('public')->put($path, File::get($file));
                $images[] = $path;
            }

            Project::updateOrCreate(['slug' => $data['slug']], [
                ...$data,
                'description' => File::get($source.'/description.md'),
                'images' => $images,
                'is_published' => true,
            ]);
        }
    }
}
