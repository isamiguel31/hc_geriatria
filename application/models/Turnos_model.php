<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Turnos_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_all() {
        return $this->db
            ->order_by('fecha_hora', 'ASC') // Próximos turnos primero
            ->get('turnos')
            ->result();
    }

    public function insert($data) {
        return $this->db->insert('turnos', $data);
    }

    public function delete($id) {
        return $this->db
            ->where('id', $id)
            ->delete('turnos');
    }
}