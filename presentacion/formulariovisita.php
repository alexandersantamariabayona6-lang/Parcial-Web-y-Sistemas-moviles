<?php
$json = file_get_contents("../datos/BDpacientes.json");
$resultado = json_decode($json, true) ?? [];
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrar Visita</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-success">
  <div class="container">
    <span class="navbar-brand">Hospital App</span>
  </div>
</nav>

<div class="container mt-4">

  <h4>Registrar Visita</h4>
  <hr>

  <?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger">Todos los campos son obligatorios.</div>
  <?php endif; ?>

  <form action="../logica/visita.php" method="post">

    <div class="mb-3">
      <label class="form-label">Paciente</label>
      <select name="ID" class="form-select" required>
        <option value="">Seleccione un paciente...</option>
        <?php foreach ($resultado as $p): ?>
          <option value="<?= $p['id'] ?>">
            <?= htmlspecialchars($p['nombre']) ?> — ID: <?= $p['id'] ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Fecha de la visita</label>
      <input type="date" name="fechaVis" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Nombre del Médico</label>
      <input type="text" name="nombreMed" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">¿Generó medicamentos?</label>
      <select name="medicamentos" class="form-select" required>
        <option value="Si">Si</option>
        <option value="No">No</option>
      </select>
    </div>

    <button type="submit" class="btn btn-success">Registrar Visita</button>
    <a href="index.php" class="btn btn-secondary ms-2">Cancelar</a>

  </form>

</div>
</body>
</html>