@extends('layouts.app')

@section('content')
<h2>Danh sách sản phẩm</h2>

<a href="{{ route('sanpham.create') }}" class="btn btn-primary mb-3">Thêm</a>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Tên</th>
        <th>Giá</th>
        <th>Danh mục</th>
        <th>Action</th>
    </tr>

    @foreach($data as $sp)
    <tr>
        <td>{{ $sp->id }}</td>
        <td>{{ $sp->ten_san_pham }}</td>
        <td>{{ number_format($sp->gia) }}</td>
       <td>{{ optional($sp->danhmuc)->ten_danh_muc ?? 'Không có danh mục' }}</td>
        
        <td>
            <a href="{{ route('sanpham.edit',$sp->id) }}" class="btn btn-warning">Sửa</a>

            <form action="{{ route('sanpham.destroy',$sp->id) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button class="btn btn-danger">Xóa</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection