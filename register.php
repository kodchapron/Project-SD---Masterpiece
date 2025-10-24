<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Audible</title>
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
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .register-container {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .register-title {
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

        .register-btn {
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

        .register-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(216, 181, 255, 0.4);
        }

        .login-link {
            margin-top: 1rem;
            color: #4B4B4B;
        }

        .login-link a {
            color: #D8B5FF;
            text-decoration: none;
            font-weight: bold;
        }

        .login-link a:hover {
            color: #A0E7E5;
        }

        .terms {
            font-size: 0.9rem;
            color: #4B4B4B;
            margin-bottom: 1rem;
        }

        .terms a {
            color: #D8B5FF;
            text-decoration: none;
        }

        .terms a:hover {
            color: #A0E7E5;
        }
    </style>
</head>
<?php
// เริ่ม session
session_start();
require_once 'config.php';

// เมื่อผู้ใช้ส่งฟอร์มลงทะเบียน
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // รับข้อมูลจากฟอร์ม
    $username = $_POST['username'];
    $email = $_POST['email'];
    $full_name = $_POST['full_name'];
    $password = $_POST['password_hash'];
    $confirm_password = $_POST['confirm_password'];

    // ตรวจสอบว่า username หรือ email มีในฐานข้อมูลแล้วหรือไม่
    $sql = "SELECT * FROM users WHERE username = ? OR email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // ถ้าพบชื่อผู้ใช้หรืออีเมลซ้ำ
        $error_message = "Username or Email already exists.";
    } elseif ($password !== $confirm_password) {
        // ถ้ารหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน
        $error_message = "Passwords do not match.";
    } else {
        // แฮชรหัสผ่าน
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        // เพิ่มข้อมูลผู้ใช้ใหม่
        $insert_sql = "INSERT INTO users (username, email, password_hash, full_name) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($insert_sql);
        $stmt->bind_param("ssss", $username, $email, $hashed_password, $full_name);

        if ($stmt->execute()) {
            // ถ้าบันทึกข้อมูลสำเร็จ
            $_SESSION['user_id'] = $conn->insert_id; // บันทึก ID ของผู้ใช้ใหม่ใน session
            $_SESSION['username'] = $username;
            header("Location: home.php"); // เปลี่ยนไปยังหน้าต่างๆ (เช่น หน้า welcome หรือ dashboard)
            exit();
        } else {
            // ถ้ามีข้อผิดพลาดในการเพิ่มข้อมูล
            $error_message = "Error: " . $stmt->error;
        }
    }
}

?>
<body>
    <div class="register-container">
        <i class="fas fa-music music-icon"></i>
        <h1 class="register-title">Join the Melody!</h1>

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
                <i class="fas fa-envelope"></i>
                <input type="email" class="input-field" name="email" placeholder="Email Address" required>
            </div>
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="text" class="input-field" name="full_name" placeholder="Fullname" required>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" class="input-field" name="password_hash" placeholder="Password" required>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" class="input-field" name="confirm_password" placeholder="Confirm Password" required>
            </div>
            <button type="submit" class="register-btn">Create Account</button>
            <div class="login-link">
                Already have an account? <a href="index.php">Login</a>
            </div>
        </form>
    </div>
</body>
</html>
