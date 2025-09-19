<?php
require '../../vendor/autoload.php'; // Autoload de Composer

use Dompdf\Dompdf;
use Dompdf\Options;

// Conexión a BD
$dsn = "mysql:host=localhost;port=3308;dbname=tecnonatch_vta;charset=utf8";
$username = "root";
$password = "";

try {
    $pdo = new PDO($dsn, $username, $password);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Capturar fechas (pueden venir de POST o GET)
$fecha_inicio = $_POST['fecha_inicio'] ?? $_GET['fecha_inicio'] ?? date('Y-m-01');
$fecha_fin    = $_POST['fecha_fin'] ?? $_GET['fecha_fin'] ?? date('Y-m-t');

// Consulta de ventas
$sql = "SELECT v.nro_factura, v.fecha_venta, c.nombre_cliente, e.nombre_empleado, 
               t.tipo_venta_nombre, SUM(d.valor_total) AS total_venta
        FROM ventas v
        JOIN clientes c ON v.id_cliente = c.id_cliente
        JOIN empleado e ON v.id_empleado = e.id_empleado
        JOIN tipo_venta t ON v.tipo_venta = t.tipo_venta
        JOIN detalle_fact d ON v.nro_factura = d.nro_factura
        WHERE v.fecha_venta BETWEEN :fecha_inicio AND :fecha_fin
        GROUP BY v.nro_factura
        ORDER BY v.fecha_venta DESC";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(':fecha_inicio', $fecha_inicio);
$stmt->bindParam(':fecha_fin', $fecha_fin);
$stmt->execute();
$ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// =====================
// 📌 Configuración PDF
// =====================
$options = new Options();
$options->set('isRemoteEnabled', true); // Permite cargar imágenes externas
$dompdf = new Dompdf($options);

// Ruta del logo (ajústala según tu estructura)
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
        .total { font-weight: bold; }
    </style>
</head>
<body>

<div class='header'>
    <img src='{$logo_base64}' alt='Logo'>
    <h2>Mechanix Taller Automotriz</h2>
    <p><b>Reporte de Ventas</b><br>
    Desde: {$fecha_inicio} &nbsp; Hasta: {$fecha_fin}</p>
</div>

<table>
    <thead>
        <tr>
            <th>Nro. Factura</th>
            <th>Fecha</th>
            <th>Cliente</th>
            <th>Empleado</th>
            <th>Tipo de Venta</th>
            <th>Total Venta</th>
        </tr>
    </thead>
    <tbody>";

$total_general = 0;
foreach ($ventas as $venta) {
    $html .= "
    <tr>
        <td>{$venta['nro_factura']}</td>
        <td>{$venta['fecha_venta']}</td>
        <td>{$venta['nombre_cliente']}</td>
        <td>{$venta['nombre_empleado']}</td>
        <td>{$venta['tipo_venta_nombre']}</td>
        <td>$" . number_format($venta['total_venta'], 2, ',', '.') . "</td>
    </tr>";
    $total_general += $venta['total_venta'];
}

$html .= "
    </tbody>
    <tfoot>
        <tr>
            <td colspan='5' class='total'>TOTAL GENERAL</td>
            <td class='total'>$" . number_format($total_general, 2, ',', '.') . "</td>
        </tr>
    </tfoot>
</table>

</body>
</html>";

// =====================
// 📌 Generar PDF
// =====================
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape'); // Horizontal
$dompdf->render();

// Descargar PDF o mostrar en navegador
$dompdf->stream("reporte_ventas.pdf", ["Attachment" => false]);