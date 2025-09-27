<?php
include 'Includes/header.php';

Class empleado
{
    public function __construct(
        public $nombre,
        public $apellido,
        public $direccion,
        public $correo,
        public $codigo,
    ){} 
}

$empleado = new empleado('nombre', 'apellido', 'direcion', 123,123);

echo '<pre>';
    var_dump($empleado);
echo '</pre>';

Class empresa
{
public function __construct(
    public $nombre,
    public $ruc,
    public $direccion,
    public $mail,
){}

}

$empresa = new empresa('nombre', 'ruc', 'direccion', 'mail');

echo '<br>';

echo'<pre>';
var_dump($empresa);
echo'</pre>';

?>