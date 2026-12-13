<?php

use controllers\InviteController;

// A landing page não consulta o banco de dados.
// As demais páginas continuam carregando a conexão normalmente.
define('SKIP_DATABASE', true);

require_once 'app.php';
makePage('index', [
    
]);
