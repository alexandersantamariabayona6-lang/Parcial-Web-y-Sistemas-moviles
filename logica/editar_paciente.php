<?php
$archivo   = "../datos/BDpacientes.json";
$pacientes = json_decode(file_get_contents($archivo), true);
$id        = intval($_GET['id']);

foreach ($pacientes as $i => $p) {
    if ($p['id'] == $id) { $idx = $i; break; }
}
$paciente = $pacientes[$idx];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pacientes[$idx] = ["id" => $id, "nombre" => $_POST['nombre'], "fechaNac" => $_POST['fechaNac'], "genero" => $_POST['genero']];
    file_put_contents($archivo, json_encode($pacientes, JSON_PRETTY_PRINT));

    header("Location: ../presentacion/pacientes_lista.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Paciente</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-primary">
  <div class="container">
    <span class="navbar-brand">Hospital App</span>
  </div>
</nav>

<div class="container mt-4">
  <h4>Editar Paciente</h4>
  <hr>

  <form method="post">
    <div class="mb-3">
      <label class="form-label">Nombre</label>
      <input type="text" name="nombre" class="form-control" value="<?= $paciente['nombre'] ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Fecha de nacimiento</label>
      <input type="date" name="fechaNac" class="form-control" value="<?= $paciente['fechaNac'] ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Género</label>
      <select name="genero" class="form-select">
        <option value="M" <?= $paciente['genero'] == 'M' ? 'selected' : '' ?>>Masculino</option>
        <option value="F" <?= $paciente['genero'] == 'F' ? 'selected' : '' ?>>Femenino</option>
      </select>
    </div>

    <button type="submit" class="btn btn-warning">Guardar</button>
    <a href="../pacientes_lista.php" class="btn btn-secondary ms-2">Cancelar</a>
  </form>
</div>

</body>
</html>