<!-- app/Views/books/create.php -->
<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<h2>Tambah Buku</h2>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger">
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= is_array($error) ? implode(', ', $error) : $error ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="<?= base_url('/books/store') ?>">
    <?= csrf_field() ?>
    
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Judul *</label>
                <input type="text" class="form-control" name="judul" value="<?= old('judul') ?>" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Pengarang *</label>
                <input type="text" class="form-control" name="pengarang" value="<?= old('pengarang') ?>" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Penerbit *</label>
                <input type="text" class="form-control" name="penerbit" value="<?= old('penerbit') ?>" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Tahun Terbit *</label>
                <input type="number" class="form-control" name="tahun_terbit" 
                       min="1900" max="<?= date('Y') ?>" value="<?= old('tahun_terbit') ?>" required>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Jumlah Halaman *</label>
                <input type="number" class="form-control" name="jumlah_halaman" 
                       min="1" value="<?= old('jumlah_halaman') ?>" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Kategori *</label>
                <select class="form-control" name="kategori" required>
                    <option value="">Pilih Kategori</option>
                    <option value="Fiksi" <?= old('kategori') === 'Fiksi' ? 'selected' : '' ?>>Fiksi</option>
                    <option value="Non-Fiksi" <?= old('kategori') === 'Non-Fiksi' ? 'selected' : '' ?>>Non-Fiksi</option>
                    <option value="Komik" <?= old('kategori') === 'Komik' ? 'selected' : '' ?>>Komik</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label">ISBN *</label>
                <input type="text" class="form-control" name="isbn" value="<?= old('isbn') ?>" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Status *</label>
                <select class="form-control" name="status" required>
                    <option value="Tersedia" <?= old('status') === 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                    <option value="Dipinjam" <?= old('status') === 'Dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
                </select>
            </div>
        </div>
    </div>
    
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="<?= base_url('/books') ?>" class="btn btn-secondary">Kembali</a>
</form>
<?= $this->endSection() ?>