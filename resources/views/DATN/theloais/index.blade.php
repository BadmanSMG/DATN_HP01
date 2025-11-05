
<div class="container">
    <h2>Danh sách Thể loại</h2>
    <a href="{{ route('theloais.create') }}" class="btn btn-success mb-2">Thêm Thể loại mới</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên thể loại</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($theloais as $theloai)
            <tr>
                <td>{{ $theloai->id }}</td>
                <td>{{ $theloai->ten }}</td>
                <td>
                    <a href="{{ route('theloais.edit', $theloai->id) }}" class="btn btn-primary btn-sm">Sửa</a>
                    <form action="{{ route('theloais.destroy', $theloai->id) }}" method="POST" style="display:inline-block">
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
