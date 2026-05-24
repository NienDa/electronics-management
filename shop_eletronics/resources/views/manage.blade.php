<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống Quản trị - Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <style>
        .sidebar {
            min-height: 100vh;
            box-shadow: 2px 0 5px rgba(0,0,0,0.05);
        }
        .nav-link {
            color: #bdc3c7;
            transition: all 0.2s;
        }
        .nav-link:hover, .nav-link.active {
            color: #fff !important;
            background-color: #565f52; 
            border-radius: 5px;
        }
    </style>
</head>
<body class="bg-light">

<div class="container-fluid">
    <div class="row">
        
        <div class="col-md-3 col-lg-2 px-0 bg-dark sidebar position-sticky top-0">
            <div class="p-3 text-center border-bottom border-secondary">
                <a href="/" class="text-decoration-none">
                    <h4 class="text-success fw-bold mb-0">MyStore</h4>
                </a>
                <small class="text-muted">Quyền: Administrator</small>
            </div>
            
            <ul class="nav flex-column p-3 gap-2">
                <li class="nav-item">
                    <a class="nav-link py-2 px-3" href="/products">
                        Quản lý Sản phẩm
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link py-2 px-3" href="/categories">
                        Quản lý Thể loại
                    </a>
                </li>
                <li class="nav-item mt-4 border-top border-secondary pt-3">
                    <a class="nav-link py-2 px-3 text-danger" href="/logout">
                        Đăng xuất
                    </a>
                </li>
            </ul>
        </div>

        <div class="col-md-9 col-lg-10 px-md-4 py-4">
            
            <div class="d-flex justify-content-between align-items-center pb-2 mb-4 border-bottom">
                <h1 class="h2 fw-bold text-dark">Bảng Điều Khiển Quản Trị</h1>
                <div class="text-secondary small">
                    Xin chào, <strong>Admin</strong> | <a href="/" class="text-decoration-none">Xem Trang chủ</a>
                </div>
            </div>



            <div class="row g-4">
                
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm rounded-3">
                        <div class="card-header bg-primary text-white py-3">
                            <h5 class="mb-0 fw-bold">Products</h5>
                        </div>
                        <div class="card-body d-flex flex-column justify-content-between">
                            <p class="text-muted">Cho phép quản lý toàn bộ kho hàng, thêm mới sản phẩm, cập nhật giá cả, thương hiệu, hình ảnh và trạng thái tồn kho.</p>
                            
                            
                            <a href="/products" class="btn btn-primary w-100 fw-bold">Vào Quản Lý Sản Phẩm →</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm rounded-3">
                        <div class="card-header bg-success text-white py-3">
                            <h5 class="mb-0 fw-bold">Categories</h5>
                        </div>
                        <div class="card-body d-flex flex-column justify-content-between">
                            <p class="text-muted">Quản lý các danh mục phân loại sản phẩm của hệ thống, giúp người dùng dễ dàng lọc và tìm kiếm hàng hóa ở Trang chủ.</p>
                            
                            <a href="/categories" class="btn btn-success w-100 fw-bold">Vào Quản Lý Thể Loại →</a>
                        </div>
                    </div>
                </div>

            </div> </div> </div>
</div>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>