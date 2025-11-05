
<div class="container">
    <h2>Thêm Màu mới</h2>
    <form action="{{ route('maus.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Tên màu</label>
            <input type="text" name="ten" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Lưu</button>
    </form>
</div>

