<?php
// Incluir el autoload de Composer
require '../../vendor/autoload.php'; // Ajusta el path si es necesario

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

// Conectar a la base de datos
$dsn = "mysql:host=localhost;port=3308;dbname=tecnonatch_vta";
$username = "root";
$password = "";

try {
    $pdo = new PDO($dsn, $username, $password);
    // No imprimir nada aquí
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage()); // Terminar si falla
}

// Consulta SQL para obtener los productos
$sql = "SELECT cod_elemento, nombre_elem, stock_elem, valor_unid FROM maestro_ele";
$stmt = $pdo->query($sql);

// Crear un nuevo objeto Spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Establecer el título de las columnas
$sheet->setCellValue('A1', 'Código');
$sheet->setCellValue('B1', 'Nombre');
$sheet->setCellValue('C1', 'Stock');
$sheet->setCellValue('D1', 'Precio Unitario');

// Estilizar la fila de los encabezados
$sheet->getStyle('A1:D1')->getFont()->setBold(true);
$sheet->getStyle('A1:D1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// Rellenar los datos
$row = 2; // Comienza en la fila 2
while ($product = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $sheet->setCellValue('A' . $row, $product['cod_elemento']);
    $sheet->setCellValue('B' . $row, $product['nombre_elem']); // << Corrección aquí
    $sheet->setCellValue('C' . $row, $product['stock_elem']);
    $sheet->setCellValue('D' . $row, $product['valor_unid']);
    $row++;
}

// Crear el archivo Excel
$writer = new Xlsx($spreadsheet);

// Nombre del archivo
$filename = 'productos_' . date('Y-m-d_H-i-s') . '.xlsx';

// Enviar cabeceras para descarga
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $filename . '"');
header('Cache-Control: max-age=0');

// Salida del archivo
$writer->save('php://output');
exit; // Finalizar el script correctamente
?>
