<?php

namespace App\Http\Controllers;

use App\Models\Hang;
use Illuminate\Http\Request;
use App\Models\KichCo;
use App\Models\Mau;
use App\Models\TheLoai;


class HangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $hangs = Hang::all();
         return view('DATN.hangs.index', compact('hangs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $theloais = TheLoai::all();
        $maus = Mau::all();
        $kichcos = KichCo::all();
        return view('DATN.hangs.create', compact('theloais', 'maus', 'kichcos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'ten' => 'required',
            'gia' => 'required|numeric',
            'so_luong' => 'required|integer',
            'the_loai_id' => 'required',
            'mau_id' => 'required',
            
            'kich_co_id' => 'required',
        ]);

        // Tạo hàng mới
        Hang::create($request->all());

        // Chuyển hướng về danh sách hàng
        return redirect()->route('hangs.index');    
    }

    /**
     * Display the specified resource.
     */
    public function show(Hang $hang)
    {
      

        return view('DATN.hangs.show', compact('hang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Hang $hang)
    {
        $theloais = TheLoai::all(); $maus = Mau::all(); $kichcos = KichCo::all();
         return view(' DATN.hangs.edit', compact('hang', 'theloais', 'maus', 'kichcos'));}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Hang $hang)
    {
      $hang->update($request->all()); 
      return redirect()->route('hangs.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Hang $hang)
    {
       $hang->delete(); return redirect()->route('hangs.index'); }
    }

