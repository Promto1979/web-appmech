<?php
require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../models/Grafica.php'; // Reusamos el modelo

// Incluir autoloaders de las librerías
require_once __DIR__ . '/../../vendor/autoload.php';

use Dompdf\Dompdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class InformesController extends BaseController {

    // Muestra la página principal con los formularios para generar informes
    public function index() {
        $this->render('informes/index', ['titulo' => 'Generador de Informes']);
    }

    // --- MÉTODOS PARA EL INFORME DE VENTAS ---

    // Genera y muestra el reporte de ventas en HTML (dentro del dashboard)
    public function ventasHTML() {
        $fechaInicio = $_POST['fecha_inicio'] ?? date('Y-m-d');
        $fechaFin = $_POST['fecha_fin'] ?? date('Y-m-d');
        $ventas = Grafica::getReporteVentasPorFecha($fechaInicio . ' 00:00:00', $fechaFin . ' 23:59:59');

        $this->render('informes/resultados_ventas', [
            'titulo' => 'Reporte de Ventas',
            'ventas' => $ventas,
            'fechaInicio' => $fechaInicio,
            'fechaFin' => $fechaFin
        ]);
    }

    // Genera y muestra el reporte de ventas en PDF
    public function ventasPDF() {
        $fechaInicio = $_POST['fecha_inicio'] ?? date('Y-m-d');
        $fechaFin = $_POST['fecha_fin'] ?? date('Y-m-d');
        $ventas = Grafica::getReporteVentasPorFecha($fechaInicio . ' 00:00:00', $fechaFin . ' 23:59:59');

        ob_start();
        require __DIR__ . '/../views/informes/plantillas/reporte_ventas.php';
        $html = ob_get_clean();

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("reporte_ventas.pdf", ["Attachment" => false]);
    }

    // Genera y descarga el reporte de ventas en Excel
    public function ventasExcel() {
        $fechaInicio = $_POST['fecha_inicio'] ?? date('Y-m-d');
        $fechaFin = $_POST['fecha_fin'] ?? date('Y-m-d');
        $ventas = Grafica::getReporteVentasPorFecha($fechaInicio . ' 00:00:00', $fechaFin . ' 23:59:59');

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Reporte de Ventas');
        
        $sheet->setCellValue('A1', 'ID Venta')->setCellValue('B1', 'Fecha')->setCellValue('C1', 'Cliente')->setCellValue('D1', 'Empleado')->setCellValue('E1', 'Total');

        $row = 2;
        foreach ($ventas as $venta) {
            $sheet->setCellValue('A' . $row, $venta['id_venta']);
            $sheet->setCellValue('B' . $row, $venta['fecha_venta']);
            $sheet->setCellValue('C' . $row, $venta['cliente']);
            $sheet->setCellValue('D' . $row, $venta['empleado']);
            $sheet->setCellValue('E' . $row, $venta['total']);
            $row++;
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="reporte_ventas.xlsx"');
        header('Cache-Control: max-age=0');
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
    }
}