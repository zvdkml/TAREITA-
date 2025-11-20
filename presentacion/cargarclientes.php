<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Módulo de Clientes</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f4f6f9;
        }

        h1 {
            color: #333;
            text-align: center;
        }

        a.btn {
            display: inline-block;
            padding: 10px 15px;
            background: #4e73df;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 20px;
            transition: 0.3s;
        }

        a.btn:hover {
            background: #2e59d9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #4e73df;
            color: white;
        }

        tr:hover {
            background: #f1f3f8;
        }

        a.action {
            color: #1cc88a;
            text-decoration: none;
            font-weight: bold;
        }

        a.action:hover {
            text-decoration: underline;
        }

        a.delete {
            color: #e74a3b;
        }
    </style>
</head>

<body>
    <h1>Módulo de Clientes</h1>
    <hr>

    <a class="btn" href="guardarclientes.php">Crear Nuevo</a>

    <?php
        require_once '../entidades/Cliente.php';
        require_once '../interfaces/ICliente.php';
        require_once '../logica/LCliente.php';
        $log = new LCliente();
        $clientes = $log->cargar();
    ?>

    <table>
        <thead>
            <tr>
                <th>Id</th>
                <th>Nombres</th>
                <th>Apellidos</th>
                <th>DNI</th>
                <th>Modificar</th>
                <th>Borrar</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($clientes as $cli){ ?> 
            <tr>
                <td><?=$cli->getIdCliente()?></td>
                <td><?=$cli->getNombres()?></td>
                <td><?=$cli->getApellidos()?></td>
                <td><?=$cli->getDni()?></td>

                <td>
                    <a class="action" href="modificarcliente.php?id=<?=$cli->getIdCliente()?>">Modificar</a>
                </td>

                <td>
                    <a class="action delete" href="borrarcliente.php?idcli=<?=$cli->getIdCliente()?>">Borrar</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>

    </table>

</body>
</html>
