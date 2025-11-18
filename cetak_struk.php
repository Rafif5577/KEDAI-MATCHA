<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            width: 80mm;
            margin: 0 auto;
            padding: 10px;
        }
        .header {
            text-align: center;
            border-bottom: 2px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        .header h2 {
            margin: 5px 0;
        }
        .info {
            margin-bottom: 10px;
        }
        .info div {
            display: flex;
            justify-content: space-between;
        }
        table {
            width: 100%;
            margin-bottom: 10px;
            border-collapse: collapse;
        }
        table th {
            text-align: left;
            border-bottom: 1px solid #000;
            padding: 5px 0;
        }
        table td {
            padding: 3px 0;
        }
        .total {
            border-top: 2px solid #000;
            padding-top: 5px;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            border-top: 2px dashed #000;
            padding-top: 10px;
            margin-top: 10px;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
<?php
include "proses/connect.php";

$kode_order = isset($_GET['kode_order']) ? $_GET['kode_order'] : '';

// Get order info
$order_stmt = mysqli_prepare($conn, "SELECT * FROM tb_order WHERE kode_order = ?");
mysqli_stmt_bind_param($order_stmt, "s", $kode_order);
mysqli_stmt_execute($order_stmt);
$order_result = mysqli_stmt_get_result($order_stmt);
$order = mysqli_fetch_assoc($order_result);
mysqli_stmt_close($order_stmt);

// Get order items
$items_stmt = mysqli_prepare($conn, "SELECT oi.*, m.nama_menu FROM tb_order_item oi 
                                      LEFT JOIN tb_menu m ON oi.id_menu = m.id 
                                      WHERE oi.kode_order = ?");
mysqli_stmt_bind_param($items_stmt, "s", $kode_order);
mysqli_stmt_execute($items_stmt);
$items_result = mysqli_stmt_get_result($items_stmt);
?>

<div class="header">
    <h2>🍵 Kedai Matcha</h2>
    <p>Minuman Dan Makanan Matcha</p>
    <p>Jl. Contoh No. 123</p>
    <p>Telp: 081234567890</p>
</div>

<div class="info">
    <div>
        <span>No Order:</span>
        <span><?= htmlspecialchars($order['kode_order']); ?></span>
    </div>
    <div>
        <span>Tanggal:</span>
        <span><?= date('d/m/Y H:i', strtotime($order['waktu_order'])); ?></span>
    </div>
    <div>
        <span>Meja:</span>
        <span><?= htmlspecialchars($order['meja']); ?></span>
    </div>
    <div>
        <span>Pelanggan:</span>
        <span><?= htmlspecialchars($order['pelanggan']); ?></span>
    </div>
    <div>
        <span>Pelayan:</span>
        <span><?= htmlspecialchars($order['pelayan']); ?></span>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>Item</th>
            <th style="text-align:center">Qty</th>
            <th style="text-align:right">Harga</th>
            <th style="text-align:right">Subtotal</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $total = 0;
        while ($item = mysqli_fetch_assoc($items_result)) {
            $total += $item['subtotal'];
        ?>
        <tr>
            <td><?= htmlspecialchars($item['nama_menu']); ?></td>
            <td style="text-align:center"><?= $item['jumlah']; ?></td>
            <td style="text-align:right"><?= number_format($item['harga'], 0, ',', '.'); ?></td>
            <td style="text-align:right"><?= number_format($item['subtotal'], 0, ',', '.'); ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>

<div class="total">
    <div style="display:flex; justify-content:space-between;">
        <span>TOTAL:</span>
        <span>Rp <?= number_format($total, 0, ',', '.'); ?></span>
    </div>
</div>

<div class="footer">
    <p>Terima kasih atas kunjungan Anda!</p>
    <p>Selamat menikmati</p>
</div>

<div class="no-print" style="text-align:center; margin-top:20px;">
    <button onclick="window.print()" style="padding:10px 20px; cursor:pointer;">Cetak</button>
    <button onclick="window.close()" style="padding:10px 20px; cursor:pointer; margin-left:10px;">Tutup</button>
</div>

<script>
// Auto print on load
window.onload = function() {
    // Optional: auto print
    // window.print();
}
</script>

</body>
</html>
