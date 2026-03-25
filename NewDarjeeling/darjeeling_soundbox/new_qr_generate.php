<?php
require '../../vendor/autoload.php';
// include 'config.php';

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Mpdf\Mpdf;

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Create QR folder
$qr_folder = __DIR__ . "/qr_codes/";
if (!is_dir($qr_folder)) {
    mkdir($qr_folder, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $from = isset($_POST['from']) ? intval($_POST['from']) : 0;
    $to = isset($_POST['to']) ? intval($_POST['to']) : 0;

    if ($from <= 0 || $to <= 0 || $to < $from) {
        echo json_encode(["status" => "error", "message" => "Invalid range"]);
        exit;
    }

    $mpdf = new Mpdf([
        'mode' => 'utf-8',
        'format' => [95, 130],
        'margin_left' => 0,
        'margin_right' => 0,
        'margin_top' => 0,
        'margin_bottom' => 0,
        'margin_header' => 0,
        'margin_footer' => 0,
        'fontDir' => [__DIR__ . '/fonts/'],
        'fontdata' => [
            'poppins' => [
                'R' => 'Poppins-Regular.ttf',
                'I' => 'Poppins-Italic.ttf',
            ]
        ],
        'default_font' => 'poppins'
    ]);

    for ($i = $from; $i <= $to; $i++) {
        $serial_number = str_pad($i, 6, "0", STR_PAD_LEFT);
        // $upi_link = "upi://pay?pa=yespay.zyrsddcc$serial_number@yesbankltd";
        $upi_link = "upi://pay?pa=arp-zyr-$serial_number@ypbiz";

        try {
            $qrCode = new QrCode($upi_link);
            $writer = new PngWriter();
            $result = $writer->write($qrCode);

            $qrImagePath = $qr_folder . "qr.png";
            file_put_contents($qrImagePath, $result->getString());
            $qrBase64 = base64_encode(file_get_contents($qrImagePath));

            $html = "
               <html>
                <head>
                    <style>
                      * { padding: 0; margin: 0; }  body { font-family: 'poppins', sans-serif; margin:0; }.image { position: absolute; top: 0; left: 0; z-index: -1; }
                        .container { font-size: 24px; z-index: 1; text-align: center; padding-top: 4px; position:relative; } .zyro_logo{padding-top:12px;}
                        .serial_number { position:absolute; font-size:9px; text-align:right; padding-right:70px; margin:0;padding-top:0px; color:#ffffff; font-weight:normal; }
                       .qr_main_section { text-align: center; width: 100%; position: relative; } .qr_section { background: #ffffff; width: 75%; display: table; margin: 0 auto; text-align: center; border-radius: 3.46px; border:0.50px solid #B9B9B9; }
                        p { font-size:15.37px; color:#353535; font-weight:bold;line-height: 0px; margin:0; padding: 11px 0px 7px 0px; }
                        .bhim_upi {padding: 8px 0px 14px 0px; }
                        .apps_logo { padding: 10px 8px 10px 10px; }
                    </style>
                </head>
                <body>
                <div class='image'>
                                <img src='img/background-image.png'>
                            </div>
                    <div class='container'>
                        <img class='zyro_logo' src='img/darjeeling_logo.png' width='73%' />
                        <p class='serial_number'>$serial_number</p>
                        <div class='qr_main_section'>
                        <div class='qr_section'>
                            <p>PAY WITH ANY UPI APP</p>
                            <img src='data:image/png;base64,$qrBase64' width='80%' height='75%' />
                            <img class='bhim_upi' src='img/bhim_upi_new1.png' width='90%' />
                            <img class='apps_logo' src='img/all_payment_app_logo.png' />
                        </div>
                         </div>
                        <img class='powered' style='padding-top:22px;padding-right:7%;' src='img/darjeeling-footer-logo.png' width='38%' />
                    </div>
                </body>
                </html>
            ";

            $mpdf->WriteHTML($html);
            $mpdf->AddPage();
        } catch (Exception $e) {
            error_log("QR ERROR: " . $e->getMessage());
        }
    }

    $pdfFilePath = "qr_codes/soundbox_qr_codes_{$from}_to_{$to}.pdf";
    $mpdf->Output($pdfFilePath, 'F');

    echo json_encode(["status" => "success", "pdf" => $pdfFilePath], JSON_PRETTY_PRINT);
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}
