<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Tax Invoice</title>
  <style>
    body {
      font-family: 'Segoe UI', Helvetica, Arial, sans-serif;
      background: #fff;
      margin: 0;
      padding: 30px;
      color: #222;
    }
    .invoice-box {
      max-width: 800px;
      margin: auto;
      border: 1px solid #ddd;
      box-shadow: 0 3px 12px rgba(0,0,0,0.07);
      padding: 40px 40px 30px 40px;
      background: #fff;
    }
    .inv-header {
      display: flex;
      justify-content: space-between;
      border-bottom: 2px solid #f3f3f3;
      padding-bottom: 20px;
      margin-bottom: 25px;
    }
    .inv-title {
      font-size: 26px;
      font-weight: 700;
      letter-spacing: 0.6px;
      color: #111;
      text-transform: uppercase;
    }
    .inv-meta {
      font-size: 15px;
      color: #333;
      text-align: right;
      font-weight: 600;
      line-height: 1.6;
    }
    .top-details {
      margin-bottom: 28px;
    }
    .details-title {
      font-size: 17px;
      color: #0d6efd;
      font-weight: 600;
      margin-bottom: 10px;
      letter-spacing: 0.2px;
    }
    .details-content {
      font-size: 15px;
      color: #333;
      line-height: 1.7;
      margin-bottom: 4px;
    }
    .table-section {
      margin-bottom: 0;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 15px;
      margin-bottom: 0;
    }
    th, td {
      border: 1px solid #eee;
      padding: 12px 10px;
      text-align: center;
    }
    th {
      background-color: #f8f9fa;
      color: #444;
      font-weight: 700;
      font-size: 15px;
    }
    .footer-text {
      text-align: left;
      font-size: 15px;
      color: #666;
      margin-top: 30px;
      font-style: italic;
    }
    @media print {
      body { margin: 0; background: #fff; }
      .invoice-box {
        box-shadow: none;
        border: 0;
        width: 100%;
        margin: 0;
        padding: 0;
      }
      .inv-header, .top-details, .table-section, .footer-text {
        page-break-inside: avoid;
      }
    }
  </style>
</head>
<body>
  <div class="invoice-box">
    <div class="inv-header">
      <div class="inv-title">TAX INVOICE</div>
      <div class="inv-meta">
        Date: <?= date('d/m/Y', strtotime($order['created_at'])) ?><br />
        Invoice #: <?= $order['order_id'] ?>
      </div>
    </div>

    <div class="top-details">
      <div>
        <div class="details-title">Invoice To:</div>
        <div class="details-content"><?= $order['customer_name'] ?></div>
        <div class="details-content"><?= $order['address_line1'] . ', ' . $order['address_line2'] ?></div>
        <div class="details-content"><?= $order['city'] . ', ' . $order['state'] . ' ' . $order['zip'] ?></div>
        <div class="details-content"><?= $order['customer_email'] ?></div>
        <div class="details-content"><?= $order['customer_phone'] ?></div>
      </div>
    </div>

    <div class="table-section">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Item</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Total</th>
          </tr>
        </thead>
        <tbody>
          <?php 
            $items = json_decode($order['items'], true);
            $i = 1; 
            $subtotal = 0;
            foreach ($items as $item):
              $item_total = $item['qty'] * $item['price'];
              $subtotal += $item_total;
          ?>
            <tr>
              <td><?= $i++ ?></td>
              <td><?= $item['name'] ?></td>
              <td><?= $item['qty'] ?></td>
              <td>₹<?= number_format($item['price'],2) ?></td>
              <td>₹<?= number_format($item_total,2) ?></td>
            </tr>
          <?php endforeach; ?>
          <tr>
            <td colspan="4" style="text-align:right; font-weight:700;">Total</td>
            <td style="font-weight:700;">₹<?= number_format($subtotal,2) ?></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
