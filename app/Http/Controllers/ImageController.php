<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\File;

class ImageController extends Controller
{
    public function convertImages()
    {

        $sourcePath = base_path('photos');
        $originalPath = base_path('photos/originals');
        $thumbnailPath = base_path('photos/thumbnails');

        // Create directories if they don't exist
        if (!File::exists($originalPath)) {
            File::makeDirectory($originalPath, 0755, true);
        }

        if (!File::exists($thumbnailPath)) {
            File::makeDirectory($thumbnailPath, 0755, true);
        }

        // Get all image files from the source folder
        $images = File::files($sourcePath);

        foreach ($images as $image) {
            // Skip the "originals" and "thumbnails" folder
            if (strpos($image->getFilename(), 'originals') !== false || strpos($image->getFilename(), 'thumbnails') !== false) {
                continue;
            }

            $this->processImage($image);
        }

        return response()->json(['message' => 'Images processed successfully']);
    }

    protected function processImage($image)
    {
        // Load the image
        $img = Image::make($image->getPathname());

        // Save the original image in the 'originals' folder
        $originalPath = base_path('photos/originals/' . $image->getFilename());
        $img->resize(4000, null, function ($constraint) {
            $constraint->aspectRatio();
        })->save($originalPath);

        // Create thumbnail
        $thumbnailPath = base_path('photos/thumbnails/' . $image->getFilename());
        $img->resize(150, null, function ($constraint) {
            $constraint->aspectRatio();
        })->save($thumbnailPath);
    }
}
