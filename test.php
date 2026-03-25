<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Mpdf\Mpdf;

// Debugging Mode Enable
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Folder to Save QR Codes
$qr_folder = __DIR__ . "/qr_codes/";
if (!is_dir($qr_folder)) {
    mkdir($qr_folder, 0777, true);
}

// File Upload Handling
if ($_FILES['excel_file']['error'] === UPLOAD_ERR_OK) {
    $filePath = $_FILES['excel_file']['tmp_name'];

    // Load Excel File
    $spreadsheet = IOFactory::load($filePath);
    $sheet = $spreadsheet->getActiveSheet();
    $data = $sheet->toArray();

    // Initialize PDF
    $mpdf = new Mpdf([
        'mode' => 'utf-8',
        'format' => [102, 153],
        'margin_left' => 0,
        'margin_right' => 0,
        'margin_top' => 0,
        'margin_bottom' => 0,
        'margin_header' => 0,
        'margin_footer' => 0,
        'fontDir' => [__DIR__ . '/fonts/'], // ✅ Fixed Font Path
        'fontdata' => [
            'poppins' => [ // ✅ Fixed Font Name
                'R' => 'Poppins-Regular.ttf',
                'I' => 'Poppins-Italic.ttf',
            ]
        ],
        'default_font' => 'poppins'
    ]);



    // Loop through Excel Rows
    foreach ($data as $index => $row) {
        if ($index == 0) continue; // Skip header row

        $upi_id = trim($row[0]);
        $account_number = trim($row[1]);
        $merchant_name = trim($row[2]);
        $serial_number = trim($row[3]);
        $payment_note = !empty($row[4]) ? trim($row[4]) : ''; // Optional

        error_log("Processing: UPI: $upi_id, Account: $account_number, Merchant: $merchant_name, serialNumber: $serial_number, Note: $payment_note");

        // Generate UPI Payment Link
        // $upi_link = "upi://pay?pa=$upi_id&pn=$merchant_name&am=$amount&cu=INR&tn=$note";

        $upi_link = "upi://pay?pa=" . urlencode($upi_id) .
            "&pn=" . urlencode($merchant_name) .
            "&cu=INR" .
            (!empty($payment_note) ? "&tn=" . urlencode($payment_note) : "");

        // Check if UPI link is valid
        if (empty($upi_id) || empty($serial_number)) {
            error_log("Skipping row due to empty UPI ID or serial numaber .");
            continue;
        }

        // Generate QR Code
        try {
            $qrCode = new QrCode($upi_link);
            $writer = new PngWriter();
            $result = $writer->write($qrCode);

            // Save QR Code Image
            $qrImagePath = $qr_folder . "qr_$index.png";
            file_put_contents($qrImagePath, $result->getString());

            if (!file_exists($qrImagePath)) {
                error_log("Failed to save QR code image: $qrImagePath");
                continue;
            }

            // Convert Image to Base64
            $qrBase64 = base64_encode(file_get_contents($qrImagePath));

            // HTML Template for PDF
            $html = "
            <!DOCTYPE html>
            <html lang='en'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>ZYRO QR Generator</title>
                <style>
                *{
                    padding:0;
                    margin:0;
                }
                table {
                    padding-top: 22px;
                }
                body {
                    font-family: 'poppins', sans-serif;
                }
                </style>
            </head>
            <body>
                <table style='border-collapse:collapse;padding:0; margin:0; width:100%;  table-layout:fixed; padding-top:22px;'>
                <tr>
                    <td style='text-align:right; font-size:5px; padding:5px; color:#C9C3C3; font-weight:bold;'>$serial_number</td>
                </tr>
                    <tr>
                        <td style='text-align:center;'><img src='img/zyro_logo.png' width='40%' alt='zyro-logo'></td>
                    </tr>
                    <tr>
                        <td style='text-align:center; font-size:20px;  padding-top:10px;'>All in one QR </td>
                    </tr>
                    <tr>
                        <td style='text-align:center; font-size:20.71px;  font-weight:bold; padding-top:10px;'>Scan & Pay</td>
                    </tr>
                    <tr>
                        <td style='text-align:center; padding-top:20px;'>
                            <img src='data:image/png;base64,$qrBase64' width='70%' alt='zyro-qr'>
                        </td>
                    </tr>
                    <tr>
                        <td style='text-align:center; padding-top:17px;'><img src='img/bhim_upi.png' width='85%' alt='zyro-bhim'></td>
                    </tr>
                    <tr>
                        <td style='text-align:center; padding-top:17px;'><img src='img/footer.jpg' style='width:100%;' alt='zyro-footer'></td>
                    </tr>
                </table>
            </body>
            </html>
            ";

            // Add QR Code HTML to PDF
            $mpdf->WriteHTML($html);
        } catch (Exception $e) {
            error_log("Error generating QR code: " . $e->getMessage());
        }
    }

    // Save PDF
    $pdfFilePath = "generated_qr_codes.pdf";
    $mpdf->Output($pdfFilePath, 'F');

    // Response
    echo json_encode(["status" => "success", "pdf" => $pdfFilePath], JSON_PRETTY_PRINT);
} else {
    echo json_encode(["status" => "error", "message" => "File upload failed"], JSON_PRETTY_PRINT);
}
