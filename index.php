<?php

    $rotaAtual = $_SERVER['REQUEST_URI'];

    $rotas = match ($rotaAtual){
        '/' =>  '/Pages/login.php',
        '/registrar' => '/Pages/registro.php',
        default => '/Pages/404.php'
    };

    require __DIR__ . $rotas;