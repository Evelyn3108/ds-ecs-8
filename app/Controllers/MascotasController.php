<?php
namespace App\Controllers;
use App\Models\MascotaModel;

class MascotasController {
    private $model;

    public function __construct() {
        $this->model = new MascotaModel();
    }

    public function index() {
        $mascotas = $this->model->obtenerTodos();
        $title = 'Lista de Mascotas';
        $css_specific = 'mascota';
        $content = '../app/Views/Mascotas/index.php';
        require '../app/Views/layout.php';
    }

    public function crear() {
        $title = 'Crear Mascota';
        $css_specific = 'mascota';
        $content = '../app/Views/Mascotas/crear.php';
        require '../app/Views/layout.php';
    }

    public function guardar() {
        $this->model->agregar($_POST);
        header('Location: ' . BASE_URL . '/mascotas');
    }

    public function editar($id) {
        $mascota = $this->model->obtenerPorId($id);
        $css_specific = 'mascota';
        $content = '../app/Views/Mascotas/editar.php';
        require  '../app/Views/layout.php';
    }

    public function actualizar($id) {
        $this->model->actualizar($id, $_POST);
        header('Location: ' . BASE_URL . '/mascotas');
    }

    public function eliminar($id) {
        $this->model->eliminar($id);
        header('Location: ' . BASE_URL . '/mascotas');
    }
}
