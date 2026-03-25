<?php
require '../vendor/autoload.php';
include 'config.php';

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

// Get Number from Request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num_qrs = intval($_POST['number']);

    if ($num_qrs <= 0) {
        echo json_encode(["status" => "error", "message" => "Invalid number"]);
        exit;
    }
    // ✅ Database se last serial number fetch karo
    $stmt = $pdo->query("SELECT MAX(serial_number) AS last_serial FROM qr_codes");
    $row = $stmt->fetch();
    $last_serial = $row['last_serial'] ? intval($row['last_serial']) : 0;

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
    $next = $last_serial+1;
    $to = $last_serial + $num_qrs;
    for ($i = $next; $i <= $to; $i++) {
        $serial_number = str_pad($i, 10, "0", STR_PAD_LEFT); // Unique serial number
        $upi_id = "testupi@bank";
        $merchant_name = "Test Merchant";
    
        // Generate UPI Payment Link
        $upi_link = "upi://pay?mc=5411&pa=yespay.zyrs$serial_number@yesbankltd";
        // Generate QR Code
        try {
            $qrCode = new QrCode($upi_link);
            $writer = new PngWriter();
            $result = $writer->write($qrCode);

            // Save QR Code Image
            $qrImagePath = $qr_folder . "qr.png";
            file_put_contents($qrImagePath, $result->getString());

            // Convert Image to Base64
            $qrBase64 = base64_encode(file_get_contents($qrImagePath));

            try {
                // ✅ Database me serial number store karo
                $stmt = $pdo->prepare("INSERT INTO qr_codes (serial_number, upi_link) VALUES (:serial, :upi)");
                $stmt->execute([
                    'serial' => $serial_number,
                    'upi' => $upi_link
                ]);
            } catch (Exception $e) {
                echo 'sasdasd' . $last_serial;
                echo 'adwdaw' .$next;
                echo $e;
            }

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

            // Add to PDF
            $mpdf->WriteHTML($html);
            $mpdf->AddPage(); // Add new page for next QR
        } catch (Exception $e) {
            error_log("Error generating QR code: " . $e->getMessage());
        }
    }

    // Save PDF
    $pdfFilePath = "qr_codes/qr_codes_{$next}_to_{$to}.pdf";
    $mpdf->Output($pdfFilePath, 'F');

    // Response
    echo json_encode(["status" => "success", "pdf" => $pdfFilePath, "last_number" => $to],JSON_PRETTY_PRINT);
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}
