<?php

namespace App\Http\Controllers;

use App\Models\TheLoai;
use Illuminate\Http\Request;

class TheLoaiController extends Controller
{
    /**
     * Hiển thị danh sách tất cả thể loại
     * GET /theloais
     */
    public function index()
    {
        $theloais = TheLoai::all();
        return view(' DATN.theloais.index', compact('theloais'));
    }

    /**
     * Hiển thị form thêm thể loại mới
     * GET /theloais/create
     */
    public function create()
    {
        return view(' DATN.theloais.create');
    }

    /**
     * Lưu thể loại mới vào database
     * POST /theloais
     */
    public function store(Request $request)
    {
        $request->validate([
            'ten' => 'required'
        ]);

        TheLoai::create($request->all());

        return redirect()->route('theloais.index');
    }

    /**
     * Hiển thị form sửa thể loại
     * GET /theloais/{id}/edit
     */
    public function edit(TheLoai $theloai)
    {
        return view(' DATN.theloais.edit', compact('theloai'));
    }

    /**
     * Cập nhật thông tin thể loại trong database
     * PUT /theloais/{id}
     */
    public function update(Request $request, TheLoai $theloai)
    {
        $request->validate([
            'ten' => 'required'
        ]);

        $theloai->update($request->all());
        return redirect()->route('theloais.index');
    }

    /**
     * Xóa thể loại khỏi database
     * DELETE /theloais/{id}
     */
    public function destroy(TheLoai $theloai)
    {
        $theloai->delete();
        return redirect()->route('theloais.index');
    }
}
