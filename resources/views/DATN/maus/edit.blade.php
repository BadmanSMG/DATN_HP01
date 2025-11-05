
<div class="container">
    <h2>Sửa Màu</h2>
    <form action="{{ route('maus.update', $mau->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Tên màu</label>
            <input type="text" name="ten" class="form-control" value="{{ $mau->ten }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
    </form>
</div>

