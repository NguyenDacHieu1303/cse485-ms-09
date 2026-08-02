<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>MiniShop Admin — About</title>
</head>
<body>
    <nav>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a> |
        <a href="{{ route('admin.categories.index') }}">Categories</a> |
        <a href="{{ route('admin.products.index') }}">Products</a> |
        <a href="{{ route('admin.about') }}">About</a>
    </nav>
    <hr>
    <h1>MiniShop Admin — About</h1>
    <p>MiniShop là hệ thống quản lý bán lẻ cơ bản được xây dựng trên nền tảng Laravel. Trong các giai đoạn tiếp theo (kéo dài đến Phiếu 12), hệ thống sẽ hoàn thiện các chức năng CRUD, kết nối Migration/Seeder cho cơ sở dữ liệu và chia tách giao diện Layout bằng Blade Template. Mục tiêu là tạo ra một công cụ quản lý kho hàng và danh mục sản phẩm đơn giản, hiệu quả.</p>
</body>
</html>