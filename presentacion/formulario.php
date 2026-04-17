<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrar Paciente</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-primary">
  <div class="container">
    <span class="navbar-brand">Hospital App</span>
  </div>
</nav>

<div class="container mt-4">

  <h4>Registrar Paciente</h4>
  <hr>

  <?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger">Todos los campos son obligatorios.</div>
  <?php endif; ?>

  <form action="../logica/paciente.php" method="post">

    <div class="mb-3">
      <label class="form-label">Nombre del paciente</label>
      <input type="text" name="nombre" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Fecha de nacimiento</label>
      <input type="date" name="fechaNac" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Género</label>
      <select name="genero" class="form-select" required>
        <option value="">Seleccione...</option>
        <option value="M">Masculino</option>
        <option value="F">Femenino</option>
      </select>
    </div>

    <button type="submit" class="btn btn-primary">Registrar</button>
    <a href="index.php" class="btn btn-secondary ms-2">Cancelar</a>

  </form>

</div>
</body>
</html>