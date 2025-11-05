


<div class="container">
    <h2>Danh sách Hàng hóa</h2>
    <a href="{{ route('hangs.create') }}" class="btn btn-success mb-2">Thêm Hàng mới</a>
   
    {{-- <a href="{{ route('hangs.show') }}" class="btn btn-success mb-2">xem hang</a> --}}
     @foreach($hangs as $hang)
    <a href="{{ route('hangs.show', $hang->id) }}" class="btn btn-info">Xem</a>
@endforeach

   

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Thể loại</th>
                <th>Màu</th>
                <th>Kích cỡ</th>
                <th>Hình ảnh</th>
                <th>Mô tả</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($hangs as $hang)
            <tr>
                <td>{{ $hang->id }}</td>
                <td>{{ $hang->ten }}</td>
                <td>{{ $hang->gia }}</td>
                <td>{{ $hang->so_luong }}</td>
                <td>{{ $hang->theLoai->ten }}</td>
                <td>{{ $hang->mau->ten }}</td>

                <td>{{ $hang->kichCo->ten }}</td>
                <td>
                    @if($hang->hinh_anh)
                        <img src="{{ asset('storage/'.$hang->hinh_anh) }}" width="50">
                    @endif
                </td>
                <td>{{ $hang->mo_ta }}</td>
                <td>
                    <a href="{{ route('hangs.edit', $hang->id) }}" class="btn btn-primary btn-sm">Sửa</a>
                    <form action="{{ route('hangs.destroy', $hang->id) }}" method="POST" style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Bạn có chắc muốn xóa?')" class="btn btn-danger btn-sm">Xóa</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

