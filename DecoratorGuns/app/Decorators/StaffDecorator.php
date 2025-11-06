<?php
namespace App\Decorators;

class StaffDecorator extends CharacterDecorator
{
    public function getPower(): int
    {
        return $this->character->getPower() + 15;
    }

    public function getName(): string
    {
        return $this->character->getName() . ' con Baculo';
    }
}
