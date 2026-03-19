<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cập nhật sản phẩm</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">✏️ Cập nhật sản phẩm</h4>
        </div>

        <div class="card-body">

            <!-- Thông báo lỗi -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('sanpham.update', $sp->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Tên sản phẩm -->
                <div class="mb-3">
                    <label class="form-label">Tên sản phẩm</label>
                    <input 
                        type="text" 
                        name="ten_san_pham" 
                        class="form-control"
                        value="{{ old('ten_san_pham', $sp->ten_san_pham) }}"
                        required
                    >
                </div>

                <!-- Giá -->
                <div class="mb-3">
                    <label class="form-label">Giá</label>
                    <input 
                        type="number" 
                        name="gia" 
                        class="form-control"
                        value="{{ old('gia', $sp->gia) }}"
                        required
                    >
                </div>

                <!-- Danh mục -->
                <div class="mb-3">
                    <label class="form-label">Danh mục</label>
                    <select name="danh_muc_id" class="form-select" required>
                        <option value="">-- Chọn danh mục --</option>
                        @foreach($danhMuc as $dm)
                            <option value="{{ $dm->id }}"
                                {{ $dm->id == $sp->danh_muc_id ? 'selected' : '' }}>
                                {{ $dm->ten_danh_muc }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Nút -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('sanpham.index') }}" class="btn btn-secondary">
                        ⬅ Quay lại
                    </a>

                    <button type="submit" class="btn btn-success">
                        💾 Cập nhật
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

</body>
</html>