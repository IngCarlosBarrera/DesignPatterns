<?php
namespace App\Decorators;

use App\Interfaces\CharacterInterface;

abstract class CharacterDecorator implements CharacterInterface
{
    protected CharacterInterface $character;

    public function __construct(CharacterInterface $character)
    {
        $this->character = $character;
    }

    public function getName(): string
    {
        return $this->character->getName();
    }

    public function getPower(): int
    {
        return $this->character->getPower();
    }
}
