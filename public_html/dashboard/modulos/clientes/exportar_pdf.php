<?php
<?php
require_once __DIR__ . '/../../../config/config.php';
require '../../vendor/autoload.php'; 

use Dompdf\Dompdf;
use Dompdf\Options;

// Conexión BD
$dsn = "mysql:host=localhost;port=3308;dbname=tecnonatch_vta;charset=utf8";
$username = "root";
$password = "";

try {
    $pdo = new PDO($dsn, $username, $password);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Consulta clientes
$sql = "SELECT id_cliente, nombre_cliente, correo, telefono, direccion FROM clientes ORDER BY id_cliente DESC";
$stmt = $pdo->query($sql);
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Configuración PDF
$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

// Logo
$logo = __DIR__ . "/../../public/assets/images/logo.png";
$logo_base64 = "data:image/png;base64," . base64_encode(file_get_contents($logo));

// HTML
$html = "
<html>
<head>
<style>
body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
.header { text-align: center; margin-bottom: 20px; }
.header img { width: 120px; }
h2 { margin: 5px 0; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th, td { border: 1px solid #000; padding: 6px; text-align: center; }
th { background-color: #f2f2f2; }
</style>
</head>
<body>
<div class='header'>
    <img src='{$logo_base64}' alt='Logo'>
    <h2>Mechanix Taller Automotriz</h2>
    <p><b>Reporte de Clientes</b></p>
</div>
<table>
<thead>
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Correo</th>
    <th>Teléfono</th>
    <th>Dirección</th>
</tr>
</thead>
<tbody>";

foreach ($clientes as $c) {
    $html .= "
    <tr>
        <td>{$c['id_cliente']}</td>
        <td>{$c['nombre_cliente']}</td>
        <td>{$c['correo']}</td>
        <td>{$c['telefono']}</td>
        <td>{$c['direccion']}</td>
    </tr>";
}

$html .= "</tbody></table></body></html>";

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("reporte_clientes.pdf", ["Attachment" => false]);
