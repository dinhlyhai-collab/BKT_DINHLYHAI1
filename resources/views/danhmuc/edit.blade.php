@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h2>✏️ Sửa danh mục</h2>

    <form action="{{ route('danhmuc.update', $dm->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Tên danh mục</label>
            <input type="text" name="ten_danh_muc" 
                   value="{{ $dm->ten_danh_muc }}" 
                   class="form-control">
        </div>

        <button class="btn btn-primary">Cập nhật</button>
        <a href="{{ route('danhmuc.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>

</div>
@endsection