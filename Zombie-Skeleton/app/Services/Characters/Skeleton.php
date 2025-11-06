<?php
namespace App\Services\Contract;
use App\Services\Contract\Character;

class Skeleton implements Character

//character until level 10 is an skeleton 
//Inside that range we have different attacks and speeds behaviors

{
   public function MonsterType(): string
   {
        return "Skeleton";
   }
   
   public function attack(int $level): string 
   {

        if($level < 3) {
            return "Skeleton attack is just a punch";
        }
        elseif($level >=4 && $level < 8){
            return "Skeleton attack is a slash";
        }
        else{
            return "Skeleton attack is a powerful strike";
        }
    }
        
   
    public function SpeedAttack(int $level): float {

        if($level < 3) {
            return "Skeleton speed is like a turtle";
        }
        elseif($level >=4 && $level < 8){
            return "Skeleton speed is like a human";
        }
        else{
            return "Skeleton speed is like a lightning";
        }
    }
}