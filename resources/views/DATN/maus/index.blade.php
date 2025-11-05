
<div class="container">
    <h2>Danh sách Màu</h2>
    <a href="{{ route('maus.create') }}" class="btn btn-success mb-2">Thêm Màu mới</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên màu</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($maus as $mau)
            <tr>
                <td>{{ $mau->id }}</td>
                <td>{{ $mau->ten }}</td>
                <td>
                    <a href="{{ route('maus.edit', $mau->id) }}" class="btn btn-primary btn-sm">Sửa</a>
                    <form action="{{ route('maus.destroy', $mau->id) }}" method="POST" style="display:inline-block">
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

