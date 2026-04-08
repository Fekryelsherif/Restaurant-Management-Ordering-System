<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class ImageService
{
    public function upload($file, $folder)
    {
        return $file->store($folder, 'public');
    }

    public function delete($path)
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    public function replace($oldPath, $file, $folder)
    {
        $this->delete($oldPath);
        return $this->upload($file, $folder);
    }
}