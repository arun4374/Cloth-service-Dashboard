<?php if($_SESSION['role'] === 'admin'): ?>
                                    <h3 style="margin-top: 20px;">🔄 Update Order Status</h3>
                                        <form action="order_tracking/update_status.php" method="POST">
                                            <label>Order ID:</label>
                                            <input type="number" name="order_id" required>
                                            <label>Status:</label>
                                            <select name="status">
                                                <option value="Received">Received</option>
                                                <option value="Processing">Processing</option>
                                                <option value="Shipped">Shipped</option>
                                                <option value="Delivered">Delivered</option>
                                                <option value="Cancelled">Cancelled</option>
                                            </select>
                                            <button type="submit">Update Status</button>
                                        </form>
                                <?php endif; ?>