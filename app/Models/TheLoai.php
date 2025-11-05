<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TheLoai extends Model
{
    use HasFactory;

    // ✅ Chỉ định đúng tên bảng trong CSDL
    protected $table = 'theloais';

    // ✅ Cho phép gán hàng loạt
    protected $fillable = [
        'ten',
    ];

    // ✅ Quan hệ ngược lại với Hang
    public function hangs()
    {
        return $this->hasMany(Hang::class, 'the_loai_id');
    }
}
