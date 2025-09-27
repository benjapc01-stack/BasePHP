<?php
Include 'includes/header.php';

Class Empleado 
{ 
    Public $nombre;
    Public $apellido;
    Public $direccion;
    Public $correo;
    
    Public function __construct($nombre, $apellido, $direccion, $correo)
    {
        echo "Desde el Contrustructor";
        $this-> nombre = $nombre;
        $this-> apellido = $apellido;
        $this-> direccion = $direccion;
        $this-> correo = $correo;
    } 

}

$empleadofavorito = new Empleado('Juan', 'Carbajal', 'san miguel', 'fercarbajalcarbajal@gmai.com');

echo '<pre>';
    var_dump($empleadofavorito);
echo '</pre>';

Class Empresa
{
Public $nombre;
Public $apellido;
Public $direccion;
Public $correo;

Public function __construct($nombre, $apellido, $direccion, $correo)
{
$this-> nombre = $nombre;
$this-> apellido = $apellido;
$this-> direccion = $direccion;
$this-> correo = $correo;
}
}

$Empresa = new Empresa('Cristian', 'Castilla', 'Cuzco', 'CristianCas@gmail.com');

echo'<pre>';
var_dump($Empresa);
echo'</pre>';



?>