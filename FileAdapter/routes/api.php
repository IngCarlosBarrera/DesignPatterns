<?php

use Illuminate\Support\Facades\Route;
use App\Adapters\{Windows7File, Windows10System, WindowsAdapter};

Route::get('/api', function () {
    // Simulación: archivo viejo de Word 2007
    $oldFile = new Windows7File('reporte', 'doc');
    $system = new Windows10System();
    $adapter = new WindowsAdapter($oldFile, $system);

    $converted = $adapter->convertAndOpen();

    return response()->json([
        'message' => 'Archivo convertido y aceptado por Windows 10.',
        'file' => $converted,
    ]);
});

