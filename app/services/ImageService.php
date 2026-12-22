<?php

namespace app\services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageService
{
  public function uploadImage(UploadedFile $file  , string $folder = 'images') :string
  {
    $path = $file->store($folder , ['disk' => 'public' ]);
    return $path;
  }

  public function deleteOldImage(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

}

