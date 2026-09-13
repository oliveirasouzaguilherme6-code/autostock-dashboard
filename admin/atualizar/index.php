<?php
require_once __DIR__ . '/../../includes/autenticacao.php';
exigirLogin();
$modoEdicao = true;
require __DIR__ . '/../salvar/index.php';
