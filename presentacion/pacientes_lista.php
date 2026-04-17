<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pacientes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-primary">
  <div class="container">
    <span class="navbar-brand">Hospital App</span>
  </div>
</nav>

<div class="container mt-4">
  <h4>Lista de Pacientes</h4>
  <hr>

  <a href="formulario.php" class="btn btn-primary mb-3">Nuevo Paciente</a>
  <a href="index.php" class="btn btn-secondary mb-3 ms-2">Inicio</a>

  <?php
  $pacientes = json_decode(file_get_contents("../datos/BDpacientes.json"), true);
  ?>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Fecha Nac.</th>
        <th>Género</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($pacientes as $p): ?>
      <tr>
        <td><?= $p['id'] ?></td>
        <td><?= $p['nombre'] ?></td>
        <td><?= $p['fechaNac'] ?></td>
        <td><?= $p['genero'] == 'M' ? 'Masculino' : 'Femenino' ?></td>
        <td>
          <a href="../logica/editar_paciente.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
          <a href="../logica/eliminar_paciente.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-danger"
             onclick="return confirm('¿Eliminar este paciente?')">Eliminar</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

</div>
</body>
</html>