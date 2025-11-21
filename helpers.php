<?php
function manejarFoto($file, $carpeta_destino, $foto_actual = null) {
    if (!isset($file) || $file['error'] != 0) {
        return $foto_actual ?? '';
    }

    $nombre_archivo = basename($file['name']);

    if (!is_dir($carpeta_destino)) {
        mkdir($carpeta_destino, 0777, true);
    }

    $ruta_destino = rtrim($carpeta_destino, '/') . '/' . $nombre_archivo;

    if (move_uploaded_file($file['tmp_name'], $ruta_destino)) {
        return $nombre_archivo;
    } else {
        throw new Exception("Error al subir la foto.");
    }
}
?>
