<?php

namespace Controllers;

use Model\Cita;
use Model\CitasServicios;
use Model\Servicio;

class APIController {
    public static function index() {
        $servicios = Servicio::all();

        echo json_encode($servicios);
    }

    public static function guardar() {
        isAuth();

        // El dueño de la cita sale de la sesión, no del formulario
        $cita = new Cita([
            'fecha' => $_POST['fecha'] ?? '',
            'hora' => $_POST['hora'] ?? '',
            'usuarioId' => $_SESSION['id']
        ]);

        // JavaScript ya valida, pero se puede saltear: el servidor vuelve a revisar todo
        $idServicios = array_unique(explode(',', $_POST['servicios'] ?? ''));

        if(!$cita->esValida() || !Servicio::existenTodos($idServicios)) {
            http_response_code(422);
            echo json_encode(['resultado' => false]);
            return;
        }

        // Almacena la Cita y devuelve la ID
        $resultado = $cita->guardar();
        $id = $resultado['id'];

        // Almacena los Servicios con el ID de la Cita
        foreach($idServicios as $idServicio) {
            $citaServicio = new CitasServicios([
                'citaId' => $id,
                'servicioId' => $idServicio
            ]);
            $citaServicio->guardar();
        }

        echo json_encode(['resultado' => $resultado]);
    }

    public static function eliminar() {
        isAdmin();

        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
        $cita = $id ? Cita::find($id) : null;

        if($cita) {
            $cita->eliminar();
        }

        // Vuelve al día que se estaba mirando
        $fecha = $cita->fecha ?? date('Y-m-d');
        redirigir('/admin?fecha=' . $fecha);
    }
}
