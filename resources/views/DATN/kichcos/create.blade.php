
<div class="container">
    <h2>Thêm Kích cỡ mới</h2>
    <form action="{{ route('kichcos.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Tên kích cỡ</label>
            <input type="text" name="ten" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Lưu</button>
    </form>
</div>

