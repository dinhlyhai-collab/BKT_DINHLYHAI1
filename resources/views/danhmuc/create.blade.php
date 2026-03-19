@extends('layouts.app')

@section('content')
<h2>Thêm danh mục</h2>

<form action="{{ route('danhmuc.store') }}" method="POST">
    @csrf

    <label>Tên danh mục:</label>
    <input type="text" name="ten_danh_muc" class="form-control">

    <button type="submit" class="btn btn-primary mt-2">Thêm</button>
</form>
@endsection