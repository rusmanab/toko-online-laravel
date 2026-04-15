<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class UploadService
{
    protected ImageManager $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }

    // UNIVERSAL (single & multiple)
    public function upload($files, string $path, string $disk = 'public')
    {
        if (!$files) return [];

        $files = is_array($files) ? $files : [$files];

        $results = [];

        foreach ($files as $file) {
            if ($file instanceof UploadedFile) {
                $results[] = $this->processImage($file, $path, $disk);
            }
        }

        return $results;
    }

    protected function processImage(UploadedFile $file, string $path, string $disk): array
    {
        $filename = $this->generateSeoName($file);

        $originalPath = "{$path}/{$filename}";
        $thumbPath    = "{$path}/thumbs/thumb_{$filename}";
        $mobilePath   = "{$path}/mobile/mobile_{$filename}";

        //  READ IMAGE
        $image = $this->manager->read($file->getRealPath());

        //  ORIGINAL (compress webp)
        Storage::disk($disk)->put(
            $originalPath,
            (string) $image->toWebp(80)
        );

        // THUMB (300x300)
        $thumb = $this->manager->read($file->getRealPath())
            ->resize(300, 300);

        Storage::disk($disk)->put(
            $thumbPath,
            (string) $thumb->toWebp(70)
        );

        // MOBILE (max width 768)
        $mobile = $this->manager->read($file->getRealPath())
            ->resize(768, null);

        Storage::disk($disk)->put(
            $mobilePath,
            (string) $mobile->toWebp(75)
        );

        return [
            'original' => $originalPath,
            'thumb'    => $thumbPath,
            'mobile'   => $mobilePath,
        ];
    }

    protected function generateSeoName(UploadedFile $file): string
    {
        $name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

        return Str::slug($name) . '-' . time() . '.webp';
    }

    // DELETE (support single & multiple)
    public function delete($files, string $disk = 'public'): void
    {
       
        if (!$files) return;
        
        if (isset($files['original'])) {
            $files = [$files];
        }
 
        foreach ($files as $fileSet) {
            foreach ($fileSet as $path) {
                if ($path && Storage::disk($disk)->exists($path)) {
                    Storage::disk($disk)->delete($path);
                }
            }
        }
    }
}