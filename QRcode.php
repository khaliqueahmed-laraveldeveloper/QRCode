<?php

require __DIR__ . '/vendor/autoload.php';

use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;

$qrFileName = null;
$errorMessage = null;

if (!empty($_POST['data'])) {
    $data = trim($_POST['data']);

    if ($data === '') {
        $errorMessage = 'Please enter data to generate QR code.';
    } else {
        $data = stripslashes($data);
        $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');

        try {
$writer = new PngWriter();

// Create QR code
$qrCode = new QrCode(
    data: $data,
    encoding: new Encoding('UTF-8'),
    errorCorrectionLevel: ErrorCorrectionLevel::Low,
    size: 300,
    margin: 10,
    roundBlockSizeMode: RoundBlockSizeMode::Margin,
    foregroundColor: new Color(0, 0, 0),
    backgroundColor: new Color(255, 255, 255)
);


$result = $writer->write($qrCode);
$fileName='QRCODE.png';
$result->saveToFile($fileName); // save to disk

// Display in HTML
echo "<img src='$fileName' alt='QR Code'>";
// header('Content-Type: '.$result->getMimeType()); // PNG or SVG
// echo $result->getString(); // raw binary image




        // //old code 
        //     $jsonData = json_encode(["data" => $data]);

        //     $qrCode = new QrCode($jsonData);
        //         $qrCode->setSize(300)
        //         ->setMargin(10);

        //     $writer = new PngWriter();
        //     $result = $writer->write($qrCode);

        //     $qrFileName = 'qrcode.png';
        //     $result->saveToFile($qrFileName);
        } catch (\Throwable $e) {
            $errorMessage = 'Failed to generate QR code: ' . $e->getMessage();
        }
    }
}

echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <title>QR Code Generator</title>
</head>
<body>
    <div class="container">
        <h2 class="text-center h1">QR Code Generator</h2>

        <form method="post" action="QRcode.php">
            <div class="mb-3">
                <label for="data" class="form-label">Enter Data to Encode:</label>
                <input type="text" class="form-control-sm" id="data" name="data" required>
            </div>
            <button type="submit" class="btn btn-primary">Generate QR Code</button>
        </form>

HTML;

if ($errorMessage) {
    echo "<div class='container mt-4'><div class='alert alert-danger alert-dismissible fade show'><button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>" . htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') . "</div></div>";
}

if ($qrFileName) {
    echo <<<HTML
    <div class='container mt-4'>
        <img src="$qrFileName" alt="QR Code">
        <br>
        <a href="$qrFileName" download>Download QR Code</a>
    </div>
HTML;
}

echo "</div></body></html>\n";
