<?php

require_once __DIR__ . '/GestorPartida.php';
session_start();

if (!isset($_SESSION['partida']) || !($_SESSION['partida'] instanceof GestorPartida)) {
    $_SESSION['partida'] = new GestorPartida();
}

$partida = $_SESSION['partida'];
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['reiniciar'])) {
        $partida = new GestorPartida();
        $_SESSION['partida'] = $partida;
        $mensaje = '¡Nueva partida! Adivina la combinación de cuatro colores.';
    } elseif (isset($_POST['jugar']) && !$partida->haTerminado()) {
        try {
            $combinacion = $_POST['combinacion'] ?? [];
            if (!is_array($combinacion)) {
                throw new InvalidArgumentException('Debes elegir exactamente cuatro colores.');
            }
            $resultado = $partida->jugar($combinacion);
            $_SESSION['partida'] = $partida;
            if ($resultado->getExactas() === 4) {
                $mensaje = '¡Felicidades! Has acertado la combinación.';
            } elseif ($partida->haTerminado()) {
                $mensaje = 'Se acabaron los intentos. ¡Prueba otra vez!';
            }
        } catch (InvalidArgumentException $exception) {
            $mensaje = $exception->getMessage();
        }
    }
}

$colores = Clave::COLORES;
$intentos = $partida->getJugadas();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mastermind</title>
    <style>
        :root {
            color-scheme: light;
            font-family: system-ui, sans-serif;
            background: #f3f4f6;
            color: #1f2937;
        }
        body {
            max-width: 760px;
            margin: 40px auto;
            padding: 0 20px;
        }
        main {
            padding: 28px;
            border-radius: 16px;
            background: white;
            box-shadow: 0 8px 30px #00000012;
        }
        h1, .centrado {
            text-align: center;
        }
        .colores, .combinacion, .fichas {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
        }
        .muestra, .ficha {
            display: inline-block;
            width: 22px;
            height: 22px;
            border: 2px solid #d1d5db;
            border-radius: 50%;
            vertical-align: middle;
        }
        .color-opcion {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }
        select, button {
            padding: 9px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font: inherit;
        }
        button {
            cursor: pointer;
            background: #2563eb;
            color: white;
            border: 0;
        }
        button[type="submit"][name="reiniciar"] {
            background: #4b5563;
        }
        .mensaje {
            min-height: 24px;
            text-align: center;
            font-weight: 600;
        }
        .historial {
            margin-top: 28px;
        }
        .intento {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .pistas {
            color: #4b5563;
            text-align: right;
        }
        @media (max-width: 520px) {
            .intento {
                align-items: flex-start;
                flex-direction: column;
            }
            .pistas {
                text-align: left;
            }
        }
    </style>
</head>
<body>
<main>
    <h1>Mastermind</h1>
    <p class="centrado">Adivina los cuatro colores y su orden. Puedes repetir colores. Tienes <?= GestorPartida::MAX_INTENTOS ?> intentos.</p>
    <div class="colores" aria-label="Colores disponibles">
        <?php foreach ($colores as $clave => $color): ?>
            <span class="color-opcion"><span class="muestra" style="background-color: <?= htmlspecialchars($color['hex'], ENT_QUOTES, 'UTF-8') ?>"></span><?= htmlspecialchars($color['nombre'], ENT_QUOTES, 'UTF-8') ?></span>
        <?php endforeach; ?>
    </div>

    <p class="mensaje" role="status"><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></p>

    <?php if (!$partida->haTerminado()): ?>
        <form method="post" class="centrado">
            <div class="combinacion">
                <?php for ($posicion = 0; $posicion < 4; $posicion++): ?>
                    <label>
                        <span class="sr-only">Color <?= $posicion + 1 ?></span>
                        <select name="combinacion[]" aria-label="Color <?= $posicion + 1 ?>">
                            <?php foreach ($colores as $clave => $color): ?>
                                <option value="<?= htmlspecialchars($clave, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($color['nombre'], ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                <?php endfor; ?>
            </div>
            <p>Intentos restantes: <?= $partida->getIntentosRestantes() ?></p>
            <button type="submit" name="jugar" value="1">Probar combinación</button>
        </form>
    <?php endif; ?>

    <?php if ($intentos !== []): ?>
        <section class="historial">
            <h2>Historial de intentos</h2>
            <?php foreach (array_reverse($intentos) as $numero => $intento): ?>
                <div class="intento">
                    <div>
                        <strong>Intento <?= count($intentos) - $numero ?>:</strong>
                        <span class="fichas">
                            <?php foreach ($intento->getColores() as $clave): ?>
                                <span class="ficha" title="<?= htmlspecialchars($colores[$clave]['nombre'], ENT_QUOTES, 'UTF-8') ?>" style="background-color: <?= htmlspecialchars($colores[$clave]['hex'], ENT_QUOTES, 'UTF-8') ?>"></span>
                            <?php endforeach; ?>
                        </span>
                    </div>
                    <div class="pistas">
                        <?= $intento->getExactas() ?> en posición correcta ·
                        <?= $intento->getDescolocadas() ?> color<?= $intento->getDescolocadas() === 1 ? '' : 'es' ?> en otra posición
                    </div>
                </div>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>

    <?php if ($partida->haTerminado()): ?>
        <p class="centrado"><strong>La combinación era:</strong></p>
        <div class="fichas" aria-label="Combinación secreta">
            <?php foreach ($partida->getClave()->getColores() as $clave): ?>
                <span class="ficha" title="<?= htmlspecialchars($colores[$clave]['nombre'], ENT_QUOTES, 'UTF-8') ?>" style="background-color: <?= htmlspecialchars($colores[$clave]['hex'], ENT_QUOTES, 'UTF-8') ?>"></span>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" class="centrado" style="margin-top: 20px">
        <button type="submit" name="reiniciar" value="1">Nueva partida</button>
    </form>
</main>
</body>
</html>
