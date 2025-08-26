<?php
require '../../vendor/autoload.php'; // Autoload de Composer

use Dompdf\Dompdf;
use Dompdf\Options;

// Conexión a BD
$dsn = "mysql:host=localhost;port=3308;dbname=mechanix_db;charset=utf8";
$username = "root";
$password = "";

try {
    $pdo = new PDO($dsn, $username, $password);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Consulta de vehículos con su cliente
$sql = "SELECT v.id_vehiculo, v.placa, v.marca, v.modelo, v.anio, v.tipo_vehiculo,
               c.nombre_cliente
        FROM vehiculos v
        JOIN clientes c ON v.id_cliente = c.id_cliente
        ORDER BY v.id_vehiculo DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$vehiculos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// =====================
// 📌 Configuración PDF
// =====================
$options = new Options();
$options->set('isRemoteEnabled', true); 
$dompdf = new Dompdf($options);

// Logo en base64
$logo = __DIR__ . "/../../public/assets/images/logo.png";
$logo_base64 = "data:image/png;base64," . base64_encode(file_get_contents($logo));

// =====================
// 📌 Contenido HTML
// =====================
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
    <p><b>Reporte de Vehículos</b></p>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Placa</th>
            <th>Marca</th>
            <th>Modelo</th>
            <th>Año</th>
            <th>Tipo</th>
            <th>Cliente</th>
        </tr>
    </thead>
    <tbody>";

foreach ($vehiculos as $v) {
    $html .= "
    <tr>
        <td>{$v['id_vehiculo']}</td>
        <td>{$v['placa']}</td>
        <td>{$v['marca']}</td>
        <td>{$v['modelo']}</td>
        <td>{$v['anio']}</td>
        <td>{$v['tipo_vehiculo']}</td>
        <td>{$v['nombre_cliente']}</td>
    </tr>";
}

$html .= "
    </tbody>
</table>

</body>
</html>";

// =====================
// 📌 Generar PDF
// =====================
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape'); 
$dompdf->render();

// Descargar o mostrar PDF
$dompdf->stream("reporte_vehiculos.pdf", ["Attachment" => false]);
