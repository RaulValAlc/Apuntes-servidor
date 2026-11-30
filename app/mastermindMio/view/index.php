<?php
require_once '../class/Clave.php';
require_once '../class/Jugada.php';
require_once '../class/controllers/GestorJuego.php';
session_start();
if (!isset($_SESSION['clave']) || !($_SESSION['clave'] instanceof Clave)) {
    $claveGanadora = new Clave(null, null, null, null);
    $_SESSION['clave'] = $claveGanadora;
} else {
    $claveGanadora = $_SESSION['clave'];
}
if (!isset($_SESSION['gestor'])) {
    $gestor = new GestorJuego();
    $_SESSION['gestor'] = $gestor;
} else {
    $gestor = $_SESSION['gestor'];
}
$mensaje = "";
if (isset($_POST['resetear'])) {
    $claveGanadora->generarClave();
    unset($_SESSION['jugadas']);
    $gestor = new GestorJuego();
    $_SESSION['gestor'] = $gestor;
    $mensaje = "Se ha reseteado la clave correctamente";
}
$ver = false;
if (isset($_POST['verClave'])) {
    $mensaje = $claveGanadora->__toString();
    $ver = true;
}
if (isset($_POST['ocultarClave'])) {
    $ver = false;
}
if (isset($_POST['submit'])) {
    if ($_POST['color0'] == 'color' || $_POST['color1'] == 'color' || $_POST['color2'] == 'color' || $_POST['color3'] == 'color') {
        $mensaje = "Debes poner todos los colores";
    } else {
        $clave = new Clave($_POST['color0'], $_POST['color1'], $_POST['color2'], $_POST['color3']);
        $datos = $gestor->comprobarAciertos($claveGanadora, $clave);
        if ($datos[0] != 4) {
            if ($gestor->getIntentos() > 0) {
                // El juego sigue
                $mensaje = "Aciertos: " . $datos[0] . " Posiciones movidas: " . $datos[1];
                $jug = new Jugada($clave, $datos);
                if (isset($_SESSION['jugadas'])) {
                    $jugadas = $_SESSION['jugadas'];
                } else {
                    $jugadas = [];
                }
                $jugadas[] = $jug;
                $_SESSION['jugadas'] = $jugadas;
            } else {
                header('Location: fin.php?mensaje=Derrota');
                exit;
            }
        } else {
            header('Location: fin.php?mensaje=Victoria');
            exit;
        }
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>
<div class="contenedor">
    <h1>MASTERMIND</h1>
<form action="" method="POST">
    <fieldset>
        <legend>Opciones del juego</legend>
        <button name="resetear" type="submit">Resetear clave</button>
        <?php
        if (!$ver) {
            echo '<button name="verClave" type="submit">Ver clave</button><br/>';
        } else {
            echo '<button name="ocultarClave" type="submit">Ocultar clave</button><br/>';
        }
        ?>

    </fieldset>
</form>
<hr/>
<form action="" method="POST">
    <?php
    for ($i = 0; $i < 4; $i++) {
        echo '<select name="color' . $i . '">';
        echo '<option value="color" selected>Color</option>';
        echo '<option value="azul">Azul</option>';
        echo '<option value="rojo">Rojo</option>';
        echo '<option value="naranja">Naranja</option>';
        echo '<option value="verde">Verde</option>';
        echo '<option value="violeta">Violeta</option>';
        echo '<option value="amarillo">Amarillo</option>';
        echo '<option value="marron">Marron</option>';
        echo '<option value="rosa">Rosa</option>';
        echo '</select>';
    }
    ?>
    <input type="submit" value="Jugar" name="submit">
</form>
    <div class="mensaje"><?= $mensaje ?></div>
<table>
    <thead>
    <tr>
        <th>Num Jugada</th>
        <th>Clave</th>
        <th>Aciertos</th>
        <th>Movidas</th>
    </tr>
    </thead>
    <tbody>
    <?php
    if (isset($_SESSION['jugadas'])) {
        $jugadas = $_SESSION['jugadas'];
        for ($i = 0; $i < count($jugadas); $i++) {
            echo '<tr>';
            echo '<td>' . ($i + 1) . '</td>';
            echo '<td>' . $jugadas[$i]->getClave() . '</td>';
            echo '<td>' . $jugadas[$i]->getAciertos() . '</td>';
            echo '<td>' . $jugadas[$i]->getMovidas() . '</td>';
            echo '</tr>';
        }
    }
    ?>
    </tbody>
</table>
</div>
</body>
</html>
