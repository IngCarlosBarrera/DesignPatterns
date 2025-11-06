<?php 
namespace App\Services;

use App\Services\Contract\Character;
use App\Services\Contract\CarrierFactory;
use App\Services\Characters\Zombie;
use App\Services\Characters\Skeleton;
use InvalidArgumentException;

class CharacterFactory {
//Criterio simple:

//Criterio principal es el Nivel ($Level)
//Nivel 1-10 : Skeleton
//Nivel 11-20 : Zombie



    public static function make(int $Level): Character
    {
       //crear personaje en base al nivel
        $level=strtolower(trim($level));
        if ($level >=1 && $level <=10) 
            {
            return new Skeleton();
            } 
        elseif ($level >=11 && $level <=20) {
        return new Zombie();
        } 
        else 
        {
            throw new InvalidArgumentException("Nivel no valido para crear un personaje");
        }
    
    }

}