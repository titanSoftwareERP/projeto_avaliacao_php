<?php

spl_autoload_register(function ($nomeclasse) {
    $caminho = str_replace('\\', '/', $nomeclasse);
    $arquivo = BASE_DIR . '/' . $caminho . '.php';

    if (file_exists($arquivo))
        include $arquivo;
    else
        throw new Exception("Arquivo $arquivo não encontrado");
});