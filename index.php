<!DOCTYPE html>
<html>
<head>
    <title>QRIS Real Generator</title>
    <style>
        body { font-family: Arial; max-width: 500px; margin: auto; padding: 20px; }
        input, button { padding: 8px; margin: 5px 0; width: 100%; }
        img { margin-top: 20px; }
    </style>
</head>
<body>
    <h2>QRIS Real Generator (Midtrans)</h2>
    <form method="POST" action="process.php">
        <label>Nama Merchant:</label>
        <input type="text" name="merchant" required>
        
        <label>Nominal:</label>
        <input type="number" name="amount" required>
        
        <button type="submit">Generate QRIS</button>
    </form>
</body>
</html>
