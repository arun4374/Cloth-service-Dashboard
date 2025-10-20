    <?php
        session_start();

        include ('../conn/connection.php');
        require_once "../auth/check_auth.php";
    ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!--Bootstrap styles CDN-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Boxicons CSS -->
    <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: sans-serif;
        }
        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: black;
        }
        .content {
                visibility: hidden;
            }
        main.table {
            width: 70%;
            height: auto;
            background-color:rgba(255, 255, 255, 0.24);
            background-repeat: no-repeat;
            background-size: 100vw 100vh;
            backdrop-filter: blur(7px);
            box-shadow: 0  8px 8px #0005;
            border-radius: 8px;
            overflow: hidden;
        }
        table {
            width: 100%;
        }
        .table_header {
            width: 100%;
            height: 10%;
            background-color: #fff4;
            padding: 16px 8px;
            display:flex;
            justify-content:space-between;
        }
        .table_header span {
            margin-right:10px;
            color:#fff;
            padding:8px;
            font-size:20px;
            border-radius:15px;
            cursor: pointer;
            user-select:none;
        }
        
        .table_body {
            width: 95%;
            background-color:rgba(255, 255, 255, 0.68);
            max-height:calc(90% - 16px);
            margin: 10px auto;
            border-radius: 8px;
            overflow: auto;
        }
       
        table, th, td {
            padding: 1rem;
            border-collapse: collapse;
        }
        thead th {
            position: sticky;
            top: 0;
            left: 0;
            background-color: #fd7e14;
        }
      #search {
        width: 150px;
        height:40px;
        padding:5px 10px;
        background:transparent;
        color:#fff;
        border:1px solid #fff;
        border-radius:10px;
        outline:none;
      }
        tbody tr:nth-child(add) {
            background-color: #0000000b;
        }
        tbody tr:hover {
            background-color:#fff6 ;
        }
       
        tbody tr td form  {
         margin-top:0px !important;
         display:flex;
         align-items:center;
         gap:5px;
        }
        tbody tr td form a {
            background-color: darkseagreen;
            border-radius: 20px;
            padding: .3rem;
        }
       
        .badge {
                padding:8px 8px;
                width:auto;
                border-radius: 5px;
                color: white;
                font-weight: bold;
                text-transform: uppercase;
                font-size: 12px;
                text-align:center;
            }
            .badge.pending {
                background-color:rgba(214, 130, 33, 0.46) !important;
                color:rgb(209, 140, 13) !important; 
                }
            .badge.shipped { 
                background-color:rgba(44, 172, 247, 0.25) !important;
                color:rgb(8, 51, 100) !important;
            }
            .badge.received {
                background:rgba(81, 226, 23, 0.46) !important;
                color: rgb(40, 107, 9) !important;
            }
            .badge.cancelled { 
                background-color:rgba(248, 0, 0, 0.24) !important; 
                color: rgb(233, 29, 29) !important;
            } 
            select {
                width:auto;
                padding:8px 8px;
                background-color:gray;
                color:white;
                border:none;
                border-radius:5px;
            }
            select option {
                width: auto;
                padding:8px 8px;
                border-radius:5px;
                margin-top:3px;
            }
    </style>
</head>
<body>
    <main class="table">
        <section class="table_header">
            <span>Order Tracking</span>
            <input type="text" id="search" placeholed="Enter OrderId">
        </section>
        <section class="table_body">
            <?php
                $sql = "SELECT * FROM orders ORDER BY updated_at DESC";
                $result = $conn->query($sql);

            if ($result->num_rows > 0) {
            ?>
            <table id="myTable">
                <thead>
                    <tr>
                    <th>S.no</th>
                    <th>Tracking ID</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Status</th>
                    <?php if (in_array($role, ['admin'])): ?>
                        <th>Update</th>
                    <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $counter = 1;
                    while ($row = $result->fetch_assoc()): ?> 
                                <tr id="order-row-<?= $row['order_id']; ?>">
                                    <td><?= $counter ?></td>
                                    <td><?= $row['tracking_code']; ?></td>
                                    <td><?= htmlspecialchars($row['customer_name']); ?></td>
                                    <td><?= htmlspecialchars($row['product_name']); ?></td>
                                    <td >
                                        <span id="status-badge-<?= $row['order_id']; ?>" style="text-align:center;" class="badge  <?= strtolower($row['status']); ?>">
                                            <?= $row['status']; ?>
                                        </span>
                                    </td>
                                    <?php if (in_array($role, ['admin'])):
                                      $status = ucfirst(strtolower($row['status'])) ?>
                                    <td>
                                    <select id="status-select-<?= $row['order_id']; ?>" onchange="updateStatus(<?= $row['order_id']; ?>)">
                                        <option value="Pending" <?= $row['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="Shipped" <?= $row['status'] == 'Shipped' ? 'selected' : ''; ?>>Shipped</option>
                                        <option value="Received" <?= $row['status'] == 'Received' ? 'selected' : ''; ?>>Received</option>
                                        <option value="Cancelled" <?= $row['status'] == 'Received' ? 'selected' : ''; ?>>cancelled</option>
                                    </select>

                                    </td>
                                    <?php endif; ?>
                                </tr>
                            <?php 
                                 $counter++;
                                 endwhile; ?>
                    <?php
                               
                        ?>
                </tbody>
            </table>
            <?php 
                    }         
                else {
                    echo " User not found.Please Enter user data first";
                }
                    $conn->close();
                ?>
        </section>
    </main>

  
 <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

                    

    function searchData() {
        var search = document.getElementById('search');
        var filter = search.value.toLowerCase();

        var table = document.getElementById('myTable');
        var rows = table.getElementsByTagName('tr');
        var body = table.getElementsByTagName('tbody')[0]; // Ensure you target the correct tbody

        let hasVisibleRows = false; // Track if any rows are visible

        for (let i = 0; i < rows.length; i++) {
            var row = rows[i];

            if (row.getElementsByTagName('th').length > 0) {
                continue; 
            }

            var cells = row.getElementsByTagName('td');
            var found = false;

            for (var j = 0; j < cells.length; j++) {
                var cell = cells[j];
                if (cell.innerHTML.toLowerCase().indexOf(filter) > -1) {
                    found = true;
                    break;
                }
            }

            if (found || filter === '') {
                row.style.display = '';
                hasVisibleRows = true; // Mark that at least one row is visible
            } else {
                row.style.display = 'none';
            }
        }

        // Remove "No Order found" message if rows are visible
        if (hasVisibleRows || filter === '') {
            var noOrderMessage = body.querySelector('div');
            if (noOrderMessage) {
                noOrderMessage.remove();
            }
        } else {
            // Show "No Order found" message if no rows are visible
            if (!body.querySelector('div')) {
                var noOrderDiv = document.createElement('div');
                noOrderDiv.innerHTML = '<span>No Order found</span>';
                body.appendChild(noOrderDiv);
            }
        }
    }

    document.getElementById('search').addEventListener('input', searchData);


    // document.addEventListener('DOMContentLoaded', () => {
    //     document.querySelector('.content').style.visibility = 'visible';
    // });

    function updateStatus(orderId) {
                const status = document.getElementById(`status-select-${orderId}`).value;

                fetch('../order_tracking/update_status.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `order_id=${orderId}&status=${status}`
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const badge = document.getElementById(`status-badge-${orderId}`);
                        badge.innerText = data.new_status;
                        badge.className = `badge ${data.new_status.toLowerCase()}`;
                    } else {
                        alert('Failed to update status.');
                    }
                });
            }


</script>
</body>
</html>