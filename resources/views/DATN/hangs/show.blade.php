<div class="container">
    
    <form action="{{ route('hangs.show' , $hang) }}" method="GET" enctype="multipart/form-data">
        @csrf
        <div class="container">
    <h2>Chi tiết sản phẩm</h2>
    <form>
        <div class="mb-3">
            <label>Tên hàng</label>
            <input type="text" name="ten" class="form-control" value="{{ $hang->ten }}" disabled>
        </div>

        <div class="mb-3">
            <label>Giá</label>
            <input type="number" name="gia" class="form-control" value="{{ $hang->gia }}" disabled>
        </div>

        <div class="mb-3">
            <label>Số lượng</label>
            <input type="number" name="so_luong" class="form-control" value="{{ $hang->so_luong }}" disabled>
        </div>

        <div class="mb-3">
            <label>Thể loại</label>
            <select name="the_loai_id" class="form-select" disabled>
                <option>{{ $hang->theloai->ten }}</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Màu</label>
            <select name="mau_id" class="form-select" disabled>
                <option>{{ $hang->mau->ten }}</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Kích cỡ</label>
            <select name="kich_co_id" class="form-select" disabled>
                <option>{{ $hang->kichco->ten }}</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Hình ảnh</label><br>
            @if($hang->hinh_anh)
                <img src="{{ asset('storage/'.$hang->hinh_anh) }}" width="150" alt="Ảnh sản phẩm">
            @else
                <p>Không có hình ảnh</p>
            @endif
        </div>

        <div class="mb-3">
            <label>Mô tả</label>
            <textarea name="mo_ta" class="form-control" disabled>{{ $hang->mo_ta }}</textarea>
        </div>

        <a href="{{ route('hangs.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
