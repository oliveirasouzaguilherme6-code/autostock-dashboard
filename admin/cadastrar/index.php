<?php
require_once __DIR__ . '/../../includes/autenticacao.php';
exigirLogin();
$modoEdicao = false;
require __DIR__ . '/../../includes/form-produto.php';
