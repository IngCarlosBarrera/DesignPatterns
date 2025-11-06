<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Interfaces\CharacterInterface;

class Character extends Model implements CharacterInterface  
//debia extender el modelo para heredar los metodos como this->name e implementar la interfase

{
    protected $fillable = [
        'name',
        'type',
        'base_power'
    ];

    public function getName(): string
    {
                return $this->name;
    }

    public function getPower(): int
    {
        return $this->base_power;
    }

}
