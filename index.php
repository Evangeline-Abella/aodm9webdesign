<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'database.php';

// Connection Detector Fallback
if (!isset($conn)) {
    if (isset($connect)) { $conn = $connect; }
    elseif (isset($db)) { $conn = $db; }
    elseif (isset($link)) { $conn = $link; }
}

// Suriin kung sino ang naka-login
$is_logged_in = isset($_SESSION['user_id']);
$user_display_name = $is_logged_in ? $_SESSION['user_name'] : "Login";

// Awtomatikong kukuha ng profile picture kung meron sa database, kung wala ay gagamit ng default icon
$profile_img = "https://cdn-icons-png.flaticon.com/512/149/149071.png"; 
if ($is_logged_in && isset($conn)) {
    $user_id_clean = intval($_SESSION['user_id']);
    // Tinitiyak na hindi mag-eerror kahit Users o users ang pangalan ng table mo
    $table_check = $conn->query("SHOW TABLES LIKE 'Users'");
    $table_name = ($table_check && $table_check->num_rows > 0) ? "Users" : "users";
    
    $user_query = $conn->query("SELECT * FROM $table_name WHERE User_ID = $user_id_clean OR user_id = $user_id_clean LIMIT 1");
    if ($user_query && $user_query->num_rows > 0) {
        $user_data = $user_query->fetch_assoc();
        $db_img = $user_data['Profile_Picture'] ?? $user_data['profile_picture'] ?? $user_data['image'] ?? '';
        if (!empty($db_img)) {
            $profile_img = $db_img;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopee Philippines | Buy and Sell Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --shopee-orange: #ee4d2d;
            --shopee-dark-orange: #f05d40;
            --bg-gray: #f5f5f5;
        }

        body {
            background-color: var(--bg-gray);
            font-family: -apple-system, Helvetica Neue, Helvetica, Roboto, Arial, sans-serif;
            color: #222;
            overflow-x: hidden; 
        }

        /* HEADER & NAVBAR NAVIGATION */
        .shopee-header {
            background: linear-gradient(-180deg, #f53d2d, #f63);
            color: white;
            padding-bottom: 10px;
        }

        .top-navbar {
            font-size: 13px;
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            align-items: center;
        }

        .top-navbar a {
            color: white;
            text-decoration: none;
            margin-right: 15px;
        }

        .top-navbar a:hover {
            opacity: 0.8;
        }

        /* PROFILE AT DROPDOWN SYSTEM */
        .user-dropdown {
            position: relative;
            display: inline-flex;
            align-items: center;
            cursor: pointer;
            padding: 6px 10px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            transition: background 0.2s;
        }

        .user-dropdown:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .nav-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 8px;
            border: 2px solid rgba(255,255,255,0.8);
        }

        .profile-name-text {
            font-size: 14px;
        }

        .user-dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 115%;
            background-color: white;
            min-width: 200px;
            box-shadow: 0px 4px 16px rgba(0,0,0,0.2);
            z-index: 1000;
            border-radius: 4px;
        }

        .user-dropdown-menu.show-menu {
            display: block !important;
        }

        .user-dropdown-menu a {
            color: #333 !important;
            padding: 12px 18px;
            text-decoration: none;
            display: flex !important;
            align-items: center;
            font-size: 14px;
            text-align: left;
            border-bottom: 1px solid #f8f9fa;
        }

        .user-dropdown-menu a i {
            width: 25px;
            text-align: center;
            margin-right: 10px;
        }

        .user-dropdown-menu a:last-child {
            border-bottom: none;
        }

        .user-dropdown-menu a:hover {
            background-color: #f8f9fa;
            color: var(--shopee-orange) !important;
        }

        /* MAIN SEARCH ZONE */
        .main-header-search {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 0 5px 0;
            gap: 15px;
        }

        .shopee-logo {
            font-size: 32px;
            font-weight: 700;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .search-bar-container {
            flex-grow: 1;
            background: white;
            padding: 3px;
            border-radius: 2px;
        }

        .search-input-group {
            display: flex;
        }

        .search-input {
            border: none;
            width: 100%;
            padding: 8px 15px;
            font-size: 14px;
        }

        .search-input:focus {
            outline: none;
        }

        .search-btn {
            background-color: var(--shopee-orange);
            color: white;
            border: none;
            padding: 8px 25px;
            border-radius: 2px;
        }

        .cart-icon-btn {
            color: white;
            font-size: 26px;
            text-decoration: none;
            flex-shrink: 0;
        }

        /* CATEGORIES SECTION */
        .section-card {
            background: white;
            border-radius: 2px;
            margin-bottom: 20px;
            box-shadow: 0 1px 1px rgba(0,0,0,0.05);
            position: relative;
        }

        .section-header {
            padding: 15px 20px;
            border-bottom: 1px solid #f2f2f2;
            text-transform: uppercase;
            font-size: 16px;
            font-weight: 500;
            color: #888;
        }

        .category-grid-container {
            position: relative;
            padding: 0 5px;
        }

        .category-grid-2rows {
            display: grid;
            grid-template-rows: repeat(2, 130px);
            grid-auto-flow: column;
            grid-auto-columns: minmax(130px, 1fr);
            overflow-x: auto;
            scroll-behavior: smooth;
            justify-content: start;
            align-content: start;
            -webkit-overflow-scrolling: touch;
        }

        .category-grid-2rows::-webkit-scrollbar {
            display: none;
        }

        .category-cell {
            text-align: center;
            padding: 10px 5px;
            border-right: 1px solid #f5f5f5;
            border-bottom: 1px solid #f5f5f5;
            text-decoration: none;
            color: #333;
            font-size: 13px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: white;
            box-sizing: border-box;
            width: 100%;
        }

        .category-cell:hover {
            box-shadow: 0 0 10px rgba(0,0,0,0.08);
            color: var(--shopee-orange);
        }

        .category-icon-wrapper {
            font-size: 34px;
            margin-bottom: 8px;
            color: #555;
        }

        .carousel-next-btn {
            position: absolute;
            right: -15px;
            top: 50%;
            transform: translateY(-50%);
            width: 35px;
            height: 35px;
            background: white;
            border-radius: 50%;
            border: 1px solid #e0e0e0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            cursor: pointer;
            z-index: 10;
        }

        /* FLASH DEALS */
        .flash-deals-header {
            display: flex;
            align-items: center;
            padding: 15px 20px;
        }

        .flash-title-img {
            color: var(--shopee-orange);
            font-size: 22px;
            font-weight: 800;
            font-style: italic;
            text-transform: uppercase;
            letter-spacing: -1px;
            margin-right: 15px;
        }

        .countdown-timer {
            display: flex;
            gap: 5px;
        }

        .timer-box {
            background-color: #000;
            color: white;
            padding: 3px 6px;
            font-weight: bold;
            border-radius: 4px;
            font-size: 13px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(185px, 1fr));
            gap: 12px;
            padding: 15px;
        }

        .product-card {
            background: white;
            border: 1px solid transparent;
            text-decoration: none;
            color: #222;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        .product-card:hover {
            transform: translateY(-1px);
            border-color: var(--shopee-orange);
            box-shadow: 0 2px 12px rgba(0,0,0,0.1);
        }

        .product-img-placeholder {
            background-color: #f8f9fa;
            height: 180px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ccc;
            font-size: 45px;
        }

        .product-details {
            padding: 12px;
        }

        .product-title {
            font-size: 13px;
            line-height: 18px;
            height: 36px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            line-clamp: 2;
            -webkit-box-orient: vertical;
            margin-bottom: 8px;
        }

        .product-price-row {
            color: var(--shopee-orange);
            font-size: 16px;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .top-navbar {
                flex-direction: column;
                gap: 8px;
                text-align: center;
                padding: 8px 0;
            }
            
            .top-navbar div {
                display: flex;
                justify-content: center;
                flex-wrap: wrap;
                gap: 10px;
                width: 100%;
            }

            .top-navbar a {
                margin-right: 0 !important;
            }

            .main-header-search {
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
                padding: 10px 0;
            }

            .shopee-logo {
                justify-content: center;
                font-size: 28px;
            }

            .search-bar-container {
                width: 100%;
            }

            .cart-icon-btn {
                text-align: center;
                font-size: 24px;
                margin-top: 5px;
            }

            .product-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 8px;
                padding: 8px;
            }

            .product-img-placeholder {
                height: 140px;
                font-size: 35px;
            }

            .carousel-next-btn {
                display: none !important;
            }

            .user-dropdown-menu {
                right: 50%;
                transform: translateX(50%);
                width: 90vw;
            }
        }
    </style>
</head>
<body>

    <header class="shopee-header">
        <div class="container">
            <div class="top-navbar">
                <div>
                    <a href="#">Seller Centre</a>
                    <a href="#">Start Selling</a>
                    <a href="#">Download</a>
                    <a href="#">Follow us on <i class="fab fa-facebook"></i> <i class="fab fa-instagram"></i></a>
                </div>
                <div>
                    <a href="#"><i class="fas fa-bell"></i> Notifications</a>
                    <a href="#"><i class="fas fa-question-circle"></i> Help</a>
                    
                    <div class="user-dropdown" id="userMenuDropdown">
                        <img src="<?php echo $profile_img; ?>" class="nav-avatar" alt="Avatar">
                        <span class="fw-bold text-white profile-name-text me-1">
                            <?php echo htmlspecialchars($user_display_name); ?> <i class="fas fa-caret-down small ms-1"></i>
                        </span>
                        <?php if($is_logged_in): ?>
                            <div class="user-dropdown-menu" id="dropdownMenuBox">
                                <a href="profile.php"><i class="fas fa-user text-secondary"></i> My Account</a>
                                <a href="about_me.php"><i class="fas fa-user-circle text-info"></i> About Me</a>
                                <a href="education_contact.php"><i class="fas fa-graduation-cap text-primary"></i> Education & Contact</a>
                                <a href="resume.php"><i class="fas fa-file-alt text-warning"></i> Resume</a>
                                <a href="office_admin.php"><i class="fas fa-building text-danger"></i> Office Administration</a>
                                <a href="purchases.php"><i class="fas fa-shopping-basket text-success"></i> My Purchases</a>
                                <hr class="my-0">
                                <a href="logout.php" class="text-danger fw-bold"><i class="fas fa-sign-out-alt"></i> Log Out</a>
                            </div>
                        <?php else: ?>
                            <div class="user-dropdown-menu" id="dropdownMenuBox">
                                <a href="login.php" class="fw-bold text-center d-block text-primary">Log In</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="main-header-search">
                <a href="index.php" class="shopee-logo">
                    <i class="fas fa-shopping-bag"></i> Shopee
                </a>
                <div class="search-bar-container">
                    <form method="GET" action="index.php" class="search-input-group">
                        <input type="text" class="search-input" name="search" placeholder="Sign up and get 100% off on your first order">
                        <button type="submit" class="search-btn"><i class="fas fa-search"></i></button>
                    </form>
                </div>
                <a href="#" class="cart-icon-btn"><i class="fas fa-shopping-cart"></i></a>
            </div>
        </div>
    </header>

    <div class="container mt-4">
        
        <div class="section-card">
            <div class="section-header">Categories</div>
            <div class="category-grid-container">
                <div class="category-grid-2rows" id="categorySlider">
                    <a href="#" class="category-cell"><div class="category-icon-wrapper"><i class="fas fa-tshirt text-primary"></i></div>Men's Apparel</a>
                    <a href="#" class="category-cell"><div class="category-icon-wrapper"><i class="fas fa-female text-danger"></i></div>Women's Apparel</a>
                    <a href="#" class="category-cell"><div class="category-icon-wrapper"><i class="fas fa-mobile-alt text-success"></i></div>Mobiles & Gadgets</a>
                    <a href="#" class="category-cell"><div class="category-icon-wrapper"><i class="fas fa-laptop text-secondary"></i></div>Laptops & Computers</a>
                    <a href="#" class="category-cell"><div class="category-icon-wrapper"><i class="fas fa-plug text-warning"></i></div>Mobile Accessories</a>
                    <a href="#" class="category-cell"><div class="category-icon-wrapper"><i class="fas fa-camera text-info"></i></div>Cameras</a>
                    <a href="#" class="category-cell"><div class="category-icon-wrapper"><i class="fas fa-tv text-dark"></i></div>Home Entertainment</a>
                    <a href="#" class="category-cell"><div class="category-icon-wrapper"><i class="fas fa-blender text-danger"></i></div>Home Appliances</a>
                    <a href="#" class="category-cell"><div class="category-icon-wrapper"><i class="fas fa-baby text-primary"></i></div>Babies & Kids</a>
                    <a href="#" class="category-cell"><div class="category-icon-wrapper"><i class="fas fa-heartbeat text-danger"></i></div>Health & Personal Care</a>
                    <a href="#" class="category-cell"><div class="category-icon-wrapper"><i class="fas fa-couch text-warning"></i></div>Home & Living</a>
                    <a href="#" class="category-cell"><div class="category-icon-wrapper"><i class="fas fa-magic" style="color: purple;"></i></div>Makeup & Fragrances</a>
                    <a href="#" class="category-cell"><div class="category-icon-wrapper"><i class="fas fa-apple-alt text-success"></i></div>Groceries</a>
                    <a href="#" class="category-cell"><div class="category-icon-wrapper"><i class="fas fa-dumbbell text-dark"></i></div>Sports & Travel</a>
                    <a href="#" class="category-cell"><div class="category-icon-wrapper"><i class="fas fa-gamepad text-info"></i></div>Toys & Collectibles</a>
                    <a href="#" class="category-cell"><div class="category-icon-wrapper"><i class="fas fa-briefcase text-secondary"></i></div>Men's Bags & Acc</a>
                    <a href="#" class="category-cell"><div class="category-icon-wrapper"><i class="fas fa-shopping-bag text-danger"></i></div>Women's Bags</a>
                    <a href="#" class="category-cell"><div class="category-icon-wrapper"><i class="fas fa-shoe-prints text-warning"></i></div>Men's Shoes</a>
                </div>
                <div class="carousel-next-btn" onclick="document.getElementById('categorySlider').scrollLeft += 300;">
                    <i class="fas fa-chevron-right"></i>
                </div>
            </div>
        </div>

        <div class="section-card">
            <div class="flash-deals-header">
                <div class="flash-title-img"><i class="fas fa-bolt me-1"></i> Flash Deals</div>
                <div class="countdown-timer">
                    <div class="timer-box">03</div>
                    <div class="timer-box">21</div>
                    <div class="timer-box">26</div>
                </div>
            </div>
            <hr class="m-0">
            <div class="product-grid">
                <div class="product-card">
                    <div class="product-img-placeholder"><i class="fas fa-faucet-drip text-secondary"></i></div>
                    <div class="product-details">
                        <div class="product-title">REAIM Automatic Water Pump 600W Auto LED Pump</div>
                        <div class="product-price-row">₱2,063.00</div>
                    </div>
                </div>
                <div class="product-card">
                    <div class="product-img-placeholder"><i class="fas fa-microchip text-secondary"></i></div>
                    <div class="product-details">
                        <div class="product-title">{CARDA} For Nitro 5 AN515-51 Hard Drive Flex Cable</div>
                        <div class="product-price-row">₱106.00</div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <footer class="text-center py-4 text-muted small mt-5">
        &copy; 2026 Shopee Clone Project. All Rights Reserved.
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const userDropdownBtn = document.getElementById('userMenuDropdown');
            const dropdownMenuBox = document.getElementById('dropdownMenuBox');

            if (userDropdownBtn && dropdownMenuBox) {
                userDropdownBtn.addEventListener('click', function(event) {
                    event.stopPropagation();
                    dropdownMenuBox.classList.toggle('show-menu');
                });

                dropdownMenuBox.addEventListener('click', function(event) {
                    event.stopPropagation();
                });

                document.addEventListener('click', function() {
                    dropdownMenuBox.classList.remove('show-menu');
                });
            }
        });
    </script>
</body>
</html>