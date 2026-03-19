@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0"> Thêm sản phẩm</h4>
        </div>

        <div class="card-body">

            {{-- ✅ Hiển thị lỗi --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('sanpham.store') }}" method="POST">
                @csrf

                <!-- Tên sản phẩm -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Tên sản phẩm</label>
                    <input 
                        type="text" 
                        name="ten_san_pham" 
                        class="form-control @error('ten_san_pham') is-invalid @enderror"
                        placeholder="Nhập tên sản phẩm"
                        value="{{ old('ten_san_pham') }}"
                        required
                    >
                </div>

                <!-- Danh mục -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Danh mục</label>
                    <select 
                        name="danh_muc_id" 
                        class="form-select @error('danh_muc_id') is-invalid @enderror"
                        required
                    >
                        <option value="">-- Chọn danh mục --</option>
                        @foreach($danhMuc as $dm)
                            <option value="{{ $dm->id }}" 
                                {{ old('danh_muc_id') == $dm->id ? 'selected' : '' }}>
                                {{ $dm->ten_danh_muc }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Giá -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Giá</label>
                    <input 
                        type="number" 
                        name="gia" 
                        class="form-control @error('gia') is-invalid @enderror"
                        placeholder="Nhập giá sản phẩm"
                        value="{{ old('gia') }}"
                        required
                    >
                </div>

                <!-- Nút -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('sanpham.index') }}" class="btn btn-secondary">
                        ⬅ Quay lại
                    </a>
                    <button type="submit" class="btn btn-success">
                        💾 Lưu sản phẩm
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection