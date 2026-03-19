<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SanPham;
use App\Models\DanhMuc;

class SanPhamController extends Controller
{
    public function index()
    {
        $data = SanPham::with('danhMuc')->get();
        return view('sanpham.index', compact('data'));
    }

    public function create()
    {
        $danhMuc = DanhMuc::all();
        return view('sanpham.create', compact('danhMuc'));
    }

    public function store(Request $request)
    {
        // ✅ Validate
        $request->validate([
            'ten_san_pham' => 'required',
            'gia' => 'required|numeric',
            'danh_muc_id' => 'required'
        ]);

        // ✅ Thêm dữ liệu vào DB
        SanPham::create([
            'ten_san_pham' => $request->ten_san_pham,
            'gia' => $request->gia,
            'danh_muc_id' => $request->danh_muc_id,
        ]);

        // ✅ Redirect sau khi thêm
        return redirect()->route('sanpham.index')
                         ->with('success', 'Thêm sản phẩm thành công!');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $sp = SanPham::find($id);
        $danhMuc = DanhMuc::all();
        return view('sanpham.edit', compact('sp','danhMuc'));
    }

    public function update(Request $request, $id)
    {
        // ✅ Validate (nên thêm)
        $request->validate([
            'ten_san_pham' => 'required',
            'gia' => 'required|numeric',
            'danh_muc_id' => 'required'
        ]);

        $sp = SanPham::find($id);

        $sp->update([
            'ten_san_pham' => $request->ten_san_pham,
            'gia' => $request->gia,
            'danh_muc_id' => $request->danh_muc_id,
        ]);

        return redirect()->route('sanpham.index')
                         ->with('success', 'Cập nhật thành công!');
    }

    public function destroy($id)
    {
        SanPham::destroy($id);
        return redirect()->back()
                         ->with('success', 'Xóa thành công!');
    }
}