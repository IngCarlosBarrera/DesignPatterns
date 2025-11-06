<?php
//Creamos interfase que por herencia generara las distintas clases en base al criterio del factory
//Una interfase lista unicamente los metodos que son comunes a las clases

namespace App\Services\Contract;

interface Character
{
    public function MonsterType(): string;  // en base a este parametro Factory generara el objeto adecuado
    public function attack(int $level): string;   //en base al nivel va a tener cierto tipo de ataque
    public function SpeedAttack(int $level): float;  //en base al nivel va a tener cierta velocidad de ataque
}
