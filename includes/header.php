<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopee Clone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --shopee-orange: #ee4d2d; --shopee-gray: #f5f5f5; }
        .bg-shopee { background-color: var(--shopee-orange) !important; }
        .text-shopee { color: var(--shopee-orange) !important; }
        .btn-shopee { background-color: var(--shopee-orange); color: white; border: none; }
        .btn-shopee:hover { background-color: #d73c1f; color: white; }
        body { background-color: #f5f5f5; font-family: -apple-system, sans-serif; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-shopee sticky-top py-2 shadow-sm">
    <div class="container d-flex align-items-center">
        <a class="navbar-brand fw-bold fs-4 m-0" href="index.php">Shopee</a>
        <div class="flex-grow-1 mx-3">
            <div class="input-group input-group-sm">
                <input type="text" class="form-control border-0" placeholder="Hanap ka ng Nivea Lotion o HIV Test...">
                <button class="btn btn-light text-muted" type="button"><i class="fas fa-search"></i></button>
            </div>
        </div>
        <div>
            <a href="cart.php" class="text-white fs-4 position-relative">
                <i class="fas fa-shopping-cart"></i>
            </a>
        </div>
    </div>
</nav>