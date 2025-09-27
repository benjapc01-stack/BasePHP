<?php
include 'includes/header.php';

Class Empleado
{
    Protected $nombre;
    Protected $apellido;
    Protected $direccion;
    Protected $codigo;
    Protected $correo;

    Public function __construct ($nombre, $apellido, $direccion, $codigo, $correo)
    {
        $this-> nombre = $nombre;
        $this-> apellido = $apellido;
        $this-> direccion = $direccion;
        $this-> codigo = $codigo;
        $this-> correo = $correo;
    }

    //Los Get son para obtener
    public function getNombre ()
    {
        return $this -> nombre;
    }

    //Los set son para cambiar
    public function setNombre ($nombre){
        $this -> nombre = $nombre;
    }
}

$empleado = new Empleado('Fernando','Carbajal', 'san miguel', 123, 'fercarbajalcarbajal@gmail.com');
echo $empleado->setNombre('Actualizado');
echo $empleado->getNombre();

echo "<pre>";
    var_dump($empleado);
echo "</pre>";

Class Empresa
{
    Protected $nombre;
    Protected $ruc;
    Protected $direccion;

    Public function __construct ($nombre, $ruc, $direccion)
    {
        $this-> nombre = $nombre;
        $this-> ruc = $ruc;
        $this-> direccion = $direccion;
    }
    public function setNombre ($nombre){
        $this -> nombre = $nombre;
    }
}

$empresa = new Empresa ('ABC', 2014265, 'AV. ASADFRAS');
echo $empresa -> setNombre ('Actualizado');

echo "<pre>";
    var_dump($empresa);
echo "</pre>";
?>