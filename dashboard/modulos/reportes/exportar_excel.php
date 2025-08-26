<?php
require '../../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Conexión a BD
$pdo = new PDO("mysql:host=localhost;port=3308;dbname=tecnonatch_vta", "root", "");

// Fechas desde GET
$fecha_inicio = $_GET['fecha_inicio'] ?? '';
$fecha_fin = $_GET['fecha_fin'] ?? '';

// Consulta SQL
$sql = "SELECT 
            v.nro_factura, 
            v.fecha_venta, 
            c.nombre_cliente, 
            e.nombre_empleado, 
            t.tipo_venta_nombre,
            SUM(d.valor_total) AS total_venta
        FROM ventas v
        JOIN clientes c ON v.id_cliente = c.id_cliente
        JOIN empleado e ON v.id_empleado = e.id_empleado
        JOIN tipo_venta t ON v.tipo_venta = t.tipo_venta
        JOIN detalle_fact d ON v.nro_factura = d.nro_factura
        WHERE (:fecha_inicio = '' OR v.fecha_venta >= :fecha_inicio)
          AND (:fecha_fin = '' OR v.fecha_venta <= :fecha_fin)
        GROUP BY v.nro_factura
        ORDER BY v.fecha_venta DESC";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(':fecha_inicio', $fecha_inicio);
$stmt->bindParam(':fecha_fin', $fecha_fin);
$stmt->execute();
$ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Crear el archivo Excel
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Encabezados
$sheet->fromArray([
    'Nro. Factura', 'Fecha', 'Cliente', 'Empleado', 'Tipo de Venta', 'Total Venta'
], null, 'A1');

// Datos
$fila = 2;
$total_general = 0;

foreach ($ventas as $venta) {
    $sheet->setCellValue("A{$fila}", $venta['nro_factura']);
    $sheet->setCellValue("B{$fila}", $venta['fecha_venta']);
    $sheet->setCellValue("C{$fila}", $venta['nombre_cliente']);
    $sheet->setCellValue("D{$fila}", $venta['nombre_empleado']);
    $sheet->setCellValue("E{$fila}", $venta['tipo_venta_nombre']);
    $sheet->setCellValue("F{$fila}", $venta['total_venta']);
    $total_general += $venta['total_venta'];
    $fila++;
}

// Total general
$sheet->setCellValue("E{$fila}", 'TOTAL GENERAL');
$sheet->setCellValue("F{$fila}", $total_general);

// Descargar el archivo
$filename = "reporte_ventas_" . date('Ymd_His') . ".xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
