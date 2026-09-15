<?php

namespace Database\Seeders;

use App\Models\Photo;
use Illuminate\Database\Seeder;

class PhotoSeeder extends Seeder
{
    public function run(): void
    {
        $photos = [
            [
                'title' => 'Igreja Matriz Senhor Bom Jesus do Triunfo',
                'caption' => 'Vista da nossa igreja matriz.',
                'image_url' => '/images/matriz-senhor-bom-jesus.jpg',
                'order' => 0,
            ],
            [
                'title' => 'Pe. Alexandre Baptista de Oliveira',
                'caption' => 'Pároco da Paróquia Senhor Bom Jesus.',
                'image_url' => '/images/padre-alexandre.webp',
                'order' => 1,
            ],
        ];

        foreach ($photos as $p) {
            Photo::firstOrCreate(
                ['title' => $p['title']],
                $p + ['is_active' => true]
            );
        }
    }
}
