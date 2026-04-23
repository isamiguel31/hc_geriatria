<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pendientes extends MY_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Pendientes_model');
        $this->load->helper('form');
    }

    public function index() {
        $this->load->view('pendientes_view');
    }

    public function guardar() {
        $data = [
            'fecha'     => $this->input->post('fecha', TRUE),
            'pendiente' => $this->input->post('pendiente', TRUE),
            'dni'       => $this->input->post('dni', TRUE)
        ];
        $this->Pendientes_model->insert($data);
        redirect('pendientes');
    }

    public function buscar() {
        $dni = $this->input->post('buscar_dni', TRUE);
        $data['pendientes'] = $this->Pendientes_model->get_by_dni($dni);
        $this->load->view('pendientes_view', $data);
    }
}