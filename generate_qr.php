<?php
require __DIR__ . '/vendor/autoload.php';

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

// Set CORS headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    // Preflight request handling
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'POST') {
    $text = $_POST['text'] ?? '';

    if (!empty($text)) {
        // Create the QR Code
        $qrCode = new QrCode($text);
        $writer = new PngWriter();

        // Generate the QR code as an image
        $result = $writer->write($qrCode);

        // Convert the image to base64
        $imageData = $result->getString();
        $base64Image = 'data:image/png;base64,' . base64_encode($imageData);

        // Return the base64 image
        echo json_encode(['status' => 'success', 'image' => $base64Image]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Text cannot be empty']);
    }
} else {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
