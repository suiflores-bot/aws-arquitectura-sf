<?php
declare(strict_types=1);
header('Cache-Control: no-store');
function h(string $v): string { return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
$config = json_decode((string) @file_get_contents('/etc/cloud-sf/config.json'), true) ?: [];
$static = rtrim($config['static_url'] ?? 'https://s3-sf-static-081226.s3.us-east-1.amazonaws.com/static', '/');
$messages = []; $connected = false; $notice = ''; $error = '';
try {
    $pdo = new PDO('mysql:host='.$config['db_host'].';port=3306;dbname=appdb;charset=utf8mb4', $config['db_user'], $config['db_password'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES=>false, PDO::ATTR_TIMEOUT=>5, PDO::MYSQL_ATTR_SSL_CA=>'/etc/cloud-sf/rds-ca.pem', PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT=>true]);
    $pdo->exec('CREATE TABLE IF NOT EXISTS messages (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, author VARCHAR(80) NOT NULL, message VARCHAR(500) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    $connected = true;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $author = trim((string) ($_POST['author'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));
        if ($author === '' || $message === '' || strlen($author)>80 || strlen($message)>500) {
            $error = 'Completa ambos campos dentro del límite indicado.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO messages(author,message) VALUES (?,?)');
            $stmt->execute([$author,$message]);
            header('Location: /?saved=1', true, 303); exit;
        }
    }
    $messages = $pdo->query('SELECT author,message,created_at FROM messages ORDER BY id DESC LIMIT 20')->fetchAll(PDO::FETCH_ASSOC);
    if (isset($_GET['saved'])) $notice = 'Mensaje guardado correctamente en RDS.';
} catch (Throwable $e) {
    $connected = false;
    error_log('Cloud SF: error de base de datos: '.$e->getMessage());
    $error = 'La base de datos no está disponible. Revisa la conectividad de RDS.';
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Cloud SF | Soluciones Cloud</title><link rel="stylesheet" href="<?= h($static) ?>/style.css"></head>
<body><main><header><img src="<?= h($static) ?>/logo.svg" alt="Cloud SF"><div><h1>Cloud SF</h1><p>Arquitectura de tres capas en AWS</p></div></header>
<section class="status"><strong>Estado de RDS:</strong> <?= $connected ? 'Conectado' : 'Sin conexión' ?><br><strong>Instancia EC2:</strong> <?= h($config['instance_id'] ?? 'No disponible') ?><br><strong>Zona de disponibilidad:</strong> <?= h($config['az'] ?? 'No disponible') ?></section>
<h2>Registro de mensajes</h2><p>Demostración académica. Utiliza datos ficticios; los mensajes son visibles públicamente.</p>
<?php if ($notice): ?><p role="status"><?= h($notice) ?></p><?php endif; ?>
<?php if ($error): ?><p role="alert"><?= h($error) ?></p><?php endif; ?>
<form method="post"><label for="author">Nombre de prueba</label><input id="author" name="author" maxlength="80" required placeholder="Ej. Estudiante"><label for="message">Mensaje</label><textarea id="message" name="message" maxlength="500" rows="3" required placeholder="Escribe un mensaje de prueba"></textarea><button type="submit" <?= $connected ? '' : 'disabled' ?>>Guardar mensaje</button></form>
<h2>Mensajes almacenados</h2><?php if (!$messages): ?><p>No hay mensajes para mostrar.</p><?php endif; ?>
<?php foreach ($messages as $m): ?><article><strong><?= h($m['author']) ?></strong><p><?= h($m['message']) ?></p><small><?= h($m['created_at']) ?></small></article><?php endforeach; ?>
<footer>EC2 · ALB · Auto Scaling · RDS MySQL · S3 | EFT CCY0010 – SF</footer></main></body></html>
