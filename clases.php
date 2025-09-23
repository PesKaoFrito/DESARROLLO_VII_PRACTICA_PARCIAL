<?php
// Archivo: clases.php

class Tarea {
    public $id;
    public $titulo;
    public $descripcion;
    public $estado;
    public $prioridad;
    public $fechaCreacion;
    public $tipo;

    public function __construct($datos) {
        foreach ($datos as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
    }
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

    public function agregarTarea($tituloTarea, $descripcionTarea, $prioridadTarea, $tipoTarea) {
        $idTarea = count($this->tareas) + 1;
        $fecha = date('Y-m-d');
        $prioridad = 1;
        $nuevaTarea = ', 
        {
            "id": "$idTarea",
            "titulo": "$tituloTarea",
            "descripcion": "$descripcionTarea",
            "estado": "pendiente",
            "prioridad": $prioridadTarea,
            "fechaCreacion": "$fecha",
            "tipo": "$tipoTarea"
        }';
    
    }

    public function eliminarTarea($id){

    }

    public function actualizarTarea($tarea){

    }

    public function actualizarEstadoTarea($id,$nuevoEstado){

    }

    public function buscarTareasPorEstado($estado){

    }

    public function listarTareas($filtroEstado = ""){
        
    }


    
}

// Implementar:
// 1. La interfaz Detalle
// 2. Modificar la clase Tarea para implementar la interfaz Detalle
// 3. Las clases TareaDesarrollo, TareaDiseno y TareaTesting que hereden de Tarea