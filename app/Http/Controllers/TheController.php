<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TheController extends Controller
{

    public function Form1to4and12View()
    {
        return view("Form1to4and12");
    }
    public function Form1to4and12(Request $request)
    {
        $value1 = $request->value1;
        $value2 = $request->value2;
        $value3 = $request->value3;
        switch ($value3) {
            case 'Somar':
                # code...
                return "Soma = " . $value1 + $value2;

            case 'Subtrair':
                # code...
                return "Subtracao = " . $value1 - $value2;

            case 'Multiplicar':
                # code...
                return "Multiplicacao = " . $value1 * $value2;

            case 'Dividir':
                # code...
                if ($value2 == 0)
                    return "Divisao por 0";
                else
                    return "Divisao = " . $value1 / $value2;

            case 'Elevar':
                # code...
                return "Elevacao = " . pow($value1, $value2);

            default:
                # code...
                break;
        }

    }

    public function Form5View()
    {
        return view("Form5");
    }
    public function Form5(Request $request)
    {
        $value1 = $request->value1;
        $value2 = $request->value2;
        $value3 = $request->value3;

        return "Media = " . ($value1 + $value2 + $value3) / 3;
    }

    public function Form6to7View()
    {
        return view("Form6to7");
    }
    public function Form6to7(Request $request)
    {
        $value1 = $request->value1;
        $value2 = $request->value2;

        switch ($value1) {

            case 'CtF':
                # code...
                //(x°C × 9/5) + 32 = y°F
                return ($value2 * 9 / 5) + 32 . " Fahrenheit";

            case 'FtC':
                # code...
                //(x°F − 32) × 5/9 = y°C
                return ($value2 - 32) * 5 / 9 . " Celsius";

            default:
                # code...
                break;
        }

    }

    public function Form8and10View()
    {
        return view("Form8and10");
    }
    public function Form8and10(Request $request)
    {
        $value1 = $request->value1;
        $value2 = $request->value2;
        $value3 = $request->value3;

        switch ($value1) {

            case 'area':
                # code...
                return "área = " . $value2 * $value3;

            case 'perimetro':
                # code...
                return "perimetro = " . $value2 * 2 + $value3 * 2;

            default:
                # code...
                break;
        }

    }

    public function Form9and11View()
    {
        return view("Form9and11");
    }
    public function Form9and11(Request $request)
    {
        $value1 = $request->value1;
        $value2 = $request->value2;

        switch ($value1) {

            case 'area':
                # code...
                return "área = " . M_PI * ($value2 * $value2);

            case 'perimetro':
                # code...
                return "perimetro = " . 2 * M_PI * $value2;

            default:
                # code...
                break;
        }

    }

    public function Form13to14View()
    {
        return view("Form13to14");
    }
    public function Form13to14(Request $request)
    {
        $value1 = $request->value1;
        $value2 = $request->value2;

        switch ($value1) {

            case '1':
                # code...
                return $value2 * 100 . " Centímetros";

            case '2':
                # code...
                return $value2 / 1.609 . " Milhas";

            default:
                # code...
                break;
        }

    }

    public function Form15View()
    {
        return view("Form15");
    }
    public function Form15(Request $request)
    {
        $value1 = $request->value1;
        $value2 = $request->value2;
        return "IMC  = " . $value1 / ($value2 * $value2);

    }

    public function Form16View()
    {
        return view("Form16");
    }
    public function Form16(Request $request)
    {
        $value1 = $request->value1;
        $value2 = $request->value2;
        return "Preço com desconto  = " . $value1 * (1 - ($value2 / 100));

    }

    public function Form17to18View()
    {
        return view("Form17to18");
    }
    public function Form17to18(Request $request)
    {
        $value1 = $request->value1;
        $value2 = $request->value2;
        $value3 = $request->value3;
        $value4 = $request->value4;

        switch ($value4) {

            case 'simples':
                # code...
                return "Juros simples = " . $value1 * $value2 * $value3;

            case 'composto':
                # code...
                return "Juros composto = " . $value1 * pow((1 + $value2), $value3);

            default:
                # code...
                break;
        }

    }

    public function Form19View()
    {
        return view("Form19");
    }
    public function Form19(Request $request)
    {
        $value1 = $request->value1;
        $segundosTotal = $value1 * 24 * 60 * 60;
        $minutosTotal = 0;
        $horasTotal = 0;
        while ($segundosTotal >= 60) {
            $minutosTotal += 1;
            $segundosTotal -= 60;
        }
        while ($minutosTotal >= 60) {
            $horasTotal += 1;
            $minutosTotal -= 60;
        }

        return "Horas:" . $horasTotal . "\nMinutos:" . $minutosTotal . "\nSegundos:" . $segundosTotal;

    }

    public function Form20View()
    {
        return view("Form20");
    }
    public function Form20(Request $request)
    {
        $value1 = $request->value1;
        $value2 = $request->value2;


        return "Velocidade média = " . $value1 / $value2;

    }
}
