<?php
// Include the QR code library (make sure the path is correct)
require_once 'assets/phpqrcode/qrlib.php';

// Check if the lot number is provided
if (isset($_GET['lot'])) {
    $lot = $_GET['lot'];

    // Create the full URL for the lot view page
    $lotURL = "http://localhost/Smart Raw Material Tracking System/pages/view_lot.php?lot=" . urlencode($lot);

    // Set header to show this as an image
    header('Content-Type: image/png');

    // Generate and output the QR code
    QRcode::png($lotURL);
    exit;
} else {
    echo "❌ No lot selected.";
}
?>
