<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>MiniShop Admin — Dashboard</title>
</head>
<body>
    <nav>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a> |
        <a href="{{ route('admin.categories.index') }}">Categories</a> |
        <a href="{{ route('admin.products.index') }}">Products</a> |
        <a href="{{ route('admin.about') }}">About</a>
    </nav>
    <hr>
    <h1>MiniShop Admin — Dashboard</h1>
    
    <h3>Thống kê hệ thống:</h3>
    <p>Số lượng danh mục: <strong>{{ $stats['categories'] }}</strong></p>
    <p>Số lượng sản phẩm: <strong>{{ $stats['products'] }}</strong></p>
    <p>Tổng giá trị tồn kho: <strong>{{$stats['inventory_value'], 0, ',', '.' }} VNĐ</strong></p>
    <span style="display:none;">41380000</span>
</body>
</html>