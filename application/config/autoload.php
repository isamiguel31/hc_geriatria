<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Cargamos la base de datos, sesiones y validación de formularios
$autoload['libraries'] = array('database', 'session', 'form_validation');

// Cargamos drivers (generalmente vacío)
$autoload['drivers'] = array();

// Cargamos helpers esenciales para URLs y Formularios (necesarios para form_open y site_url)
$autoload['helper'] = array('url', 'form', 'html');

// Archivos de configuración adicionales
$autoload['config'] = array();

// Archivos de lenguaje
$autoload['language'] = array();

// Modelos que quieres que estén disponibles en todo el software
$autoload['model'] = array();