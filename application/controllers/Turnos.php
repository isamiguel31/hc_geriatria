<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Turnos extends MY_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Turnos_model');
        $this->load->helper('form');
    }

    public function index() {
        $data['turnos'] = $this->Turnos_model->get_all();
        $this->load->view('turnos_view', $data);
    }

    public function guardar() {
        // Sanitización básica de CodeIgniter
        $data = $this->input->post(NULL, TRUE); 
        $this->Turnos_model->insert($data);
        redirect('turnos');
    }

    public function eliminar($id) {
        $this->Turnos_model->delete($id);
        redirect('turnos');
    }
}