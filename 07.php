<?php
include 'includes/header.php';
Class empleado
{
    Public $nombre;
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

    Public function nombreEmpleado()
    {
        echo "Este empleado tiene como nombre y apellido: ";
        echo $this -> nombre . " " . $this -> apellido;
    }
} 

$empleado=new empleado('Luis', 'Palacios', 'San isidro', 'LuisP@gmail.com', '021565');
echo "<br>";
$empleado -> nombreEmpleado();


echo "<pre>";
    var_dump($empleado);
echo "</pre>";


    Class empresa
    {
        Public $nombre;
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

        Public function DireccionEmpresa()
        {
            echo "La direccion de la empresa es: ";
            echo $this-> direccion;
        }
    }
$empresa = new empresa('Ferrari', '215684', 'Milan', 'FerrariNegocios@gmail.com');
$empresa -> DireccionEmpresa();

echo '<pre>';
var_dump($empresa);
echo '</pre>';
?>