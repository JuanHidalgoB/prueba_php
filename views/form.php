<?php

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Crear empleado</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
  <h2><?= isset($old['id']) ? 'Editar empleado' : 'Crear empleado' ?></h2>
  <p class="text-muted">Los campos con asteriscos (*) son obligatorios</p>

  <?php if(!empty($errors)): ?>
    <div class="alert alert-danger">
      <ul class="mb-0">
        <?php foreach($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>"; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form id="empleadoForm" action="<?= isset($old['id']) ? '?action=edit&id='.$old['id'] : '?action=create' ?>" method="post" novalidate>

    <div class="mb-3">
      <label class="form-label">Nombre completo *</label>
      <input type="text" name="nombre" class="form-control" placeholder="Nombre completo del empleado"
             value="<?= htmlspecialchars($old['nombre'] ?? '') ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Correo electrónico *</label>
      <input type="email" name="email" class="form-control" placeholder="Correo electrónico"
             value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Sexo *</label><br>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="sexo" id="sexM" value="M" <?= (isset($old['sexo']) && $old['sexo']=='M')?'checked':'' ?>>
        <label class="form-check-label" for="sexM">Masculino</label>
      </div>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="sexo" id="sexF" value="F" <?= (isset($old['sexo']) && $old['sexo']=='F')?'checked':'' ?>>
        <label class="form-check-label" for="sexF">Femenino</label>
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">Área *</label>
      <select name="area_id" class="form-select" required>
        <option value="">-- seleccionar --</option>
        <?php foreach($areas as $a): ?>
          <option value="<?= $a['id'] ?>" <?= (isset($old['area_id']) && $old['area_id']==$a['id'])?'selected':'' ?>>
            <?= htmlspecialchars($a['nombre']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Descripción *</label>
      <textarea name="descripcion" class="form-control" rows="4" required><?= htmlspecialchars($old['descripcion'] ?? '') ?></textarea>
    </div>

    <div class="mb-3 form-check">
      <input type="checkbox" class="form-check-input" id="boletin" name="boletin" <?= (isset($old['boletin']) && $old['boletin'])?'checked':'' ?>>
      <label class="form-check-label" for="boletin">Deseo recibir boletín informativo</label>
    </div>

    <div class="mb-3">
      <label class="form-label">Roles *</label>
      <div>
        <?php foreach($roles as $r): ?>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="roles[]" value="<?= $r['id'] ?>"
              id="role-<?= $r['id'] ?>" <?= (isset($old['roles']) && in_array($r['id'], (array)$old['roles']))?'checked':'' ?>>
            <label class="form-check-label" for="role-<?= $r['id'] ?>"><?= htmlspecialchars($r['nombre']) ?></label>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="?action=list" class="btn btn-secondary">Volver</a>
  </form>
</div>

<script src="assets/js/validation.js"></script>
</body>
</html>
