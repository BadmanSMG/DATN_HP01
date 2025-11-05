  
<div class="container">
    <h2>Danh sách Kích cỡ</h2>
    <a href="{{ route('kichcos.create') }}" class="btn btn-success mb-2">Thêm Kích cỡ mới</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên kích cỡ</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kichcos as $kc)
            <tr>
                <td>{{ $kc->id }}</td>
                <td>{{ $kc->ten }}</td>
                <td>
                    <a href="{{ route('kichcos.edit', $kc->id) }}" class="btn btn-primary btn-sm">Sửa</a>
                    <form action="{{ route('kichcos.destroy', $kc->id) }}" method="POST" style="display:inline-block">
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

