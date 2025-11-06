<?php
namespace App\Decorators;

class SwordDecorator extends CharacterDecorator
{
    public function getPower(): int
    {
        return $this->character->getPower() + 20;
    }

    public function getName(): string
    {
        return $this->character->getName() . ' con Espada';
    }
}
