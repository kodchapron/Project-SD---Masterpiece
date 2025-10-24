<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Audible</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(45deg, #D8B5FF, #FFC8E2, #A0E7E5, #FFD166);
            background-size: 300% 300%;
            animation: gradient 15s ease infinite;
        }

        @keyframes gradient {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }

        .login-container {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .login-title {
            color: #000000;
            font-size: 2rem;
            margin-bottom: 1.5rem;
        }

        .music-icon {
            font-size: 3rem;
            color: #3A3A3A;
            margin-bottom: 1rem;
        }

        .input-group {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #4B4B4B;
        }

        .input-field {
            width: 100%;
            padding: 12px 40px;
            border: 2px solid #D8B5FF;
            border-radius: 25px;
            font-size: 1rem;
            transition: all 0.3s ease;
            color: #4B4B4B;
        }

        .input-field:focus {
            outline: none;
            border-color: #A0E7E5;
            box-shadow: 0 0 10px rgba(160, 231, 229, 0.3);
        }

        .login-btn {
            background: linear-gradient(45deg, #D8B5FF, #FFC8E2);
            color: #3A3A3A;
            padding: 12px 30px;
            border: none;
            border-radius: 25px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            margin-bottom: 1rem;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(216, 181, 255, 0.4);
        }

        .forgot-password {
            color: #4B4B4B;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .forgot-password:hover {
            color: #A0E7E5;
        }

        .register-link {
            margin-top: 1rem;
            color: #4B4B4B;
        }

        .register-link a {
            color: #D8B5FF;
            text-decoration: none;
            font-weight: bold;
        }

        .register-link a:hover {
            color: #A0E7E5;
        }
    </style>
<?php
// เริ่ม session
session_start();
require_once 'config.php'; // เชื่อมต่อฐานข้อมูล

$error_message = ''; // ตัวแปรสำหรับเก็บข้อความผิดพลาด

// เมื่อผู้ใช้ส่งฟอร์ม login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // รับข้อมูลจากฟอร์ม
    $username = $_POST['username'];
    $password = $_POST['password'];  // รับรหัสผ่านที่ผู้ใช้กรอก

    // ตรวจสอบว่า username มีในฐานข้อมูลหรือไม่
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // ถ้าพบชื่อผู้ใช้
    if ($result->num_rows == 1) {
        // ดึงข้อมูลของผู้ใช้จากฐานข้อมูล
        $user = $result->fetch_assoc();

        // ตรวจสอบรหัสผ่านที่กรอกกับรหัสผ่านที่แฮชไว้ในฐานข้อมูล
        if (password_verify($password, $user['password_hash'])) {
            // ถ้ารหัสผ่านถูกต้อง
            $_SESSION['user_id'] = $user['id'];  // เก็บ ID ผู้ใช้ใน session
            $_SESSION['username'] = $user['username'];  // เก็บชื่อผู้ใช้ใน session
            header("Location: home.php");  // เปลี่ยนไปที่หน้า dashboard หรือหน้าอื่นๆ
            exit();
        } else {
            // ถ้ารหัสผ่านไม่ตรง
            $error_message = "Incorrect password.";
        }
    } else {
        // ถ้าไม่พบชื่อผู้ใช้
        $error_message = "Username not found.";
    }
}

?>
<body>
    <div class="login-container">
        <i class="fas fa-guitar music-icon"></i>
        <h1 class="login-title">Welcome !</h1>
        
        <!-- ถ้ามีข้อความผิดพลาดจะแสดงที่นี่ -->
        <?php if (!empty($error_message)) { ?>
            <div class="error-message"><?php echo $error_message; ?></div>
        <?php } ?>

        <form action="" method="POST">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" class="input-field" name="username" placeholder="Username" required>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" class="input-field" name="password" placeholder="Password" required>
            </div>
            <button type="submit" class="login-btn">Login</button>
            <div class="register-link">
                Don't have an account? <a href="register.php">Sign Up</a>
            </div>
        </form>
    </div>
</body>
</html>
