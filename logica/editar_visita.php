<?php
$archivo   = "../datos/BDvisita.json";
$visitas   = json_decode(file_get_contents($archivo), true) ?? [];
$pacientes = json_decode(file_get_contents("../datos/BDpacientes.json"), true) ?? [];
$id        = intval($_GET['id']);

$idx = null;
foreach ($visitas as $i => $v) {
    if ($v['id_visita'] == $id) {
        $idx = $i;
        break;
    }
}

if ($idx === null) {
    echo "Visita no encontrada";
    exit;
}

$visita = $visitas[$idx];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $visitas[$idx] = [
        "id_visita"    => $id,
        "id_paciente"  => $_POST['ID'],
        "fechaVis"     => $_POST['fechaVis'],
        "nombreMed"    => $_POST['nombreMed'],
        "medicamentos" => $_POST['medicamentos']
    ];

    file_put_contents($archivo, json_encode($visitas, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    header("Location: ../presentacion/visitas_lista.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Visita</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-success">
  <div class="container">
    <span class="navbar-brand">Hospital App</span>
  </div>
</nav>

<div class="container mt-4">
  <h4>Editar Visita</h4>
  <hr>

  <form method="post">
    <div class="mb-3">
      <label class="form-label">Paciente</label>
      <select name="ID" class="form-select" required>
        <?php foreach ($pacientes as $p): ?>
          <option value="<?= $p['id'] ?>" <?= $p['id'] == $visita['id_paciente'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($p['nombre']) ?> — ID: <?= $p['id'] ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Fecha de la visita</label>
      <input type="date" name="fechaVis" class="form-control" value="<?= $visita['fechaVis'] ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Nombre del Médico</label>
      <input type="text" name="nombreMed" class="form-control" value="<?= $visita['nombreMed'] ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">¿Generó medicamentos?</label>
      <select name="medicamentos" class="form-select" required>
        <option value="Si" <?= $visita['medicamentos'] == 'Si' ? 'selected' : '' ?>>Si</option>
        <option value="No" <?= $visita['medicamentos'] == 'No' ? 'selected' : '' ?>>No</option>
      </select>
    </div>

    <button type="submit" class="btn btn-warning">Guardar</button>
    <a href="../presentacion/visitas_lista.php" class="btn btn-secondary ms-2">Cancelar</a>
  </form>
</div>

</body>
</html>