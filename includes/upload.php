<?php
// Retorna o caminho da nova imagem, ou null quando nenhuma foi enviada.
function salvarImagem(): ?string {
    if (!isset($_FILES['imagem']) || $_FILES['imagem']['error'] === UPLOAD_ERR_NO_FILE) return null;
    $foto = $_FILES['imagem'];
    if ($foto['error'] !== UPLOAD_ERR_OK || $foto['size'] > 2 * 1024 * 1024) {
        throw new InvalidArgumentException('Envie uma foto de até 2 MB.');
    }
    $tipos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($foto['tmp_name']);
    if (!isset($tipos[$mime]) || !@getimagesize($foto['tmp_name'])) {
        throw new InvalidArgumentException('A foto deve ser uma imagem JPG, PNG ou WEBP válida.');
    }
    $nome = 'peca_' . bin2hex(random_bytes(12)) . '.' . $tipos[$mime];
    $caminho = 'uploads/' . $nome;
    if (!move_uploaded_file($foto['tmp_name'], __DIR__ . '/../' . $caminho)) {
        throw new RuntimeException('Falha ao gravar a imagem.');
    }
    return $caminho;
}
