<?php
declare(strict_types=1);

$cfg = require '/etc/lemp-g02/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id < 1) {
    http_response_code(400);
    exit('Identificador no válido.');
}

try {
    $pdo = new PDO(
        "mysql:host={$cfg['host']};port={$cfg['port']};dbname={$cfg['dbname']};charset={$cfg['charset']}",
        $cfg['user'],
        $cfg['pass'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

    $st = $pdo->prepare(
        'SELECT l.id, l.titulo, l.autor, l.anio, l.isbn, l.resumen,
                c.nombre AS categoria
         FROM libros l
         JOIN categorias c ON c.id = l.categoria_id
         WHERE l.id = :id'
    );

    $st->execute([':id' => $id]);
    $libro = $st->fetch();

} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('No se pudo consultar la base de datos.');
}

if (!$libro) {
    http_response_code(404);
    exit('Registro no encontrado.');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detalle del libro</title>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: Arial, Helvetica, sans-serif;
        background: linear-gradient(135deg, #667eea, #764ba2);
        min-height: 100vh;
        padding: 40px 20px;
        color: #333;
    }

    .contenedor {
        max-width: 850px;
        margin: auto;
        background: white;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    header {
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        color: white;
        padding: 30px;
        text-align: center;
    }

    header h1 {
        font-size: 30px;
        margin-bottom: 8px;
    }

    header p {
        font-size: 15px;
        opacity: 0.9;
    }

    .contenido {
        padding: 30px;
    }

    .tabla-detalle {
        width: 100%;
        border-collapse: collapse;
        border-radius: 10px;
        overflow: hidden;
    }

    .tabla-detalle th,
    .tabla-detalle td {
        padding: 16px;
        text-align: left;
        border-bottom: 1px solid #e5e7eb;
        line-height: 1.5;
    }

    .tabla-detalle th {
        width: 25%;
        background: #eef2ff;
        color: #4338ca;
        font-weight: bold;
    }

    .tabla-detalle tr:nth-child(even) td {
        background: #f9fafb;
    }

    .tabla-detalle tr:hover td {
        background: #f0f4ff;
    }

    .categoria {
        display: inline-block;
        background: #ede9fe;
        color: #6d28d9;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: bold;
    }

    .resumen {
        white-space: pre-line;
    }

    .acciones {
        margin-top: 25px;
        text-align: center;
    }

    .boton {
        display: inline-block;
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        color: white;
        text-decoration: none;
        padding: 12px 22px;
        border-radius: 8px;
        font-weight: bold;
        transition: 0.3s;
    }

    .boton:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(79, 70, 229, 0.35);
    }

    footer {
        text-align: center;
        padding: 18px;
        color: #777;
        font-size: 13px;
        border-top: 1px solid #eee;
    }

    @media (max-width: 600px) {
        body {
            padding: 20px 10px;
        }

        .contenido {
            padding: 15px;
        }

        .tabla-detalle th,
        .tabla-detalle td {
            padding: 11px;
            font-size: 14px;
        }

        .tabla-detalle th {
            width: 30%;
        }

        header h1 {
            font-size: 24px;
        }
    }
</style>

</head>

<body>

<div class="contenedor">

<header>
    <h1>📚 Detalle del libro</h1>
    <p>Información completa del libro seleccionado</p>
</header>

<main class="contenido">

    <table class="tabla-detalle">
        <tr>
            <th>ID</th>
            <td><?= (int)$libro['id'] ?></td>
        </tr>

        <tr>
            <th>Título</th>
            <td><?= htmlspecialchars($libro['titulo'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>

        <tr>
            <th>Autor</th>
            <td><?= htmlspecialchars($libro['autor'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>

        <tr>
            <th>Año</th>
            <td><?= (int)$libro['anio'] ?></td>
        </tr>

        <tr>
            <th>ISBN</th>
            <td><?= htmlspecialchars((string)$libro['isbn'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>

        <tr>
            <th>Categoría</th>
            <td>
                <span class="categoria">
                    <?= htmlspecialchars($libro['categoria'], ENT_QUOTES, 'UTF-8') ?>
                </span>
            </td>
        </tr>

        <tr>
            <th>Resumen</th>
            <td class="resumen">
                <?= htmlspecialchars((string)$libro['resumen'], ENT_QUOTES, 'UTF-8') ?>
            </td>
        </tr>
    </table>

    <div class="acciones">
        <a href="index.php" class="boton">
            ← Volver al listado
        </a>
    </div>

</main>

<footer>
    Catálogo de libros | Sistema LEMP - Grupo 02
</footer>


</div>

</body>
</html>
