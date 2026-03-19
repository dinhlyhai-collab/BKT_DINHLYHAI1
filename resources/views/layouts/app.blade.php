<!DOCTYPE html>
<html>
<head>
    <title>Quản lý sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- HEADER -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">BKT Dinh Ly Hai</span>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">

        <!-- MENU LEFT -->
        <div class="col-2 bg-light min-vh-100 p-3">
            <h5>Menu</h5>
            <ul class="nav flex-column">
                <li><a href="/sanpham" class="nav-link">Sản phẩm</a></li>
                <li><a href="/danhmuc" class="nav-link">Danh mục</a></li>
            </ul>
        </div>

        <!-- CONTENT -->
        <div class="col-10 p-4">
            @yield('content')
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center p-2">
    © 2026 Laravel Demo
</footer>

</body>
</html>