<?php

session_start();
include ('conn/connection.php');

if(isset($SESSION['user_id'])){
    header("Location: dashboard.php");
    exit();
}

?>

<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title> Login </title>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <!-- CSS -->
    <style>
                    /* Google Fonts - Poppins */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        .container{
            height: 100vh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgb(36, 35, 35);
            column-gap: 30px;
        }
        .my-swal-container-class .swal2-popup{
            width: 400px; 
            height: 300px !important; 
            border-radius: 10px;
        }
        .form{
            position: absolute;
            max-width: 430px;
            width: 100%;
            padding: 30px;
            border-radius: 6px;
            background: #FFF;
        }
        .forms.show-signup .form.login{
            opacity: 0;
            pointer-events: none;
        }
        header{
            font-size: 28px;
            font-weight: 600;
            color: #232836;
            text-align: center;
        }
        form{
            margin-top: 30px;
        }
        .form .field{
            position: relative;
            height: 50px;
            width: 100%;
            margin-top: 20px;
            border-radius: 6px;
        }
        .field input,
        .field button{
            height: 100%;
            width: 100%;
            border: none;
            font-size: 16px;
            font-weight: 400;
            border-radius: 6px;
        }
        .field input{
            position: relative;
            outline: none;
            padding: 0 15px;
            border: 1px solid#CACACA;
        }
        label {
            position: absolute;
            top: -10px;
            left: 10px;
            font-size: 13px;
            color: #616164;
            background: white;
            padding: 2px 5px;
        }
        .field input:focus{
            border:2px solid lightblue;
        }
        .field input:focus ~label{
            color: rgb(57, 165, 201);
        }
        .eye-icon{
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            font-size: 18px;
            color: #8b8b8b;
            cursor: pointer;
            padding: 5px;
        }
        .field button{
            color: #fff;
            background-color: #0171d3;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .field button:hover{
            background-color: #016dcb;
        }
        .form-link{
            text-align: center;
            margin-top: 10px;
        }
        .form-link span,
        .form-link a{
            font-size: 14px;
            font-weight: 400;
            color: #232836;
        }
        .form a{
            color: #0171d3;
            text-decoration: none;
        }
        .form-content a:hover{
            text-decoration: underline;
        }
        .line{
            position: relative;
            height: 1px;
            width: 100%;
            margin: 36px 0;
            background-color: #d4d4d4;
        }
        .line::before{
            content: 'Or';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #FFF;
            color: #8b8b8b;
            padding: 0 15px;
        }
        .media-options a{
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        img.google-img{
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
        }
        img.google-img{
            height: 40px;
            width: 40px;
            object-fit: cover;
        }
        a.google{
            border: 1px solid #CACACA;
            cursor:no-drop;
        }
        a.google span{
            font-weight: 500;
            opacity: 0.6;
            color: #232836;
        }

        @media screen and (max-width: 400px) {
            .form{
                padding: 20px 10px;
            }
            
        }
     </style>
        <!-- Boxicons CSS -->
        <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>                
    </head>
    <body>
<?php 

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        
        if($username === '' || $password === ''){
            $errorMessage = "Please enter both username and password.";
         echo "<script>
            Swal.fire({
                title: 'Error',
                text: '" . $errorMessage . "',
                icon: 'error',
                position: 'center',
                showConfirmButton: false,
                backdrop: false,
                timer: 2500,
                width: '500px', 
                background: '#333',
                color: '#fff',
                customClass: {
                    container: 'my-swal-container-class'
                }
            });
        </script>";
        } else {
            // Secure query
            $stmt = $conn->prepare("SELECT id, db_username, hashed_password, role FROM login WHERE db_username = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();
    
            if ($stmt->num_rows === 1) {
                $stmt->bind_result($id, $db_username, $hashed_password, $role);
                $stmt->fetch();
    
                if (password_verify($password, $hashed_password)) {
                   
                    $_SESSION['user_id'] = $id;
                    $_SESSION['username'] = $db_username;
                    $_SESSION['role'] = $role;
                    // session_regenerate_id(true);
                    
                    echo "<script>
                            setTimeout(function() {
                                window.location.href = 'dashboard.php';
                            }, 2500); 
                        </script>";
                    echo "<script>
                            Swal.fire({
                                title: 'Success',
                                icon: 'success',
                                position: 'center',
                                showConfirmButton: false,
                                backdrop: false,
                                timer: 2500,
                                customClass: {
                                    container: 'my-swal-container-class' 
                                }
                                });
                        </script>";
                      
                    exit();
                } else {
                    $errorMessage = "Incorrect password.";
                    echo "<script>
                    Swal.fire({
                        title: 'Error',
                        text: '" . $errorMessage . "',
                        icon: 'error',
                        position: 'center',
                        showConfirmButton: false,
                        backdrop: false,
                        timer: 2500,
                        width: '500px', 
                        background: '#333',
                        color: '#fff',
                        padding: '1rem',
                        customClass: {
                            container: 'my-swal-container-class'
                        }
                    });
                    </script>";
                }
            } else {
                $errorMessage = "Invalid username.";
                echo "<script>
                Swal.fire({
                    title: 'Error',
                    text: '" . $errorMessage . "',
                    icon: 'error',
                    position: 'center',
                    showConfirmButton: false,
                    backdrop: false,
                    timer: 2500,
                    width: '500px', 
                    background: '#333',
                    color: '#fff',
                    customClass: {
                        container: 'my-swal-container-class'
                    }
                });
                </script>";
            }
            $stmt->close();
        }
    } 
?>



        <section class="container forms">
            <div class="form login">
                <div class="form-content">
                    <header>Login</header>
                    <form   action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"], ENT_QUOTES, 'UTF-8'); ?>" method="post" >
                        <div class="field input-field">
                            <input type="text" class="input" id="label" name="username" autocomplete="off" required>
                            <label for="label">Username</label>
                        </div>

                        <div class="field input-field">
                            <input type="password" class="password"  name="password" required>
                            <i class='bx bx-hide eye-icon'></i>
                            <label for="label">Password</label>
                        </div>

                        <div class="field button-field">
                            <button type="submit" name="login">Login</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

    <script>
      const forms = document.querySelector(".forms"),
      pwShowHide = document.querySelectorAll(".eye-icon");

        pwShowHide.forEach(eyeIcon => {
            eyeIcon.addEventListener("click", () => {
                let pwFields = eyeIcon.parentElement.parentElement.querySelectorAll(".password");
                
                pwFields.forEach(password => {
                    if(password.type === "password"){
                        password.type = "text";
                        eyeIcon.classList.replace("bx-hide", "bx-show");
                        return;
                    }
                    password.type = "password";
                    eyeIcon.classList.replace("bx-show", "bx-hide");
                    
                })
                
            })
        })   

        function handleError(errorMessage) {
            const errorElement = document.getElementById("error-message");
            if (errorElement) {
                errorElement.textContent = errorMessage;
                errorElement.style.display = "block"; 
            }
            };
    </script>
    </body>
    </html>