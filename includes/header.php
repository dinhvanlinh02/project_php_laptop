<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laptop World - Công nghệ đỉnh cao</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- TOP BAR (Optional) -->
    <div class="bg-primary text-white py-1 text-center small fw-bold">
        <i class="fa-solid fa-bolt"></i> Siêu sale tháng 5 - Giảm giá tới 50% tất cả Laptop!
    </div>

    <!-- MAIN NAVBAR -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand text-primary" href="index.php">
                <i class="fa-solid fa-laptop-code"></i> LAPTOP<span class="text-dark">WORLD</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 mx-auto">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">MacBook</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Gaming</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Văn phòng</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Phụ kiện</a></li>
                </ul>

                <div class="d-flex align-items-center gap-3">
                    <!-- Search -->
                    <div class="input-group d-none d-lg-flex" style="width: 250px;">
                        <input type="text" class="form-control border-end-0 rounded-start-pill" placeholder="Tìm kiếm...">
                        <button class="btn border border-start-0 bg-white rounded-end-pill" type="button">
                            <i class="fa-solid fa-magnifying-glass text-muted"></i>
                        </button>
                    </div>

                    <!-- Cart -->
                    <a href="cart.php" class="btn btn-outline-dark border-0 position-relative">
                        <i class="fa-solid fa-cart-shopping fa-xl"></i>
                        <span class="position-absolute top-0 start-75 translate-middle badge rounded-pill bg-danger">
                            2
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </nav>