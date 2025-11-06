<?php

namespace App\Services;

use App\Interfaces\MessageStrategyInterface;


class MessageContext
{
    private MessageStrategyInterface $strategy;

    public function __construct(MessageStrategyInterface $strategy)
    {
        $this->strategy = $strategy;
    }

    public function execute(string $message): string
    {
        return $this->strategy->show($message);
    }
}
