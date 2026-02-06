<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalculadoraController extends Controller
{
    public function sumar(Request $request)
    {
        $numero1 = $request->input('numero1');
        $numero2 = $request->input('numero2');

        if($numero1 === null || $numero2 === null) {
            return response()->json([
                "status" => false,
                "message" => "Debe enviar numero1 y numero 2"
            ], 400);
        }

        if(!is_numeric($numero1) || !is_numeric($numero2))
        {
            return response()->json([
                "status" => false,
                "message" => "Los valores son incorrecto"
            ], 400);
        }

        $resultado = $numero1 + $numero2;

        return response()->json([
            "status" => true,
            "Numero 1" => $numero1,
            "Numero 2" => $numero2,
            "Resultado de la suma" => $resultado
        ]);

    } 

    public function resta(Request $request)
    {
        $numero1 = $request->input('numero1');
        $numero2 = $request->input('numero2');

        if($numero1 === null || $numero2 === null) {
            return response()->json([
                "status" => false,
                "message" => "Debe enviar numero1 y numero 2"
            ], 400);
        }

        if(!is_numeric($numero1) || !is_numeric($numero2))
        {
            return response()->json([
                "status" => false,
                "message" => "Los valores son incorrecto"
            ], 400);
        }

        $resultado = $numero1 - $numero2;

        return response()->json([
            "status" => true,
            "Numero 1" => $numero1,
            "Numero 2" => $numero2,
            "Resultado de la resta:" => $resultado
        ]);
    } 

    public function multiplica (Request $request)
    {
        $numero1 = $request->input('numero1');
        $numero2 = $request->input('numero2');

        if($numero1 === null || $numero2 === null){
            return response()->json([
                    "status" => false,
                    "Mensaje"=> "Debe enviar numero1 y numero 2"
            ], 400);
        }

        $resultado = $numero1 * $numero2;

        return response()->json([
            "status" => true,
            "Resultado de la multiplicacion" => $resultado
        ], 400);  

    }

    public function dividir (Request $request)
    {
        $numero1 = $request->input('numero1');
        $numero2 = $request->input('numero2');

        if($numero1 === null || $numero2 === null){
            return response()->json([
                 "status"=> false,
                 "Mensaje"=> "De ingresar solo numero" 
            ], 400); 
        }

        $d = $numero1 / $numero2;

        return response()->json([
            "status"=> true,
            "EL rsultado de division es" =>$d
        ], 400);

    }



}