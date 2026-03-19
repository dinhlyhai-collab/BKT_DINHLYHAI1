@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h2 class="mb-3">📂 Danh sách danh mục</h2>

    <a href="{{ route('danhmuc.create') }}" class="btn btn-primary mb-3">
        + Thêm danh mục
    </a>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Tên danh mục</th>
                        <th width="200">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($data as $dm)
                        <tr>
                            <td>{{ $dm->id }}</td>
                            <td class="text-start">{{ $dm->ten_danh_muc }}</td>
                            <td>
                                <a href="{{ route('danhmuc.edit', $dm->id) }}" 
                                   class="btn btn-warning btn-sm">
                                    ✏️ Sửa
                                </a>

                                <form action="{{ route('danhmuc.destroy', $dm->id) }}" 
                                      method="POST" 
                                      style="display:inline;">
                                    @csrf
                                    @method('DELETE')

                                    <button onclick="return confirm('Xóa danh mục này?')" 
                                            class="btn btn-danger btn-sm">
                                        🗑 Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">⚠️ Chưa có danh mục nào</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection