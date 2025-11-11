<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<h2>Edit Buku</h2>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger">
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<?php if (isset($book) && !empty($book)): ?>
    <form method="POST" action="<?= base_url('/books/update/' . $book['id']) ?>">
        <?= csrf_field() ?>
        
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Judul *</label>
                    <input type="text" class="form-control" name="judul" 
                           value="<?= old('judul', $book['judul'] ?? '') ?>" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Pengarang *</label>
                    <input type="text" class="form-control" name="pengarang" 
                           value="<?= old('pengarang', $book['pengarang'] ?? '') ?>" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Penerbit *</label>
                    <input type="text" class="form-control" name="penerbit" 
                           value="<?= old('penerbit', $book['penerbit'] ?? '') ?>" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Tahun Terbit *</label>
                    <input type="number" class="form-control" name="tahun_terbit" 
                           min="1900" max="<?= date('Y') ?>" 
                           value="<?= old('tahun_terbit', $book['tahun_terbit'] ?? '') ?>" required>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Jumlah Halaman *</label>
                    <input type="number" class="form-control" name="jumlah_halaman" 
                           min="1" value="<?= old('jumlah_halaman', $book['jumlah_halaman'] ?? '') ?>" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Kategori *</label>
                    <select class="form-control" name="kategori" required>
                        <option value="">Pilih Kategori</option>
                        <option value="Fiksi" <?= old('kategori', $book['kategori'] ?? '') === 'Fiksi' ? 'selected' : '' ?>>Fiksi</option>
                        <option value="Non-Fiksi" <?= old('kategori', $book['kategori'] ?? '') === 'Non-Fiksi' ? 'selected' : '' ?>>Non-Fiksi</option>
                        <option value="Komik" <?= old('kategori', $book['kategori'] ?? '') === 'Komik' ? 'selected' : '' ?>>Komik</option>
                        <option value="Pendidikan" <?= old('kategori', $book['kategori'] ?? '') === 'Pendidikan' ? 'selected' : '' ?>>Pendidikan</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">ISBN *</label>
                    <input type="text" class="form-control" name="isbn" 
                           value="<?= old('isbn', $book['isbn'] ?? '') ?>" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Status *</label>
                    <select class="form-control" name="status" required>
                        <option value="Tersedia" <?= old('status', $book['status'] ?? '') === 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                        <option value="Dipinjam" <?= old('status', $book['status'] ?? '') === 'Dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
                    </select>
                </div>
            </div>
        </div>
        
        <button type="submit" class="btn btn-primary">Update Buku</button>
        <a href="<?= base_url('/books') ?>" class="btn btn-secondary">Kembali</a>
    </form>

    <div class="mt-3">
        <a href="<?= base_url('/books/debugEdit/' . $book['id']) ?>" class="btn btn-outline-info btn-sm">
            Debug Data Ini
        </a>
    </div>
<?php else: ?>
    <div class="alert alert-danger">
        Data buku tidak ditemukan atau tidak valid.
    </div>
    <a href="<?= base_url('/books') ?>" class="btn btn-secondary">Kembali ke Daftar Buku</a>
<?php endif; ?>
<?= $this->endSection() ?>