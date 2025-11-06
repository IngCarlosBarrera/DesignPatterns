<?php
namespace App\Services\Contract;
use App\Services\Contract\Character;

class Zombie implements Character
{
   public function MonsterType(): string
   {
        return "Zombie";
   }
   
   public function attack(int $level): string 
   {

        if($level >=11 && $level < 13) {
            return "Zombie attack is single bite";
        }
        elseif($level >=14 && $level < 18){
            return "Zombie attack is a double bite";
        }
        else{
            return "Zombie attack is a triple bite";
        }
    }
        
   
    public function SpeedAttack(int $level): float {

        if($level >=11 && $level < 13) {
            return "Zombie walks slowly";
        }
        elseif($level >=14 && $level < 18){
            return "Zombie walks normally";
        }
        else{
            return "Zombie run and jumps quickly";
        }
    }
}