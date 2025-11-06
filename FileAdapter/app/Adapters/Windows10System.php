<?php

namespace App\Adapters;

use App\Models\File;

class Windows10System
{
    public function openFile(string $fileName, string $format, string $origin)
    {
        return File::create([
            'name' => $fileName,
            'format' => $format,
            'origin' => $origin,
        ]);
    }
}
