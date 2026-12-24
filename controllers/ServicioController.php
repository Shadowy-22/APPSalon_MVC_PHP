<?php

namespace Controllers;

use MVC\Router;
use Model\Servicio;

class ServicioController{
    public static function index(Router $router) {
        isAdmin();

        $servicios = Servicio::all();

        $router->render('servicios/index', [
            'nombre' => $_SESSION['nombre'],
            'servicios' => $servicios
        ]);
    }

    public static function crear(Router $router) {
        isAdmin();

        $servicio = new Servicio;
        $alertas = [];

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $servicio->sincronizar([
                'nombre' => $_POST['nombre'] ?? '',
                'precio' => $_POST['precio'] ?? ''
            ]);

            // Validación
            $alertas = $servicio->validar();

            if(empty($alertas)) {
                $servicio->guardar();
                redirigir('/servicios');
            }
        }

        $router->render('/servicios/crear', [
            'nombre' => $_SESSION['nombre'],
            'servicio' => $servicio,
            'alertas' => $alertas
        ]);
    }

    public static function actualizar(Router $router) {
        isAdmin();

        $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
        $servicio = $id ? Servicio::find($id) : null;

        if(!$servicio) {
            redirigir('/servicios');
        }

        $alertas = [];

        if($_SERVER['REQUEST_METHOD'] === 'POST') {

            $servicio->sincronizar([
                'nombre' => $_POST['nombre'] ?? '',
                'precio' => $_POST['precio'] ?? ''
            ]);

            $alertas = $servicio->validar();

            if(empty($alertas)){
                $servicio->guardar();
                redirigir('/servicios');
            }
        }

        $router->render('servicios/actualizar', [
            'nombre' => $_SESSION['nombre'],
            'servicio' => $servicio,
            'alertas' => $alertas
        ]);
    }

    public static function eliminar() {
        isAdmin();

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
            $servicio = $id ? Servicio::find($id) : null;

            if($servicio) {
                $servicio->eliminar();
            }
            redirigir('/servicios');
        }
    }
}