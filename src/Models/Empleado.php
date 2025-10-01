<?php

class Empleado {
    private $db;
    public function __construct(PDO $pdo) { $this->db = $pdo; }

    public function all() {
        $sql = "SELECT e.*, a.nombre as area
                FROM empleados e
                JOIN areas a ON e.area_id = a.id
                ORDER BY e.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM empleados WHERE id = ?");
        $stmt->execute([$id]);
        $emp = $stmt->fetch();
        if (!$emp) return null;
        $stmt = $this->db->prepare("SELECT r.* FROM roles r JOIN empleado_rol er ON r.id = er.rol_id WHERE er.empleado_id = ?");
        $stmt->execute([$id]);
        $emp['roles'] = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
        return $emp;
    }

    public function create(array $data) {
        try {
            $this->db->beginTransaction();
            $sql = "INSERT INTO empleados (nombre, email, sexo, area_id, boletin, descripcion) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                $data['nombre'],
                $data['email'],
                $data['sexo'],
                $data['area_id'],
                $data['boletin'],
                $data['descripcion']
            ]);
            $empId = $this->db->lastInsertId();

            if (!empty($data['roles']) && is_array($data['roles'])) {
                $stmtRel = $this->db->prepare("INSERT INTO empleado_rol (empleado_id, rol_id) VALUES (?, ?)");
                foreach ($data['roles'] as $r) {
                    $stmtRel->execute([$empId, $r]);
                }
            }
            $this->db->commit();
            return $empId;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM empleados WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function update($id, array $data) {
    try {
        $this->db->beginTransaction();
        $sql = "UPDATE empleados SET nombre=?, email=?, sexo=?, area_id=?, boletin=?, descripcion=? WHERE id=?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $data['nombre'],
            $data['email'],
            $data['sexo'],
            $data['area_id'],
            $data['boletin'],
            $data['descripcion'],
            $id
        ]);

        $stmtDel = $this->db->prepare("DELETE FROM empleado_rol WHERE empleado_id=?");
        $stmtDel->execute([$id]);

        if (!empty($data['roles']) && is_array($data['roles'])) {
            $stmtRel = $this->db->prepare("INSERT INTO empleado_rol (empleado_id, rol_id) VALUES (?, ?)");
            foreach ($data['roles'] as $r) {
                $stmtRel->execute([$id, $r]);
            }
        }

        $this->db->commit();
        return true;
    } catch (Exception $e) {
        $this->db->rollBack();
        throw $e;
    }
}

}
