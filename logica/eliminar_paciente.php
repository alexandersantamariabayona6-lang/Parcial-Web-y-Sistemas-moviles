<?php
$id = intval($_GET['id'] ?? 0);

$pacientes = json_decode(file_get_contents("../datos/BDpacientes.json"), true) ?? [];
$pacientes = array_values(array_filter($pacientes, fn($p) => (int)$p['id'] !== $id));
file_put_contents("../datos/BDpacientes.json", json_encode($pacientes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

header("Location: ../presentacion/pacientes_lista.php?eliminado=1");
exit;
?>