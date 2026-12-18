<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

abstract class Controller
{
    /**
     * @param  array<string, mixed>  $data
     */
    protected function applyImageUpload(
        Request $request,
        array &$data,
        string $imageField,
        string $originalField,
        string $directory,
        ?string $currentImage = null,
        ?string $currentOriginal = null,
    ): void {
        if (! $request->hasFile($imageField)) {
            return;
        }

        $disk = Storage::disk('uploads');

        if ($request->hasFile($originalField)) {
            $data[$originalField] = $request->file($originalField)->store($directory, 'uploads');

            if ($currentOriginal) {
                $disk->delete($currentOriginal);
            }
        } elseif (! $currentOriginal && $currentImage && $disk->exists($currentImage)) {
            $data[$originalField] = $this->copyImageAsOriginal($currentImage);
        }

        if ($currentImage) {
            $disk->delete($currentImage);
        }

        $data[$imageField] = $request->file($imageField)->store($directory, 'uploads');
    }

    protected function copyImageAsOriginal(string $path): string
    {
        $disk = Storage::disk('uploads');
        $directory = pathinfo($path, PATHINFO_DIRNAME);
        $filename = pathinfo($path, PATHINFO_FILENAME);
        $extension = pathinfo($path, PATHINFO_EXTENSION);
        $base = ($directory !== '.' ? $directory.'/' : '').$filename.'-original';
        $target = $base.($extension !== '' ? '.'.$extension : '');
        $suffix = 1;

        while ($disk->exists($target)) {
            $target = $base.'-'.$suffix.($extension !== '' ? '.'.$extension : '');
            $suffix++;
        }

        $disk->copy($path, $target);

        return $target;
    }

    protected function deleteImageFiles(?string $image, ?string $original): void
    {
        $disk = Storage::disk('uploads');
        $paths = array_unique(array_filter([$image, $original]));

        foreach ($paths as $path) {
            $disk->delete($path);
        }
    }
}
