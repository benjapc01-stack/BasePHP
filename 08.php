<?php
include 'includes/header.php';

Class Empleado
{
    Protected $nombre;
    Public $apellido;
    Public $direccion;
    Public $correo;
    Public $codigo;

    Public function __construct ($nombre, $apellido, $direccion, $correo, $codigo)
    {
        $this-> nombre = $nombre; 
        $this-> apellido = $apellido;
        $this-> direccion = $direccion;
        $this-> correo = $correo;
        $this-> codigo = $codigo; 
    }

    public function getNombre()
    {
        echo 'Sacando información de la variable protegida: ';
        return $this -> nombre;
    }
}

$empleado = new Empleado ('fernando', 'carbajal', 'san miguel', 'fercarbajalcarbajal@gmail.com', 123 );
//Ejemplo del error cuando el atributo esta protegido
//echo $empleado -> nombre;

//echo $empleado -> getNombre();

Class empresa
{
    Protected $nombre;
    Public $ruc;
    Public $direccion;
    Public $correo;

    Public function __construct($nombre, $ruc, $direccion, $correo)
    {
        $this-> nombre = $nombre;
        $this-> ruc = $ruc;
        $this-> direccion = $direccion;
        $this-> correo = $correo;
    }

    public function getNombre()
    {
        echo 'sacando la informacion requerida: ';
        return $this -> nombre;
    }
}

$empresa = new empresa ('Nestle', '542361', 'Ica', 'nestle@gmail.com');
echo $empresa -> getNombre();




?>