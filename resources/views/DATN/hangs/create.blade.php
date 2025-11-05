<div class="container">
    <h2>Thêm Hàng hóa mới</h2>
    <form action="{{ route('hangs.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Tên hàng</label>
            <input type="text" name="ten" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Giá</label>
            <input type="number" name="gia" class="form-control" step="0.01" required>
        </div>
        <div class="mb-3">
            <label>Số lượng</label>
            <input type="number" name="so_luong" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Thể loại</label>
            <select name="the_loai_id" class="form-select" required>
                @foreach($theloais as $tl)
                    <option value="{{ $tl->id }}">{{ $tl->ten }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Màu</label>
            <select name="mau_id" class="form-select" required>
                @foreach($maus as $m)
                    <option value="{{ $m->id }}">{{ $m->ten }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Kích cỡ</label>
            <select name="kich_co_id" class="form-select" required>
                @foreach($kichcos as $kc)
                    <option value="{{ $kc->id }}">{{ $kc->ten }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Hình ảnh</label>
            <input type="file" name="hinh_anh" class="form-control">
        </div>
        <div class="mb-3">
            <label>Mô tả</label>
            <textarea name="mo_ta" class="form-control"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Lưu</button>
    </form>
</div>