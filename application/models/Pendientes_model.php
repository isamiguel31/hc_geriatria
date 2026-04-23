<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pendientes_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function insert($data) {
        return $this->db->insert('pendientes', $data);
    }

    public function get_by_dni($dni) {
        return $this->db
            ->where('dni', $dni)
            ->get('pendientes')
            ->result();
    }

    public function delete($id) {
        return $this->db
            ->where('id', $id)
            ->delete('pendientes');
    }
}