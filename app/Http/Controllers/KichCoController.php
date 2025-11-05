<?php

namespace App\Http\Controllers;

use App\Models\KichCo;
use Illuminate\Http\Request;

class KichCoController extends Controller
{
    /**
     * Hiển thị danh sách tất cả kích cỡ
     * GET /kichcos
     */
    public function index()
    {
        $kichcos = KichCo::all();
        return view(' DATN.kichcos.index', compact('kichcos'));
    }

    /**
     * Hiển thị form thêm kích cỡ mới
     * GET /kichcos/create
     */
    public function create()
    {
        return view(' DATN.kichcos.create');
    }

    /**
     * Lưu kích cỡ mới vào database
     * POST /kichcos
     */
    public function store(Request $request)
    {
        $request->validate([
            'ten' => 'required'
        ]);

        KichCo::create($request->all());
        return redirect()->route('kichcos.index');
    }

    /**
     * Hiển thị form sửa kích cỡ
     * GET /kichcos/{id}/edit
     */
    public function edit(KichCo $kichco)
    {
        return view(' DATN.kichcos.edit', compact('kichco'));
    }

    /**
     * Cập nhật thông tin kích cỡ trong database
     * PUT /kichcos/{id}
     */
    public function update(Request $request, KichCo $kichco)
    {
        $request->validate([
            'ten' => 'required'
        ]);

        $kichco->update($request->all());
        return redirect()->route('kichcos.index');
    }

    /**
     * Xóa kích cỡ khỏi database
     * DELETE /kichcos/{id}
     */
    public function destroy(KichCo $kichco)
    {
        $kichco->delete();
        return redirect()->route('kichcos.index');
    }
}
