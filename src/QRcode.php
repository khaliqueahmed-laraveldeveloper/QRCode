<?php

require __DIR__ . '/../vendor/autoload.php';

use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Zxing\QrReader;
$qrFileName = null;
$errorMessage = null;
$text=null;
if(!empty($_FILES['qrimage'])){
     
    $qrcode = new QrReader($_FILES['qrimage']['tmp_name']);
    $text = $qrcode->text();
}
elseif (!empty($_POST['data'])) {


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
<div class="d-flex justify-content-center">
        <form method="post" action="index.php" >
            <div class="mb-3">
                <label for="data" class="form-label">Enter Data to Encode:</label>
                <input type="text" class="form-control-sm" id="data" name="data" required>
            </div>
            <button type="submit" class="btn btn-primary">Generate QR Code</button>
            <button onclick="document.getElementById('output').style.display='none'" type="reset" class="btn btn-primary ">Refresh</button>
        </form>
        </div>
        <script>
            
        </script>
   
HTML;

if ($errorMessage) {
    echo "<div class='container mt-4'><div class='alert alert-danger alert-dismissible fade show'><button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>" . htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') . "</div></div>";
}
echo "<div style='hight=200px'>";
if (isset($fileName)) {
    echo <<<HTML
   
        
    
    
    <div id='output' class=' mt-4 text-center'>
        <img src="$fileName" alt="QR Code">
        <br>
        <a href="$fileName" class='btn btn-sm btn-success' download> save &#x1F4BE</a>
    </div>
    

    
HTML;
}
echo <<<HTML
</div>
<div class="container text-center">
    <br><br><br><br>
    <hr>
    <h2 class="text-center h1">QR Code Reader</h2>
    <div class="d-flex flex-column align-items-center">
        <form action="index.php" enctype="multipart/form-data" method="POST" class="mb-3" style="min-width: 320px; max-width: 480px;">
            <div class="mb-3">
                <input type="file" name="qrimage" accept="image/png" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
        <div class="w-100" style="max-width: 480px;">
            <h3 class="my-4">Input QR Code data is</h3>
            <p id="output" class="border rounded p-3 bg-light">{$text}</p>
        </div>
    </div>
</div>

HTML;



 

