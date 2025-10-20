<?php
require_once "conn/connection.php";

$sql = "SELECT * FROM orders ORDER BY updated_at DESC";
$result = $conn->query($sql);
?>

<table border="1" style="width: 100%;height:100%; border-collapse: collapse; margin-top: 20px;">
    <tr>
        <th>Order ID</th>
        <th>Customer</th>
        <th>Product</th>
        <th>Status</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
        <?php if( $row['status'] == 'Pending'): ?>
            <tr id="order-row-<?= $row['order_id']; ?>">
                <td><?= $row['order_id']; ?></td>
                <td><?= htmlspecialchars($row['customer_name']); ?></td>
                <td><?= htmlspecialchars($row['product_name']); ?></td>
                <td>
                    <span id="status-badge-<?= $row['order_id']; ?>" class="badge <?= strtolower($row['status']); ?>">
                        <?= $row['status']; ?>
                    </span>
                </td>
            </tr>
           
        <?php endif; ?>
    <?php endwhile; ?>
</table>
