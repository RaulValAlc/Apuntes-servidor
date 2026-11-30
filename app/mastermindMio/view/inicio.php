<?php
    if(isset($_POST['submit'])){
        header('Location: index.php');
        exit;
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
    <form action="" method="POST">
        <fieldset>
            <legend>Acceder</legend>
            <input type="submit" value="Entrar" name="submit">
        </fieldset>
    </form>
</div>
</body>
</html>