<?php

namespace App\Adapters;

class Windows7File
{
    protected string $name;
    protected string $format;

    public function __construct(string $name, string $format)
    {
        $this->name = $name;
        $this->format = $format;
    }

    public function getOldFile(): string
    {
        return "{$this->name}.{$this->format} (formato Windows 7)";
    }
}
