<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 500px; border-radius: 20px;">
        <div class="card-body p-5">
            <h3 class="fw-bold mb-4">Edit Data Buku</h3>
            <form action="{{ route('books-management.update', $book->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-bold">Judul Buku</label>
                    <input type="text" name="judul" class="form-control" value="{{ $book->judul }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Penulis</label>
                    <input type="text" name="penulis" class="form-control" value="{{ $book->penulis }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Stok</label>
                    <input type="number" name="stok" class="form-control" value="{{ $book->stok }}" required>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-warning fw-bold">Update Data</button>
                    <a href="{{ route('admin.books.index') }}" class="btn btn-light">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>