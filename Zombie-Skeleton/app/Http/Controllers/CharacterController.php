<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use vendor\laravel\framework\src\Illuminate\Support\Facades\DB; //Query builder
use App\Factories\CharacterFactory;
use App\Models\Characters;


class CharacterController extends Controller
{
    

    //Desarrollando funciones POST
    
    public function store(Request $request)
    {
        //validar los campos que llegan por el request,
        //estos vedran siendo los parametros necesarios para crear el personaje
        //con el factory
        $data=$request->validate([
            'level'=>'requested|int|max:20|min:1'

        ]);
        //crear personaje con factory
        $Character=CharacterFactory::make($data['level']);

        //una vez creado el personaje, usamos todos los metodos que nos
        //serviran para generar las salida que posteriorment 
        //guardaremos e imprimiremos

        //generando los atributos del personaje
        //Not Applicable porque son solo returns sin mayor procesamiento


        //almacenar los atributos del personaje en la base de datos
         $Character=Character::create([
                'type'=>$Character->MonsterType(),
                'level'=>$data['level'],
                'attack'=>$Character->attack($data['level']),
                'speed_attack'=>$Character->SpeedAttack($data['level'])
         ]);

        //imprimir el resultado en pantalla usando un json
       return response()->json($Character,201);
    }

    //Desarrollando funciones GET
    public function index()
    {
        //obtener todos los personajes de la base de datos
        $characters=Characters::all();
        return response()->json($characters);
    }

    //obtener todos los tipos de ataque por nivel especificado
    public function getAttackByLevel(int $level)
    {
        $character==Characters::where('level',$level);
        if (!$character) {
            return response()->json(['message'=>'Ataque no encontrado para el nivel especificado'],404);
        }
        return response()->json([
            'type'=>$character->type,
            'attack'=>$character->attack
        ]);


    }

    //obtener todas las velocidades de ataque por nivel especificado
    public function getSpeedAttackbyLevel(int $level)
    {
        $character=Characters::where('level',$level);
        if(!$character){
            return response()->json(['message'=>'Velocidad no encontrada para el nivel especificado'],404); 
        }
        return respones()->json([
            'type'=>$character->type,
            'speed_attack'=>$character->speed_attack 
        ]);
    }
}
