<?php

use Utils\Controllers\Clave;

$opcion = $_POST["submit"] ?? "";
$ver_ocultar_clave = "Ver Clave";
$view = "layout";

switch ($opcion) {
    case "Empezar":
        break;
    case "Ver Clave":
        $ver_ocultar_clave = "Ocultar Clave";
        $html_clave = Clave::get_html_clave();
        break;
    case "Ocultar Clave":
        $ver_ocultar_clave = "Ver Clave";
        break;

    case "Resetear clave":
        unset($_SESSION["clave"]);
        $mensaje_js="Se ha reestablecido la clave";
        $titulo_js = "Resetear Clave";
        Clave::get_clave();
        break;
    case "Jugar":
        $partida = $_POST["combinacion"] ?? "";
        $jugada = new Jugada($partida);
        if ($jugada->validar_jugar()){
            $jugada->jugar();
            $html_jugada_actual = $jugada->save_jugada();
            $html_historico = Partida::get_historico_jugadas_html();
        }else{
            $mensaje_js="No has seleccionado 4 colores";
            $titulo_js="Jugada Incorrecta";
        }


    default:
        $view = "presentacion";


}