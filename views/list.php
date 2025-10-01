<?php

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Listado de empleados</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
  <h2>Empleados</h2>

  <?php if(!empty($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
  <?php endif; ?>

  <a class="btn btn-primary mb-3" href="?action=create">Crear empleado</a>

  <table class="table table-striped">
    <thead>
      <tr>
        <th>Nombre</th>
        <th>Email</th>
        <th>Sexo</th>
        <th>Área</th>
        <th>Boletín</th>
        <th>Modificar</th>
        <th>Eliminar</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($empleados as $e): ?>
        <tr>
          <td><?= htmlspecialchars($e['nombre']) ?></td>
          <td><?= htmlspecialchars($e['email']) ?></td>
          <td><?= $e['sexo'] === 'M' ? 'Masculino' : 'Femenino' ?></td>
          <td><?= htmlspecialchars($e['area']) ?></td>
          <td><?= $e['boletin'] ? 'Sí' : 'No' ?></td>
          <td><a class="btn btn-sm btn-outline-secondary" href="?action=edit&id=<?= $e['id'] ?>">Editar</a></td>
          <td>
            <a class="btn btn-sm btn-danger" href="?action=delete&id=<?= $e['id'] ?>"
               onclick="return confirm('¿Eliminar este empleado?')">Eliminar</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
