<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Evolucion extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Evolucion_model');
        // El helper 'form' es necesario para usar form_open()
        $this->load->helper('form');
    }

    public function index() {
        $this->load->view('evolucion_view');
    }

    public function guardar() {
        // El segundo parámetro TRUE activa el filtro XSS para mayor seguridad
        $data = [
            'fecha'     => $this->input->post('fecha', TRUE),
            'evolucion' => $this->input->post('evolucion', TRUE),
            'dni'       => $this->input->post('dni', TRUE)
        ];

        $this->Evolucion_model->insert($data);
        redirect('evolucion');
    }

    public function buscar() {
        $dni = $this->input->post('dni', TRUE);
        $data['evoluciones'] = $this->Evolucion_model->get_by_dni($dni);

        $this->load->view('evolucion_view', $data);
    }
}