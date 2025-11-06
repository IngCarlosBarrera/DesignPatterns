<?php

namespace App\Strategies;

use App\Interfaces\MessageStrategyInterface;

class ConsoleMessageStrategy implements MessageStrategyInterface
{
    public function show(string $message): string
    {
        return "📢 Console Output: " . $message;
    }
}
