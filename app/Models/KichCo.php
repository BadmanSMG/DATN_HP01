<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KichCo extends Model
{
    use HasFactory;

    // ✅ Chỉ định đúng tên bảng
    protected $table = 'kichcos';

    // ✅ Cho phép gán hàng loạt
    protected $fillable = [
        'ten'
    ];

    // ✅ Quan hệ ngược lại với Hang
    public function hangs()
    {
        return $this->hasMany(Hang::class, 'kich_co_id');
    }
}
