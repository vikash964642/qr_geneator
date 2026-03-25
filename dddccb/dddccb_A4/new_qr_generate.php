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
if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'GET') {
     $from = isset($_POST['from']) ? intval($_POST['from']) : 4;
    $to = isset($_POST['to']) ? intval($_POST['to']) : 5;

    if ($from <= 0 || $to <= 0 || $to < $from) {
        echo json_encode(["status" => "error", "message" => "Invalid number"]);
        exit;
    }
    $last_serial =  0;

    // Initialize PDF
    $mpdf = new Mpdf([
        'mode' => 'utf-8',
        'format' => [216, 303],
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
      
    
        // $upi_link = "upi://pay?mc=5411&pa=yespay.zyrs$serial_number@yesbankltd";
        $upi_link = "upi://pay?pa=yespay.zyrsddcb$serial_number@yesbankltd";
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
                                    padding-top:20px;
                                }

                                .image {
                                    position: absolute;
                                    top: 0;
                                    right:0;
                                    z-index: -1;
                                    width:216mm;
                                    height:302mm;
                                }
                               
                                .container {
                                    font-size: 24px;
                                    z-index: 1;
                                    text-align: center;
                                    position: absolute;
                                    border-radius:5%;
                                    top:10mm;
                                    left:10mm;
                                    width: 196mm;
                                    bottom:4mm;
                                    height:283mm;
                                    background:white;
                                    overflow:hidden;
                                }
                                .zyro_logo{
                                        width:114.5mm;
                                        padding-top:6mm;
                                        margin:auto;
                                }

                                .qr_main_section {
                                    text-align: center;
                                    width: 100%;
                                    position: relative;
                                    padding-top: 7mm;
                                }

                                .qr_section {
                                    background: white;
                                    height: 174mm;
                                    width: 155.5mm;
                                    display: table;
                                    margin: 0 auto;
                                    text-align: center;
                                    border-radius: 10px;
                                    border:0.50px solid #B9B9B9;
                                }

                                p {
                                    font-size: 15.37px;
                                    color: #353535;
                                    font-weight: bold;
                                    line-height: 0px;
                                    margin: 0px;
                                    padding:4% 0 0 0;
                                }

                                .bhim_upi {
                                    padding: 8mm 0px 14px 0px;
                                }

                                .apps_logo {
                                    padding: 8mm 0 8mm 0;
                                }
                                .serial_number{
                                    position:fixed;
                                    background-color: yellow;
                                    text-rotate:-90;
                                }
                                    .serial{
                                    position:absolute;
                                    bottom:20%;
                                    right:10%;
                                    z-index:9;
                                    }
                                    .line{
                                        position:absolute;
                                        z-index:10;
                                        background:grey;
                                    }
                                    .h-line{
                                        width:3mm;
                                        height:2px;
                                    }
                                    .v-line{
                                    height:3mm;
                                        width:2px;
                                    }
                                    .h-line1{
                                        top:3mm;
                                        left:0;
                                    }
                                    .h-line2{
                                        top:3mm;
                                        right:0;
                                    }
                                    .h-line3{
                                        bottom:3mm;
                                        left:0;
                                    }
                                    .h-line4{
                                        bottom:3mm;
                                        right:0;
                                    }
                                    .v-line1{
                                        top:0;
                                        left:3mm;
                                    }
                                    .v-line2{
                                        top:0;
                                        right:3mm;
                                    }
                                    .v-line3{
                                        bottom:0;
                                        left:3mm;
                                    }
                                    .v-line4{
                                        bottom:0;
                                        right:3mm;
                                    }
                            </style>
                        </head>

                        <body>
                                <img class='image' src='img/brownBackground.svg'>
                            
                             <div  class='serial'>
                             <div class='stroke'>
                             </div>
                              <table>
                                    <tr>
                                        <td style='text-rotate:-90; font-size:16px;'>
                                          ZY-$serial_number
                                        </td>
                                    </tr>
                               </table>
                            </div>
                            <div class='line h-line h-line1'></div>
                            <div class='line h-line h-line2'></div>
                            <div class='line h-line h-line3'></div>
                            <div class='line h-line h-line4'></div>
                            <div class='line v-line v-line1'></div>
                            <div class='line v-line v-line2'></div>
                            <div class='line v-line v-line3'></div>
                            <div class='line v-line v-line4'></div>
                            <div class='container'>
                            <div style='text-align:center;'>
                            <img class='zyro_logo' src='img/logo.png' alt='logo'>
                            </div>
                                <div class='qr_main_section'>
                                
                                    <div class='qr_section'>
                                        <p style='font-size:36px;'>PAY WITH ANY UPI APP</p>
                                        <img style='padding-top:2%;' src='data:image/png;base64,$qrBase64' width='70%'>
                                        <img class='bhim_upi' src='img/bhim.svg' width='65%'>
                                        <img class='apps_logo' src='img/all_payment_app_logo.svg' alt='apps logo' width='90%'>
                                    </div>
                                    </div>
                                    <img class='powered' style='padding-top:5%;padding-right:3mm;' src='img/powered_by.svg' alt='apps logo'width='40%'>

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
