<?php

namespace App\Strategies;

use App\Interfaces\MessageStrategyInterface;

class JsonMessageStrategy implements MessageStrategyInterface
{
    public function show(string $message): string
    {
        return json_encode(['output' => $message], JSON_PRETTY_PRINT);
    }
}
