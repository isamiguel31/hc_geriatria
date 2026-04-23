<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Controlador que se cargará al entrar a la raíz (Cámbialo según tu preferencia)
$autoload['model'] = array(); 
$route['default_controller'] = 'turnos'; 

// Rutas para Historias Clínicas (Permite pasar el DNI como parámetro en la URL)
$route['historias/pdf/(:any)'] = 'historias/generar_pdf/$1';
$route['historias/ver/(:any)'] = 'historias/buscar/$1';

// Manejo de errores 404
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;