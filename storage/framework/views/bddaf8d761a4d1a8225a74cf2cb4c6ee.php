<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 13px; color: #222; }
        .header { border-bottom: 2px solid #0f2942; padding-bottom: 10px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f4f6f9; }
    </style>
</head>
<body>
    <div class="header">
        <h2>YachtServiceApp — Karta Zlecenia Serwisowego #<?php echo e($repair->id); ?></h2>
        <p><strong>Termin płatności:</strong> <?php echo e($repair->date_of_payment); ?></p>
        <p><strong>Status płatności:</strong> <?php echo e($repair->payemnt_done ? 'Opłacone (' . $repair->pay_date . ')' : 'Oczekuje na zapłatę'); ?></p>
    </div>

    <p><strong>Jednostka pływająca (Jacht):</strong> <?php echo e($repair->ship->name ?? 'Brak danych'); ?></p>
    <p><strong>Właściciel:</strong> <?php echo e($repair->ship->ownerShip->first_name ?? ''); ?> <?php echo e($repair->ship->ownerShip->last_name ?? ''); ?></p>

    <table>
        <thead>
            <tr>
                <th>Opis wykonanych prac serwisowych</th>
                <th>Kwota brutto (PLN)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo e($repair->desc); ?></td>
                <td><strong><?php echo e(number_format($repair->price, 2, ',', ' ')); ?> PLN</strong></td>
            </tr>
        </tbody>
    </table>
</body>
</html>
<?php /**PATH /home/mati/Pulpit/YachtServiceApp-main/resources/views/pdf/repair_invoice.blade.php ENDPATH**/ ?>