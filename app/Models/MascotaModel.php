<?php
namespace App\Models;

use App\Database\Database;

class MascotaModel {
    private const NOMBRE_CLASE = MascotaModel::class;
    
    public $Id;
    public $Nombre;
    public $Especie;
    public $Raza;
    public $Edad;
    public $Propíetario;
    
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function obtenerTodos() {
        $stmt = $this->db->prepare("SELECT * FROM Mascotas");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_CLASS, self::NOMBRE_CLASE);
    }

    public function obtenerPorId($id) {
        $stmt = $this->db->prepare("SELECT * FROM Mascotas WHERE Id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetchObject(self::NOMBRE_CLASE);
    }

    public function agregar($data) {
        $stmt = $this->db->prepare("INSERT INTO Mascotas (Nombre, Especie, Raza, Edad, Propietario)
          VALUES (:n, :e, :r, :ed, :p)");
        return $stmt->execute([
            'n' => $data['nombre'],
            'e' => $data['especie'],
            'r' => $data['raza'],
            'ed' => $data['edad'],
            'p' => $data['propietario'] 
        ]);
    }

    public function actualizar($id, $data) {
        $stmt = $this->db->prepare("UPDATE Mascotas
                                        SET Nombre = :n,
                                            Especie = :e,
                                            Raza = :r,
                                            Edad = :ed,
                                            Propietario = :p
                                        WHERE Id = :id"
         );
        return $stmt->execute([
            'id' => $id,
            'n' => $data['nombre'],
            'e' => $data['especie'],
            'r' => $data['raza'],
            'ed' => $data['edad'],
            'p' => $data['propietario']
        ]);
    }

    public function eliminar($id) {
        $stmt = $this->db->prepare("DELETE FROM Mascotas WHERE Id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
