<?php
$id = intval($_GET['id']);


$visitas = json_decode(file_get_contents("../datos/BDvisita.json"), true);
$visitas = array_values(array_filter($visitas, fn($v) => $v['id_visita'] != $id));
file_put_contents("../datos/BDvisita.json", json_encode($visitas, JSON_PRETTY_PRINT));

header("Location: ../presentacion/visitas_lista.php");
exit;
?>