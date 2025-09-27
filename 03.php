<?php
include 'includes/header.php';

//Atributos
//Public
//Private
//Static
Class Empleado
{
    Public $nombre;
    Public $apellido;
    Public $direccion;
    Public $correo;
}

    $empleado = new Empleado;

    echo '<pre>';
        var_dump($empleado);
    echo '</pre>';


Class Empresa
{
    Public $nombre;
    Public $apellido;
    Public $direccion;
    Public $correo;
}

 $empresa = new Empresa;

 echo'<pre>';
 var_dump($empresa);
 
 echo'</pre>';
 
?>
