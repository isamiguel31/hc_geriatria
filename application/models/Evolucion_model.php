<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Evolucion_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        // Carga la base de datos si no está en autoload
        $this->load->database();
    }

    public function insert($data) {
        // Query Builder escapa automáticamente los valores para prevenir SQL Injection
        return $this->db->insert('evolucion', $data);
    }

    public function get_by_dni($dni) {
        return $this->db
            ->where('dni', $dni)
            ->order_by('fecha', 'DESC') // Ordenamos por fecha más reciente
            ->get('evolucion')
            ->result();
    }
}