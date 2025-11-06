<?php

namespace App\Http\Controllers;

use App\Models\Character; //migrando modelo
use App\Decorators\SwordDecorator;  //migrando decoradores
use App\Decorators\StaffDecorator;

use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index()
    {
        // Personajes base
        $warrior = new Character(['name' => 'Arthas', 'type' => 'Guerrero', 'base_power' => 50]);
        $mage = new Character(['name' => 'Merlin', 'type' => 'Mago', 'base_power' => 40]);

        // Decorar con armas
        $warriorWithSword = new SwordDecorator($warrior);
        $mageWithStaff = new StaffDecorator($mage);

        return response()->json([
            'Guerrero' => [
                'nombre' => $warriorWithSword->getName(),
                'poder_total' => $warriorWithSword->getPower(),
            ],
            'Mago' => [
                'nombre' => $mageWithStaff->getName(),
                'poder_total' => $mageWithStaff->getPower(),
            ],
        ]);
    }
}
