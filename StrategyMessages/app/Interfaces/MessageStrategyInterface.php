<?php

namespace App\Interfaces;

interface MessageStrategyInterface
{
    public function show(string $message): string;
}
