<?php

namespace App\Http\Controllers;

use App\Models\Mau;
use Illuminate\Http\Request;

class MauController extends Controller
{
    /**
     * Hiển thị danh sách tất cả màu
     * GET /maus
     */
    public function index()
    {
        $maus = Mau::all();
        return view(' DATN.maus.index', compact('maus'));
    }

    /**
     * Hiển thị form thêm màu mới
     * GET /maus/create
     */
    public function create()
    {
        return view(' DATN.maus.create');
    }

    /**
     * Lưu màu mới vào database
     * POST /maus
     */
    public function store(Request $request)
    {
        $request->validate([
            'ten' => 'required'
        ]);

        Mau::create($request->all());
        return redirect()->route('maus.index');
    }

    /**
     * Hiển thị form sửa màu
     * GET /maus/{id}/edit
     */
    public function edit(Mau $mau)
    {
        return view(' DATN.maus.edit', compact('mau'));
    }

    /**
     * Cập nhật thông tin màu trong database
     * PUT /maus/{id}
     */
    public function update(Request $request, Mau $mau)
    {
        $request->validate([
            'ten' => 'required'
        ]);

        $mau->update($request->all());
        return redirect()->route('maus.index');
    }

    /**
     * Xóa màu khỏi database
     * DELETE /maus/{id}
     */
    public function destroy(Mau $mau)
    {
        $mau->delete();
        return redirect()->route('maus.index');
    }
}
