
<div class="container">
    <h2>Sửa Thể loại</h2>
    <form action="{{ route('theloais.update', $theloai->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Tên thể loại</label>
            <input type="text" name="ten" class="form-control" value="{{ $theloai->ten }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
    </form>
</div>

