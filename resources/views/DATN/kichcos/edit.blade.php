<div class="container">
    <h2>Sửa Kích cỡ</h2>
    <form action="{{ route('kichcos.update', $kc->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Tên kích cỡ</label>
            <input type="text" name="ten" class="form-control" value="{{ $kc->ten }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
    </form>
</div>