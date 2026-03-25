<?php
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=excel_format.xlsx");

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Set headers
$headers = ['UPI ID', 'Account Number','Merchant Name', 'Serial Number', 'Payment Notes'];
$sheet->fromArray($headers, NULL, 'A1');

// Auto-size columns
foreach (range('A', 'D') as $columnID) {
    $sheet->getColumnDimension($columnID)->setAutoSize(true);
}

$writer = new Xlsx($spreadsheet);
$writer->save("php://output");
exit;
