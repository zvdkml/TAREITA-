<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inserción de Categoría</title>

    <style>
        body {
            background: #eef2f3;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .card {
            background: #ffffff;
            padding: 30px;
            width: 380px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
        }

        h1 {
            margin-top: 0;
            font-size: 24px;
            color: #333;
        }

        input[type="text"] {
            width: 90%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #bbb;
            border-radius: 8px;
            transition: 0.2s;
        }

        input[type="text"]:focus {
            border-color: #4a90e2;
            outline: none;
            box-shadow: 0 0 5px rgba(74, 144, 226, 0.3);
        }

        input[type="submit"] {
            width: 95%;
            padding: 12px;
            background: #4a90e2;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 10px;
            font-size: 15px;
            transition: 0.2s;
        }

        input[type="submit"]:hover {
            background: #357ab8;
        }
    </style>

</head>
<body>
    <div class="card">
        <h1>Inserción de Categoría</h1>
        <hr>
        <form action="" method="post">
            <input type="text" name="txtNom" placeholder="Ingrese Nombre" required>
            <input type="text" name="txtIdFam" placeholder="Ingrese Id de Familia" required>
            <br>
            <input type="submit" value="Guardar">
        </form>
    </div>
</body>
</html>

<?php
    require_once '../entidades/Categoria.php';
    require_once '../interfaces/ICategoria.php';
    require_once '../logica/LCategoria.php';
    if($_POST){
        $cat=new Categoria();
        $cat->setNombre($_POST['txtNom']);
        $cat->setIdFamilia($_POST['txtIdFam']);
        $log=new LCategoria();
        $log->guardar($cat);
        header('Location: cargarcategorias.php');
    }
?>
