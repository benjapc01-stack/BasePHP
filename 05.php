<?php
include 'includes/header.php';
Class empleado
{ 
    public $nombre;
    public $apellido;
    public $direccion;
    public $email;
    public $codigo;

    public function __construct(String $nombre, String $apellido, String $direccion, String $email, Int $codigo)
    {
        $this-> nombre = $nombre;
        $this-> apellido = $apellido;
        $this-> direccion = $direccion;
        $this-> email = $email;
        $this-> codigo = $codigo;
    }

}

$empleado = new empleado('Juan', 'Carbajal', 'Direccion', 'Fernandocarbaja@gmail.com', 124);


echo "<pre>";
    var_dump($empleado);
echo "</pre>";

Class empresa 
{
    Public $nombre;
    Public $direccion;
    Public $ruc;
    Public $correo;

    public function __construct(String $nombre, String $direccion, Int $ruc, String $correo)
    {
        $this-> nombre = $nombre; 
        $this-> direccion = $direccion; 
        $this-> ruc = $ruc; 
        $this-> correo = $correo; 
    }
}

$empresa = new empresa('Tottus', 'Callao', 20456214, 'tottus@gmail.com');

echo '<pre>';
var_dump($empresa);
echo '</pre>';






?>