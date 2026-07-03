<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Belanja - <?= $trx['invoice_no'] ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            font-size: 11px;
            color: #000;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            /* Properti agar font sangat jelas */
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
        }

        .struk {
            width: 48mm; 
            background: #fff;
            margin: 0 auto;
            padding: 0;
            line-height: 1.3;
        }

        /* Trik teks lebih hitam pekat */
        .bold-sharp {
            font-weight: 700;
            text-shadow: 0.1px 0 0 #000, -0.1px 0 0 #000;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        
        .line { 
            border-bottom: 2px solid #000; 
            margin: 8px 0;
        }

        table { width: 100%; border-collapse: collapse; }
        td { padding: 2px 0; vertical-align: top; color: #000; }

        @media print {
            body { 
                width: 100%;
                display: flex;
                justify-content: center;
            }
            .struk { width: 48mm; margin: 0 auto; }
            @page { margin: 0; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="struk">
        <div class="text-center">
            <div class="bold-sharp" style="font-size: 15px; margin-bottom: 2px;">
                <?= $store['store_name'] ?? 'KASIRKU.ID' ?>
            </div>
            <div style="font-size: 9px;">
                <?= $store['store_address'] ?? 'Jl. Sawo Kabeh, Desa Dawan' ?>
                <br>
                Telp: <?= $store['store_phone'] ?? '081237731803' ?>
            </div>
        </div>

        <div class="line"></div>

        <table style="font-size: 9px;">
            <tr>
                <td class="bold-sharp">NO: <?= $trx['invoice_no'] ?></td>
            </tr>
            <tr>
                <td colspan="2">Tanggal: <?= date('d/m/y H:i', strtotime($trx['created_at'])) ?></td>
            </tr>
            <tr>
                <td colspan="2">KASIR: <?= strtoupper($trx['cashier_name'] ?? 'Admin') ?></td>
            </tr>
        </table>

        <div class="line"></div>

        <table>
            <?php foreach($details as $item): ?>
            <tr>
                <td colspan="2" class="bold-sharp" style="font-size: 11px;"><?= strtoupper($item['product_name']) ?></td>
            </tr>
            <tr style="font-size: 10px;">
                <td><?= $item['qty'] ?> x <?= number_format($item['price'], 0, ',', '.') ?></td>
                <td class="text-right bold-sharp"><?= number_format($item['price'] * $item['qty'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </table>

        <div class="line"></div>

        <table>
            <tr style="font-size: 14px;">
                <td class="bold-sharp">TOTAL</td>
                <td class="text-right bold-sharp"><?= number_format($trx['total_price'], 0, ',', '.') ?></td>
            </tr>
            <tr style="font-size: 10px;">
                <td>BAYAR</td>
                <td class="text-right"><?= number_format($trx['pay_amount'], 0, ',', '.') ?></td>
            </tr>
            <tr style="font-size: 10px;">
                <td>KEMBALI</td>
                <td class="text-right"><?= number_format($trx['pay_amount'] - $trx['total_price'], 0, ',', '.') ?></td>
            </tr>
        </table>

        <div class="line"></div>
        
        <div class="text-center" style="margin-top: 10px; font-size: 9px;">
            <div class="bold-sharp">*** TERIMA KASIH ***</div>
            Barang yang sudah dibeli<br>
            tidak dapat ditukar kembali.
        </div>
        
        <div style="height: 30px;"></div> 
    </div> 
</body>
</html>