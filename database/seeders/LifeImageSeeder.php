<?php

namespace Database\Seeders;

use App\Models\LifeImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class LifeImageSeeder extends Seeder
{
    public function run(): void
    {
        $directory = public_path('uploads/office');

        if (! File::isDirectory($directory)) {
            return;
        }

        $sort = (int) (LifeImage::max('sort_order') ?? 0);

        collect(File::files($directory))
            ->filter(fn ($file) => in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'webp'], true))
            ->sortBy(fn ($file) => $file->getFilename())
            ->each(function ($file) use (&$sort) {
                LifeImage::firstOrCreate(
                    ['image' => 'uploads/office/'.$file->getFilename()],
                    [
                        'caption' => null,
                        'sort_order' => ++$sort,
                        'is_active' => true,
                    ],
                );
            });
    }
}
