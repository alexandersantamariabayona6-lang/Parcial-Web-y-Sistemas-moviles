<?php

$id_paciente  = trim($_POST['ID'] ?? '');
$fechaVis     = trim($_POST['fechaVis'] ?? '');
$nombreMed    = trim($_POST['nombreMed'] ?? '');
$medicamentos = trim($_POST['medicamentos'] ?? '');

if (empty($id_paciente) || empty($fechaVis) || empty($nombreMed) || empty($medicamentos)) {
    header("Location: ../presentacion/formulariovisita.php?error=1");
    exit;
}

$archivo = "../datos/BDvisita.json";

$visitas = json_decode(file_get_contents($archivo), true) ?? [];

if (empty($visitas)) {
    $id_visita = 1;
} else {
    $ids = array_column($visitas, 'id_visita');
    $id_visita = max($ids) + 1;
}

$nueva_visita = [
    "id_visita"    => $id_visita,
    "id_paciente"  => $id_paciente,
    "fechaVis"     => $fechaVis,
    "nombreMed"    => $nombreMed,
    "medicamentos" => $medicamentos
];

$visitas[] = $nueva_visita;

file_put_contents(
    $archivo,
    json_encode($visitas, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
);

header("Location: ../presentacion/visitas_lista.php?ok=1");
exit;
?>