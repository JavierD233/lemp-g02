<?php
declare(strict_types=1);

$cfg = require '/etc/lemp-g02/db.php';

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

    $filas = $pdo->query(
        'SELECT l.id, l.titulo, l.autor, l.anio, c.nombre AS categoria
         FROM libros l JOIN categorias c ON c.id = l.categoria_id
         ORDER BY l.id'
    )->fetchAll();

} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('No se pudo consultar la base de datos.');
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Catálogo de Libros</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: linear-gradient(135deg, #667eea, #764ba2);
    min-height: 100vh;
    padding: 40px 20px;
    color: #333;
}

/* CONTENEDOR PRINCIPAL */

.container {
    max-width: 1150px;
    margin: auto;
}

/* ENCABEZADO */

.header {
    text-align: center;
    color: white;
    margin-bottom: 35px;
}

.header h1 {
    font-size: 38px;
    margin-bottom: 12px;
    letter-spacing: 1px;
}

.header p {
    font-size: 17px;
    opacity: 0.9;
}

/* TARJETA */

.card {
    background: white;
    border-radius: 18px;
    padding: 30px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
}

/* INFORMACIÓN */

.info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    flex-wrap: wrap;
    gap: 12px;
}

.info h2 {
    color: #5145a5;
    font-size: 23px;
}

.badge {
    background: #e9e7ff;
    color: #5145a5;
    padding: 9px 16px;
    border-radius: 20px;
    font-weight: bold;
}

/* TABLA */

.table-container {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 12px;
    overflow: hidden;
}

thead {
    background: linear-gradient(90deg, #5145a5, #764ba2);
    color: white;
}

th {
    padding: 17px 14px;
    text-align: left;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

td {
    padding: 16px 14px;
    border-bottom: 1px solid #eee;
    font-size: 14px;
}

tbody tr:nth-child(even) {
    background: #f5f4ff;
}

tbody tr:hover {
    background: #e8e6ff;
    transition: 0.2s;
}

/* IDENTIFICADOR */

.id {
    color: #764ba2;
    font-weight: bold;
}

/* CATEGORÍA */

.category {
    display: inline-block;
    background: #e0f2fe;
    color: #0369a1;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

/* BOTÓN */

.btn {
    display: inline-block;
    background: linear-gradient(90deg, #667eea, #764ba2);
    color: white;
    padding: 9px 17px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    font-size: 13px;
    transition: 0.3s;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(102,126,234,0.4);
}

/* SIN REGISTROS */

.empty {
    text-align: center;
    padding: 35px;
    color: #777;
}

/* PIE DE PÁGINA */

.footer {
    text-align: center;
    color: white;
    margin-top: 25px;
    font-size: 13px;
    opacity: 0.85;
}

/* RESPONSIVE */

@media (max-width: 650px) {

    body {
        padding: 20px 10px;
    }

    .header h1 {
        font-size: 28px;
    }

    .card {
        padding: 15px;
    }

    th, td {
        padding: 12px 10px;
        font-size: 12px;
    }
}

</style>
</head>

<body>

<div class="container">

    <header class="header">
        <h1>📚 Catálogo de Libros</h1>
        <p>Explora nuestra colección de libros y descubre nuevas historias.</p>
    </header>

    <main class="card">

        <div class="info">
            <h2>📖 Biblioteca Digital</h2>

            <span class="badge">
                <?= count($filas) ?> libros registrados
            </span>
        </div>

        <div class="table-container">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Año</th>
                        <th>Categoría</th>
                        <th>Detalle</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (count($filas) > 0): ?>

                    <?php foreach ($filas as $f): ?>

                    <tr>

                        <td class="id">
                            <?= (int)$f['id'] ?>
                        </td>

                        <td>
                            <strong>
                                <?= htmlspecialchars($f['titulo'], ENT_QUOTES, 'UTF-8') ?>
                            </strong>
                        </td>

                        <td>
                            <?= htmlspecialchars($f['autor'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= (int)$f['anio'] ?>
                        </td>

                        <td>
                            <span class="category">
                                <?= htmlspecialchars($f['categoria'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </td>

                        <td>
                            <a class="btn"
                               href="detalle.php?id=<?= (int)$f['id'] ?>">
                               Ver detalles →
                            </a>
                        </td>

                    </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="empty">
                            No hay libros registrados actualmente.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </main>

    <footer class="footer">
        <p>© 2026 Biblioteca Digital | Sistema de Catálogo LEMP</p>
    </footer>

</div>

</body>
</html>