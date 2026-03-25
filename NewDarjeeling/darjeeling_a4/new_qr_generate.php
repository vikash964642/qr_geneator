<?php
require '../../vendor/autoload.php';
// include 'config.php';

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
    $from = isset($_POST['from']) ? intval($_POST['from']) : 0;
    $to = isset($_POST['to']) ? intval($_POST['to']) : 0;

    if ($from <= 0 || $to <= 0 || $to < $from) {
        echo json_encode(["status" => "error", "message" => "Invalid number"]);
        exit;
    }
    // ✅ Database se last serial number fetch karo
    // $stmt = $pdo->query("SELECT MAX(serial_number) AS last_serial FROM qr_codes");
    // $row = $stmt->fetch();
    $last_serial = 0;

    // Initialize PDF
    $mpdf = new Mpdf([
        'mode' => 'utf-8',
        'format' => [210, 297],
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
    // $next = $last_serial+1;
    // $to = $last_serial + $num_qrs;
    for ($i = $from; $i <= $to; $i++) {
        $serial_number = str_pad($i, 6, "0", STR_PAD_LEFT); // Unique serial number
        // $upi_id = "testupi@bank";
        // $merchant_name = "Test Merchant";
    
        // Generate UPI Payment Link
        // $upi_link = "upi://pay?mc=5411&pa=yespay.zyrs$serial_number@yesbankltd";
        // $upi_link = "upi://pay?pa=yespay.zyrsddcc$serial_number@yesbankltd";
        $upi_link = "upi://pay?pa=arp-zyr-$serial_number@ypbiz";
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

            // try {
                // ✅ Database me serial number store karo
                // $stmt = $pdo->prepare("INSERT INTO qr_codes (serial_number, upi_link) VALUES (:serial, :upi)");
                // $stmt->execute([
                //     'serial' => $serial_number,
                //     'upi' => $upi_link
                // ]);
            // } catch (Exception $e) {
            //     echo 'sasdasd' . $last_serial;
            //     echo 'adwdaw' .$next;
            //     echo $e;
            // }

            // HTML Template for PDF
            $html = "
                        <!DOCTYPE html>
                        <html lang='en'>

                        <head>
                            <meta charset='UTF-8'>
                            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                            <title>ZYRO QR Generator</title>
                            <style>
                                * {
                                    padding: 0;
                                    margin: 0;
                                }

                                body {
                                    font-family: 'poppins', sans-serif;
                                }

                                .image {
                                    position: absolute;
                                    top: 0;
                                    left: 0;
                                    z-index: -1;
                                }

                                .container {
                                    font-size: 24px;
                                    z-index: 1;
                                    text-align: center;
                                    padding-top: 4px;
                                    position:relative;

                                }
                                    .zyro_logo{
                                        padding-top:15px;
                                    }

                                .qr_main_section {
                                    text-align: center;
                                    width: 100%;
                                    position: relative;
                                    padding-top: 50px;
                                }

                                .qr_section {
                                    background: #ffffff;
                                    height: 58%;
                                    width: 80%;
                                    display: table;
                                    margin: 0 auto;
                                    text-align: center;
                                    border-radius: 5px;
                                    border:0.50px solid #B9B9B9;

                                }

                                p {
                                    font-size: 37px;
                                    color: #353535;
                                    font-weight: bold;
                                    line-height: 0px;
                                    margin: 0px;
                                    padding: 11px 0px 7px 0px;
                                }

                                .bhim_upi {
                                    padding: 15px 0px 13px 0px;
                                }

                                .apps_logo {
                                    padding: 20px 15px 20px 15px;
                                }
                                    .serial_number{
                                    position:absolute;
                                        font-size:10px;
                                        text-align:right;
                                        padding:4px;
                                        margin:0px;
                                        color:#ffffff;
                                        font-weight:normal;
                                        padding-right:20px;
                                    }
                            </style>
                        </head>

                        <body>
                            <div class='image'>
                                <img src='img/background_image.png'>
                            </div>

                            
                            <div class='container'>
                            <p class='serial_number'>$serial_number</p>
                                <img class='zyro_logo' src='img/darjeeling_logo.png' alt='zyro logo' width='80%'>
                                <div class='qr_main_section'>
                                    <div class='qr_section'>
                                        <p>PAY WITH ANY UPI APP</p>
                                        <img src='data:image/png;base64,$qrBase64' width='70%'>
                                        <img class='bhim_upi' src='img/bhim_upi_new.png' width='65%'>
                                        <img class='apps_logo' src='img/all_payment_app_logo.png' alt='apps logo' width='85%'>
                                    </div>
                                </div>
                                     <img class='powered' style='padding-top:45px;padding-right:6%;' src='img/darjeeling-footer-logo.png' alt='apps logo'width='46%'>

                            </div>
                           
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
    $pdfFilePath = "qr_codes/a4_qr_codes_{$from}_to_{$to}.pdf";
    $mpdf->Output($pdfFilePath, 'F');

    // Response
    echo json_encode(["status" => "success", "pdf" => $pdfFilePath],JSON_PRETTY_PRINT);
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}

                                        