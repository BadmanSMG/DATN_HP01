<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mau extends Model
{
    use HasFactory;

    // ✅ Chỉ định đúng tên bảng
    protected $table = 'maus';

    // ✅ Cho phép gán dữ liệu hàng loạt
    protected $fillable = [
        'ten'
    ];

    // ✅ Quan hệ ngược lại với Hang
    public function hangs()
    {
        return $this->hasMany(Hang::class, 'mau_id');
    }
}
