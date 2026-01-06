<?php
require_once 'config/db.php';
include 'includes/header.php';
if (isset($_GET['id'])) {
    $id = $_GET['id'];
} else {
    header("location:index.php");
}
$sql = "SELECT * FROM products WHERE id=:id";
$stmt = $conn->prepare($sql);
$stmt->execute(['id' => $id]);

$products = $stmt->fetch();
if (!$products) {
    echo "san pham khong ton tai !";
    exit();
}
?>


<div class="container mt-5">
    <div class="row">
        <!-- Cột trái: Ảnh -->
        <div class="col-md-6">
            <img src="<?php echo  $products['thumbnail']  ?>" class="w-100">
        </div>

        <!-- Cột phải: Thông tin -->
        <div class="col-md-6">
            <h2><?php echo $products['title'] ?></h2>
            <p class="text-danger fs-4 fw-bold">
                <?php echo number_format($products['price']); ?> đ
            </p>
            <p><?php echo $products['description'] // Mô tả
                ?></p>

            <!-- Nút mua hàng -->
            <a href="cart.php?add=<?php echo $products['id'] ?>" class="btn btn-primary">
                Thêm vào giỏ
            </a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>