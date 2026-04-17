<?php

$nombre   = trim($_POST['nombre']   ?? '');
$fechaNac = trim($_POST['fechaNac'] ?? '');
$genero   = trim($_POST['genero']   ?? '');

if (empty($nombre) || empty($fechaNac) || empty($genero)) {
    header("Location: ../presentacion/formulario.php?error=1");
    exit;
}
$ruta = "../datos/BDpacientes.json";

if (!file_exists($ruta)) {
    file_put_contents($ruta, json_encode([]));
}
$pacientes = json_decode(file_get_contents($ruta), true) ?? [];

if (empty($pacientes)) {
    $id = 1;
} else {
    $ids = array_column($pacientes, 'id');
    $id = max($ids) + 1;
}

$pacientes[] = [
    "id" => $id,
    "nombre" => $nombre,
    "fechaNac" => $fechaNac,
    "genero" => $genero
];
file_put_contents($ruta, json_encode($pacientes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

header("Location: ../presentacion/pacientes_lista.php?ok=1");
exit;