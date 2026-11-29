
<?php
$titulo = "Mi portafolio personal";
$curso = "Aplicaciones en la Nube";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $titulo; ?></title>

    <style>
        body {
            background-color: #f3e8ff;
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 40px;
        }

        .tarjeta {
            background: white;
            padding: 30px;
            border-radius: 15px;
            max-width: 600px;
            margin: auto;
        }

        h1 {
            color: #6d28d9;
        }

        p {
            color: #555;
        }

        img {
            width: 80%;
            border-radius: 15px;
        }
    </style>
</head>

<body>
    <div class="tarjeta">
        <h1><?php echo $titulo; ?></h1>
        <h2><?php echo $curso; ?></h2>

        <img src="/img/nube.png"
             alt="Computación en la nube">

        <p>Bienvenidos a mi aplicación web.</p>
        <p>Desarrollada con PHP, HTML y CSS.</p>
        <p>Segunda versión en App Engine.</p>
    </div>
</body>
</html>
