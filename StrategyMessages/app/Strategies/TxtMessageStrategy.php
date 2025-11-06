<?php

namespace App\Strategies;

use App\Interfaces\MessageStrategyInterface;

class TxtMessageStrategy implements MessageStrategyInterface
{
    public function show(string $message): string
    {
        $filePath = storage_path('app/message_output.txt');
        file_put_contents($filePath, $message);
        return "Message saved to: " . $filePath;
    }
}
