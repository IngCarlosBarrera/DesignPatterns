<?php

namespace App\Adapters;

class WindowsAdapter
{
    protected Windows7File $oldFile;
    protected Windows10System $system;

    public function __construct(Windows7File $oldFile, Windows10System $system)
    {
        $this->oldFile = $oldFile;
        $this->system = $system;
    }

    public function convertAndOpen()
    {
        // Extraemos info básica del nombre y formato
        $info = explode('.', $this->oldFile->getOldFile());
        $name = $info[0];
        $format = explode(' ', $info[1])[0];

        // Guardamos el archivo convertido en la BD
        return $this->system->openFile($name, $format, 'Windows7 (adaptado)');
    }
}
