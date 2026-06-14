<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'database.php';

// FIX 1: CONNECTION DETECTOR FALLBACK - Tinitiyak na gagana ang database instance kahit iba ang variable name nito sa database.php
if (!isset($conn)) {
    if (isset($connect)) { $conn = $connect; }
    elseif (isset($db)) { $conn = $db; }
    elseif (isset($link)) { $conn = $link; }
}

$error_message = "";

if (isset($_POST['login_submit'])) {
    $email_input = $conn->real_escape_string($_POST['email']);
    $password_input = $_POST['password'];

    // FIX 2: DYNAMIC TABLE NAME RESOLVER - Inaalam kung "Users" o "users" ang table name mo sa MySQL server
    $table_check = $conn->query("SHOW TABLES LIKE 'Users'");
    $table_name = ($table_check && $table_check->num_rows > 0) ? "Users" : "users";

    $query = "SELECT * FROM $table_name WHERE Email = '$email_input' OR email = '$email_input'";
    $result = $conn->query($query);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // FIX 3: CASE INSENSITIVE COLUMN RESOLVER - Kinukuha ang password field kahit 'Password' o 'password' ang spelling
        $db_password = $user['Password'] ?? $user['password'] ?? '';
        
        if ($password_input === $db_password) {
            // FIX 4: MULTI-CASE SESSION KEY INJECTOR - Sine-save ang data gamit ang parehong format para basang-basa ng profile.php
            $fetched_id = $user['User_ID'] ?? $user['user_id'] ?? $user['id'] ?? 1;
            $fetched_name = $user['Full_Name'] ?? $user['full_name'] ?? $user['username'] ?? 'User';

            $_SESSION['user_id'] = intval($fetched_id);
            $_SESSION['user_name'] = $fetched_name;
            
            header("Location: index.php");
            exit();
        } else {
            $error_message = "Maling password! Subukang muli.";
        }
    } else {
        $error_message = "Hindi mahanap ang email na iyan.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopee Philippines - Log In</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --shopee-orange: #ee4d2d; }
        body { background-color: #f5f5f5; font-family: -apple-system, sans-serif; min-height: 100vh; display: flex; flex-direction: column; }
        .login-header { background: white; padding: 20px 0; border-bottom: 1px solid #e0e0e0; }
        .brand-logo { color: var(--shopee-orange); font-size: 28px; font-weight: bold; text-decoration: none; }
        .page-title { font-size: 20px; color: #222; margin-left: 15px; padding-left: 15px; border-left: 1px solid #ccc; }
        .login-main { background: linear-gradient(135deg, #ff5722, #ee4d2d); flex-grow: 1; display: flex; align-items: center; padding: 40px 0; }
        .promo-container { color: white; text-align: center; }
        .promo-title { font-size: 56px; font-weight: 800; }
        .promo-badge { background-color: #00bfa5; color: white; padding: 6px 15px; font-weight: bold; border-radius: 4px; }
        .login-card { background: white; padding: 30px; border-radius: 4px; box-shadow: 0 3px 10px rgba(0,0,0,0.1); width: 100%; max-width: 400px; margin-left: auto; }
        .btn-shopee-submit { background-color: var(--shopee-orange); color: white; width: 100%; border: none; padding: 10px; text-transform: uppercase; }
        .btn-shopee-submit:hover { background-color: #f05d40; }
        .divider { display: flex; align-items: center; text-align: center; color: #ccc; margin: 20px 0; font-size: 12px; }
        .divider::before, .divider::after { content: ''; flex: 1; border-bottom: 1px solid #e0e0e0; margin: 0 10px; }
        .social-btn { border: 1px solid #e0e0e0; padding: 8px; font-size: 14px; display: flex; align-items: center; justify-content: center; gap: 8px; background: white; width: 48%; color: #555; }
    </style>
</head>
<body>
    <header class="login-header shadow-sm">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <a href="index.php" class="brand-logo"><i class="fas fa-shopping-bag me-2"></i>Shopee</a>
                <span class="page-title">Log In</span>
            </div>
        </div>
    </header>
    <main class="login-main">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 d-none d-lg-block promo-container">
                    <div class="promo-title">6.6 - 7.7</div>
                    <h3 class="fw-bold text-white mb-3">SHOPEE ALL-OUT MEGA CAR PANALO</h3>
                    <div class="promo-badge mb-2">70% OFF BACK TO SCHOOL DEALS</div>
                </div>
                <div class="col-lg-5 col-md-8 mx-auto">
                    <div class="login-card">
                        <h5 class="mb-4">Log In</h5>
                        <?php if(!empty($error_message)): ?>
                            <div class="alert alert-danger py-2 small"><?php echo $error_message; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="login.php">
                            <div class="mb-3">
                                <input type="text" class="form-control py-2" name="email" placeholder="Email/Phone Number/Username" required>
                            </div>
                            <div class="mb-3">
                                <input type="password" class="form-control py-2" name="password" placeholder="Password" required>
                            </div>
                            <button type="submit" name="login_submit" class="btn btn-shopee-submit">Log In</button>
                        </form>
                        
                        <div class="divider">OR</div>
                        <div class="d-flex justify-content-between">
                            <button class="social-btn"><i class="fab fa-facebook text-primary"></i> Facebook</button>
                            <button class="social-btn"><i class="fab fa-google text-danger"></i> Google</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>