<?php
    require_once '../datos/DB.php';
    require_once '../entidades/Cliente.php';
    require_once '../interfaces/ICliente.php';
    class LCliente implements ICliente{
        public function cargar(){
        $db = new DB();
        $cn = $db->conectar();
        $sql = "SELECT * FROM cliente";
        $ps = $cn->prepare($sql);
        $ps->execute();

        $filas = $ps->fetchAll();
        $clientes = array();

    foreach($filas as $fila){
        $cli = new Cliente();
        $cli->setIdCliente($fila[0]);
        $cli->setNombres($fila[1]);
        $cli->setApellidos($fila[2]);
        $cli->setDni($fila[3]);

        $clientes[] = $cli;
    }

    return $clientes;
}


        public function guardar(Cliente $cliente){
            $db=new DB();
            $cn=$db->conectar();
            $sql="insert into cliente (nombres, apellidos, dni) values (:nom, :ape, :dni)";
            $ps=$cn->prepare($sql);
            $ps->bindParam(':nom', $cliente->getNombres());
            $ps->bindParam(':ape', $cliente->getApellidos());
            $ps->bindParam(':dni', $cliente->getDni());
            $ps->execute();
        }
    }
?>