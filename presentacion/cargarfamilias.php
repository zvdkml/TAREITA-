<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Módulo de Familias</title>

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
    <h1>Módulo de Familias</h1>
    <hr>

    <a class="btn" href="guardarfamilia.php">Crear Nuevo</a>

    <?php
        require_once '../entidades/Familia.php';
        require_once '../interfaces/IFamilia.php';
        require_once '../logica/LFamilia.php';
        $log = new LFamilia();
        $familias = $log->cargar();
    ?>

    <table>
        <thead>
            <tr>
                <th>Id</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Modificar</th>
                <th>Borrar</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($familias as $fam){ ?> 
            <tr>
                <td><?=$fam->getIdFamilia()?></td>
                <td><?=$fam->getNombre()?></td>
                <td><?=$fam->getDescripcion()?></td>

                <td>
                    <a class="action" href="modificarfamilia.php?id=<?=$fam->getIdFamilia()?>">Modificar</a>
                </td>

                <td>
                    <a class="action delete" href="borrarfamilia.php?idfam=<?=$fam->getIdFamilia()?>">Borrar</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>

    </table>

</body>
</html>
