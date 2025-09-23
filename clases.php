<?php
// Archivo: clases.php
include "detalle.php";

class Tarea implements Detalles{
    public $id;
    public $titulo;
    public $descripcion;
    public $estado;
    public $prioridad;
    public $fechaCreacion;
    public $tipo;

    public function obtenerDetallesEspecificos(){
        $json = file_get_contents("tareas.json");
    }

    public function __construct($datos) {
        foreach ($datos as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
    }
}

class TareaDesarrollo extends Tarea {
    public $lenguajeProgramacion;
}
class TareaDiseño extends Tarea {
    public $herramientaDiseño;
}
class TareaTesting extends Tarea {
    public $tipoTest;
}

class GestorTareas {
    private $tareas = [];

    public function cargarTareas() {
        $json = file_get_contents('tareas.json');
        $data = json_decode($json, true);
        foreach ($data as $tareaData) {
            $tarea = new Tarea($tareaData);
            $this->tareas[] = $tarea;
        }
        
        return $this->tareas;
    }
}

// Implementar:
// 1. La interfaz Detalle
// 2. Modificar la clase Tarea para implementar la interfaz Detalle
// 3. Las clases TareaDesarrollo, TareaDiseno y TareaTesting que hereden de Tarea