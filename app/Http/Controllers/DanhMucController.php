<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DanhMuc;

class DanhMucController extends Controller
{
    public function index()
    {
        $data = DanhMuc::all();
        return view('danhmuc.index', compact('data'));
    }

    public function create()
    {
        return view('danhmuc.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'ten_danh_muc' => 'required'
        ]);

        DanhMuc::create([
            'ten_danh_muc' => $request->ten_danh_muc
        ]);

        return redirect()->route('danhmuc.index')
                         ->with('success', 'Thêm danh mục thành công');
    }

    public function edit($id)
    {
        $dm = DanhMuc::findOrFail($id);
        return view('danhmuc.edit', compact('dm'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'ten_danh_muc' => 'required'
        ]);

        $dm = DanhMuc::findOrFail($id);
        $dm->update([
            'ten_danh_muc' => $request->ten_danh_muc
        ]);

        return redirect()->route('danhmuc.index')
                         ->with('success', 'Cập nhật thành công');
    }

    public function destroy($id)
    {
        $dm = DanhMuc::findOrFail($id);
        $dm->delete();

        return redirect()->route('danhmuc.index')
                         ->with('success', 'Xóa thành công');
    }
}