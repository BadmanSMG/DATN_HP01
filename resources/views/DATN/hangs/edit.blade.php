<div class="container">
    <h2>Sửa Hàng hóa</h2>
    <form action="{{ route('hangs.update', $hang->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Tên hàng</label>
            <input type="text" name="ten" class="form-control" value="{{ $hang->ten }}" required>
        </div>
        <div class="mb-3">
            <label>Giá</label>
            <input type="number" name="gia" class="form-control" step="0.01" value="{{ $hang->gia }}" required>
        </div>
        <div class="mb-3">
            <label>Số lượng</label>
            <input type="number" name="so_luong" class="form-control" value="{{ $hang->so_luong }}" required>
        </div>
        <div class="mb-3">
            <label>Thể loại</label>
            <select name="the_loai_id" class="form-select" required>
                @foreach($theloais as $tl)
                    <option value="{{ $tl->id }}" @if($hang->the_loai_id==$tl->id) selected @endif>{{ $tl->ten }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Màu</label>
            <select name="mau_id" class="form-select" required>
                @foreach($maus as $m)
                    <option value="{{ $m->id }}" @if($hang->mau_id==$m->id) selected @endif>{{ $m->ten }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Kích cỡ</label>
            <select name="kich_co_id" class="form-select" required>
                @foreach($kichcos as $kc)
                    <option value="{{ $kc->id }}" @if($hang->kich_co_id==$kc->id) selected @endif>{{ $kc->ten }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Hình ảnh</label>
            <input type="file" name="hinh_anh" class="form-control">
            @if($hang->hinh_anh)
                <img src="{{ asset('storage/'.$hang->hinh_anh) }}" width="50" class="mt-2">
            @endif
        </div>
        <div class="mb-3">
            <label>Mô tả</label>
            <textarea name="mo_ta" class="form-control">{{ $hang->mo_ta }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
    </form>
</div>