<?php
session_start();
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/Models/Empleado.php';
require_once __DIR__ . '/../src/Models/Area.php';
require_once __DIR__ . '/../src/Models/Role.php';

$db = (new Database())->pdo();
$empleadoModel = new Empleado($db);
$areaModel = new Area($db);
$roleModel = new Role($db);

$action = $_GET['action'] ?? 'list';

if ($action === 'list') {
    $empleados = $empleadoModel->all();
    require __DIR__ . '/../views/list.php';
    exit;
}

if ($action === 'create') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $nombre = trim($_POST['nombre'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $sexo = $_POST['sexo'] ?? '';
        $area_id = (int)($_POST['area_id'] ?? 0);
        $boletin = isset($_POST['boletin']) ? 1 : 0;
        $descripcion = trim($_POST['descripcion'] ?? '');
        $roles = isset($_POST['roles']) ? array_map('intval', $_POST['roles']) : [];

        $errors = [];

        if ($nombre === '') $errors[] = 'El nombre es obligatorio';
        if (!preg_match('/^[A-Za-zÀ-ÿ\s]+$/u', $nombre)) $errors[] = 'El nombre solo permite letras y espacios';
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email inválido';
        if (!in_array($sexo, ['M','F'])) $errors[] = 'Selecciona el sexo';
        if ($area_id <= 0) $errors[] = 'Selecciona un área';
        if ($descripcion === '') $errors[] = 'La descripción es obligatoria';

        if ($errors) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            header('Location: ?action=create');
            exit;
        }

        $id = $empleadoModel->create([
            'nombre'=>$nombre,
            'email'=>$email,
            'sexo'=>$sexo,
            'area_id'=>$area_id,
            'boletin'=>$boletin,
            'descripcion'=>$descripcion,
            'roles'=>$roles
        ]);
        $_SESSION['success'] = 'Empleado creado correctamente';
        header('Location: ?action=list');
        exit;
    }

    $areas = $areaModel->all();
    $roles = $roleModel->all();
    $old = $_SESSION['old'] ?? [];
    $errors = $_SESSION['errors'] ?? [];
    unset($_SESSION['old'], $_SESSION['errors']);
    require __DIR__ . '/../views/form.php';
    exit;
}

if ($action === 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $empleadoModel->delete($id);
        $_SESSION['success'] = 'Empleado eliminado';
    }
    header('Location: ?action=list');
    exit;
}

if ($action === 'edit') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id <= 0) {
        header('Location: ?action=list');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $nombre = trim($_POST['nombre'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $sexo = $_POST['sexo'] ?? '';
        $area_id = (int)($_POST['area_id'] ?? 0);
        $boletin = isset($_POST['boletin']) ? 1 : 0;
        $descripcion = trim($_POST['descripcion'] ?? '');
        $roles = isset($_POST['roles']) ? array_map('intval', $_POST['roles']) : [];

        $errors = [];
        if ($nombre === '') $errors[] = 'El nombre es obligatorio';
        if (!preg_match('/^[A-Za-zÀ-ÿ\s]+$/u', $nombre)) $errors[] = 'El nombre solo permite letras y espacios';
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email inválido';
        if (!in_array($sexo, ['M','F'])) $errors[] = 'Selecciona el sexo';
        if ($area_id <= 0) $errors[] = 'Selecciona un área';
        if ($descripcion === '') $errors[] = 'La descripción es obligatoria';

        if ($errors) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            header("Location: ?action=edit&id=$id");
            exit;
        }

        $empleadoModel->update($id, [
            'nombre'=>$nombre,
            'email'=>$email,
            'sexo'=>$sexo,
            'area_id'=>$area_id,
            'boletin'=>$boletin,
            'descripcion'=>$descripcion,
            'roles'=>$roles
        ]);
        $_SESSION['success'] = 'Empleado actualizado correctamente';
        header('Location: ?action=list');
        exit;
    }

    $empleado = $empleadoModel->find($id);
    if (!$empleado) {
        header('Location: ?action=list');
        exit;
    }
    $areas = $areaModel->all();
    $roles = $roleModel->all();
    $old = $empleado;
    $old['roles'] = $empleado['roles'];
    $errors = $_SESSION['errors'] ?? [];
    unset($_SESSION['errors']);
    require __DIR__ . '/../views/form.php';
    exit;
}


