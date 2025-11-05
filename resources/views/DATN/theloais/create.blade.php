
<div class="container">
    <h2>Thêm Thể loại mới</h2>
    <form action="{{ route('theloais.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Tên thể loại</label>
            <input type="text" name="ten" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Lưu</button>
    </form>
</div>
