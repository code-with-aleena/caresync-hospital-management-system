<?php
error_reporting(E_ERROR | E_PARSE);

$conn = mysqli_connect("localhost", "root", "", "hospital");

$id = $_GET['id'];

// Bill info
$bill = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT b.*, p.full_name AS patient_name, d.full_name AS doctor_name, d.specialization
    FROM bills b
    JOIN patients p ON b.patient_id = p.id
    JOIN doctors  d ON b.doctor_id  = d.id
    WHERE b.id = $id
"));

// Bill items
$items = mysqli_query($conn, "SELECT * FROM bill_items WHERE bill_id = $id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice | CareSync Hospital</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #1e3c72;
            text-align: center;
            margin-bottom: 20px;
        }
        .info {
            background: #f0f0f0;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .info p {
            margin: 8px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background: #1e3c72;
            color: white;
        }
        .total {
            font-size: 20px;
            font-weight: bold;
            text-align: right;
            background: #f0f0f0;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .paid {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            text-align: center;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .unpaid {
            background: #fff3cd;
            color: #856404;
            padding: 10px;
            text-align: center;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            color: #666;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }
        button {
            background: #1e3c72;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        button:hover {
            background: #2a5298;
        }
        @media print {
            button {
                display: none;
            }
            body {
                background: white;
                padding: 0;
            }
            .container {
                box-shadow: none;
                padding: 0;
            }
        }
    </style>
</head>
<body>
<div class="container">

    <h1>🏥 CareSync Hospital</h1>

    <div class="info">
        <p><strong>Invoice #:</strong> <?php echo str_pad($id, 3, '0', STR_PAD_LEFT); ?></p>
        <p><strong>Date:</strong> <?php echo date('d M Y', strtotime($bill['bill_date'])); ?></p>
        <p><strong>Patient Name:</strong> <?php echo $bill['patient_name']; ?></p>
        <p><strong>Doctor Name:</strong> Dr. <?php echo $bill['doctor_name']; ?></p>
        <p><strong>Specialization:</strong> <?php echo $bill['specialization']; ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Description</th>
                <th>Amount (Rs.)</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $sr = 1;
        $subtotal = 0;
        while ($item = mysqli_fetch_assoc($items)):
            $subtotal += $item['amount'];
        ?>
        <tr>
            <td><?php echo $sr++; ?></td>
            <td><?php echo $item['item_name']; ?></td>
            <td>Rs. <?php echo number_format($item['amount'], 0); ?></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <div class="total">
        Total Amount: Rs. <?php echo number_format($bill['total'], 0); ?>
    </div>

    <?php if ($bill['status'] == 'Paid'): ?>
        <div class="paid">✅ PAID</div>
    <?php else: ?>
        <div class="unpaid">⏳ UNPAID</div>
    <?php endif; ?>

    <div class="footer">
        <p>Thank you for choosing CareSync Hospital</p>
        <p>Get well soon! 💙</p>
    </div>

    <button onclick="window.print()">🖨️ Print Invoice</button>

</div>
</body>
</html>