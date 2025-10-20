<?php 
    session_start(); 

    include('conn/connection.php');

    require_once "auth/check_auth.php";
      ?>


<!DOCTYPE html>
<html lang="en">
<head>
        <meta http-equiv="content-type" content="text/html; charset=utf-8">
        <title>Dashboard</title>
        <link rel="icon" href="img/clg-logo.png" type="image/x-icon">
        <link rel="stylesheet" href="static\style.css">
        <link rel="stylesheet" href="static\responsive.css">

        <!-- External links -->
    
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" />
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'/>
        <link rel="preconnect" href="https://fonts.gstatic.com" />
        <link href="https://fonts.googleapis.com/css2?family=Poppins:"/>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

        <!-- library cnd  -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
   
     <style>
        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(30rem, 1fr));
            gap: 1rem;
            margin:30px;
        }

        .grid-container .card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            padding: 1rem;
            height: auto;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background-color:#2f3031;
            color:#ffffff;
        }
        canvas {
            height:100%;
            width:100%;
        }

        #chart {
            max-width: 650px;
            margin: 35px auto;
            }
            #spinner {
                display:flex;
                width:100vw;
                height:100vh;
                background:black;
                justify-content:center;
                align-items: center;
            }
            .spinner-border {
                width: 5rem; 
                height: 5rem;
                color: transparent;
                border:10px solid ;
                border-radius:50%;
                border-top-color:orange;
                border-right-color:orange;
                transform: translateX(50%);
                transform: translateY(50%);
                display:block;
                animation: preloader 1s linear infinite;
                position:relative;
            }
            .badge {
                padding:8px 8px;
                border-radius: 5px;
                color: white;
                font-weight: bold;
                text-transform: uppercase;
                font-size: 12px;
            }
            .badge.pending {
                background-color: #da7f18 !important;
                color:rgb(240, 201, 130) !important; 
                }
            .badge.shipped { 
                background-color:rgb(96, 168, 245) !important;
                color:rgb(146, 191, 241) !important;
            }
            .badge.received {
                background: green !important;
                color: lawngreen !important;
            }
            .badge.cancelled { 
                background-color: #dc3545 !important; 
                color: rgb(240, 133, 133) !important;
            } 
                    
            @keyframes preloader {
                    0%{
                        transform: rotate(0deg);
                    }
                    100%{
                        transform: rotate(360deg);
                    }
                }
            #content {
                display:none;
            }
     </style>

</head>
<body>

<div id="spinner">
        <div class="spinner-border " >
        </div>
         <!-- <p class="pre-text">Please wait</p> -->
</div>
<div id="content">

        <nav>    
            <header>
                <div class="nav-head">
                    <span class="nav-img">
                        <i class='bx bx-chevron-right toggle'></i>
                    </span>
                    <div class="nav-text">
                        <span>Dash <span class="t2">Board</span> </span>
                    </div>
                </div>
                
            </header>
            
            <div class="nav-menu">
                <div class="menu">
                    <ul class="side-links">  
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li class="side-link">
                            <a href="#"class="link" id="btn1" onclick="showPage('menu1')">
                                <i class='bx bx-home-alt icon'></i>
                                <span class="text nav-text">Home</span>
                                <span class="tooltip">Home</span>
                            </a>   
                        </li>
                    <?php endif; ?>
                        <li class="side-link dropdown">
                                <a href="#"class="link" id="btn2" onclick="showPage('menu2')">
                                    <i class="fa-solid fa-users-rectangle icon"></i>
                                    <span class="text nav-text">Buyers</span>
                                    <span class="tooltip">Buyers</span>
                                </a>    
                        </li>
                        <li class="side-link">
                            <a href="#" class="link" id="btn3" onclick="showPage('menu3')">
                                <i class="fa-regular fa-pen-to-square icon"></i>
                                <span class="text nav-text">Product</span>
                                <span class="tooltip">Product</span> 
                            </a>    
                        </li>
                        <li class="side-link">
                            <a href="#" class="link" id="btn4" onclick="showPage('menu4')">
                                <i class="fa-regular fa-comment-dots icon"></i>
                                <span class="text nav-text">Order</span>
                                <span class="tooltip">Order</span> 
                            </a>     
                        </li>
                    
                        <li class="side-link">
                            <a href="#" class="link" id="btn5" onclick="showPage('menu5')">
                                <i class='bx bx-slider icon'></i>
                                <span class="text nav-text">Others</span>
                                <span class="tooltip">Others</span> 
                            </a> 
                        </li>

                        
                        
                    </ul>
                </div>
                <li class="side-link">
                            <a href="#" class="link" id="logout" >
                            <i class="fa-solid fa-arrow-right-from-bracket icon"></i>
                                <span class="text nav-text" id="logoutBtn">Logout</span>
                                <span class="tooltip">Logout</span> 
                            </a> 
                    </li>
            </div>
        </nav>

        <section class="section page" id="menu1">
                        <div class="topbar">
                            <div class="search">
                                <label>
                                    <ion-icon name="search-outline"></ion-icon>
                                    <input type="text" placeholder="Search here.....">
                                </label>
                            </div>
                            <div class="user">
                                <span class="bell">
                                    <ion-icon name="notifications-outline"></ion-icon>
                                </span>
                                <span class="Date">
                                    <ion-icon name="calendar-outline"></ion-icon>
                                </span>
                                <div>
                                    <p><?php echo htmlspecialchars($_SESSION['username']); ?></p>
                                     
                                    <div class="log_tap">
                                    <img src="#" id="user_icon" style="width: 40px;border-radius: 50%;" alt="Profile">
                                    
                                    </div>
                                </div>
                            </div>
                        </div>
            <!-- cards section -->
            
                        <div class="grid-container">
                             <div class="card" style="height:340px !important;">
                               <h3>Summary Overview: </h3>
                               <p>Total Sample Request:  5</p>
                               <p>Approval Samples:  3</p>
                               <p>Pending Approval:  2</p>
                               <p>Rejected Samples:  3</p>
                               <p>Rework % in Samling:  5%</p>
                            </div>
                            <div class="card" style="height:340px !important;">
                                <div id="order-table-container">
                                    <?php include "order_table/pending_orders_table.php"; ?>
                                </div>
                            </div>
                            <div class="card">
                               <canvas id="leadchart"></canvas>
                            </div>
                            <div class="card" >
                                <canvas id="timelineChart"></canvas>
                            </div>
                            <div class="card">
                                <canvas id="barChart"></canvas>
                            </div>
                            <div class="card">
                                <canvas id="linechart"></canvas>
                            </div>
                            </div>
                        </div>
    
        </section>
        <section class=" section page" id="menu2" style="overflow-y:hidden;dislay:none;"> 
        </section>
        <section class=" section page" id="menu3" style="overflow-y:hidden;dislay:none;">
        </section>
        <section class=" section page" id="menu4" style="overflow-y:hidden;dislay:none;">
                        <iframe src="order_table/orders_table.php" frameborder="0" width="100%" height="100%"></iframe>
        </section>
        <section class=" section page" id="menu5" style="overflow-y:hidden;dislay:none;">
        </section>
              
</div>
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script>

        document.addEventListener('DOMContentLoaded', function() {
            var preloader = document.getElementById('spinner');
            var content = document.getElementById('content');


            var minDuration = 5000; 


            var contentLoadedTime = Date.now();
            
            function showContent() {
                var now = Date.now();
                var delay = Math.max(minDuration - (now - contentLoadedTime), 0);
                setTimeout(function() {
                    preloader.style.display = 'none';
                    content.style.display = 'block';
                }, delay);
            }

                setTimeout(showContent, 1000); 
        });


        
            document.addEventListener('DOMContentLoaded', function() {
                        document.getElementById("logout").addEventListener('click', function() {
                        localStorage.clear();
                        sessionStorage.clear();
                        window.location.href = 'auth/logout.php';
                        });
                    });
         
            function showPage(sectionId) {
                var sections = document.querySelectorAll('.page');
                sections.forEach(function(page){
                    page.style.display = 'none';
                });
                document.getElementById(sectionId).style.display = 'block';
                };

                // Order update Ajax
           
            function updateStatus(orderId) {
                const status = document.getElementById(`status-select-${orderId}`).value;

                fetch('order_tracking/update_status.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `order_id=${orderId}&status=${status}`
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        // Update the badge
                        const badge = document.getElementById(`status-badge-${orderId}`);
                        badge.innerText = data.new_status;
                        badge.className = `badge ${data.new_status.toLowerCase()}`;
                    } else {
                        alert('Failed to update status.');
                    }
                });
            }

            // backgroundColor: [
        //   'rgba(255, 99, 132, 0.5)',
        //   'rgba(54, 162, 235, 0.5)',
        //   'rgba(255, 206, 86, 0.5)',
        //   'rgba(75, 192, 192, 0.5)',
        //   'rgba(153, 102, 255, 0.5)',
        //   'rgba(255, 159, 64, 0.5)'
        // ]
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="static/main.js"></script>
<script src="chart/buyerChart.js"></script>
<script src="chart/timeLine.js"></script>
<script src="chart/leadChart.js"></script>
<script src="chart/lineChart.js"></script>
  
        

<?php
                mysqli_close($conn);
        ?>
</body>
</html>
