<div>
    <h2>Opciones del juego</h2>

    <div class="flex flex-col gap-3">
        <form action="index.php" method="post">
            <button class="btn btn-primary" type="submit" value="<?=$ver_ocultar_clave?>" name="submit">
                <?=$ver_ocultar_clave?>
<!--                TODO el label es un valor que generaré en html -->
            </button>

            <button class="btn btn-outline btn-error" type="submit" value="Resetear clave" name="submit">
                Resetear clave
            </button>
        </form>
    </div>
</div>