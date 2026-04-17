<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Visitas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-success">
  <div class="container">
    <span class="navbar-brand">Hospital App</span>
  </div>
</nav>

<div class="container mt-4">
  <h4>Lista de Visitas</h4>
  <hr>

  <a href="formulariovisita.php" class="btn btn-success mb-3">Nueva Visita</a>
  <a href="index.php" class="btn btn-secondary mb-3 ms-2">Inicio</a>

  <?php
  $visitas   = json_decode(file_get_contents("../datos/BDvisita.json"), true);
  $pacientes = json_decode(file_get_contents("../datos/BDpacientes.json"), true);
  $pacMap    = array_column($pacientes, 'nombre', 'id');
  ?>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Paciente</th>
        <th>Fecha</th>
        <th>Médico</th>
        <th>Medicamentos</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($visitas as $v): ?>
      <tr>
        <td><?= $v['id_visita'] ?></td>
        <td><?= $pacMap[$v['id_paciente']] ?></td>
        <td><?= $v['fechaVis'] ?></td>
        <td><?= $v['nombreMed'] ?></td>
        <td><?= $v['medicamentos'] ?></td>
        <td>
          <a href="../logica/editar_visita.php?id=<?= $v['id_visita'] ?>" class="btn btn-sm btn-warning">Editar</a>
          <a href="../logica/eliminar_visita.php?id=<?= $v['id_visita'] ?>" class="btn btn-sm btn-danger"
             onclick="return confirm('¿Eliminar esta visita?')">Eliminar</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

</div>
</body>
</html>