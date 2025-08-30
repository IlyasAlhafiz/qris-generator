<?php
require 'vendor/autoload.php';

use Midtrans\Config;
use Midtrans\CoreApi;
use Midtrans\Snap;

session_start();

// Set server key Midtrans
Config::$serverKey = 'YOUR_SERVER_KEY';
Config::$isProduction = false; // false = sandbox
Config::$isSanitized = true;
Config::$is3ds = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $merchant = htmlspecialchars($_POST['merchant']);
    $amount = (int)$_POST['amount'];

    $orderId = 'ORDER-' . time();

    $transaction = [
        'payment_type' => 'qris',
        'transaction_details' => [
            'order_id' => $orderId,
            'gross_amount' => $amount
        ],
        'qris' => [
            'acquirer' => 'gopay'
        ],
        'customer_details' => [
            'first_name' => $merchant
        ]
    ];

    try {
        $paymentUrl = CoreApi::charge($transaction);
        $qrUrl = $paymentUrl->actions[0]->url;

        echo "<h3>QRIS untuk transaksi:</h3>";
        echo "<p>Merchant: $merchant</p>";
        echo "<p>Nominal: Rp$amount</p>";
        echo "<img src='$qrUrl' alt='QRIS'><br>";
        echo "<a href='$qrUrl' target='_blank'>Buka QRIS</a>";
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Metode POST dibutuhkan.";
}
?>
