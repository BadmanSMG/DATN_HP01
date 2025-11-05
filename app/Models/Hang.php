<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hang extends Model
{
    use HasFactory;
    protected $fillable = [
        'ten', 'gia', 'so_luong', 'hinh_anh', 'mo_ta',
        'the_loai_id', 'mau_id', 'kich_co_id'
    ];
    // Quan hệ: 1 hàng thuộc về 1 the loai
    public function theLoai() {
        return $this->belongsTo(TheLoai::class, 'the_loai_id');
    }

    // Quan hệ: 1 hàng thuộc về 1 mau 
    public function mau() {
        return $this->belongsTo(Mau::class, 'mau_id');
    }

    
     // Quan hệ: 1 hàng thuộc về 1 kích cỡ
    
    public function kichCo() {
        return $this->belongsTo(KichCo::class, 'kich_co_id');
    }
}
