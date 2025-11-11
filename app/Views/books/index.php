<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Daftar Buku</h2>
    <a href="<?= base_url('/books/create') ?>" class="btn btn-primary">Tambah Buku</a>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<?php if (empty($books)): ?>
    <div class="alert alert-info">
        Tidak ada data buku. 
        <a href="<?= base_url('/books/create') ?>" class="alert-link">Tambah buku pertama</a>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Judul</th>
                    <th>Pengarang</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $book): ?>
                <tr>
                    <td><?= esc($book['id']) ?></td>
                    <td><?= esc($book['judul']) ?></td>
                    <td><?= esc($book['pengarang']) ?></td>
                    <td><?= esc($book['penerbit']) ?></td>
                    <td><?= esc($book['tahun_terbit']) ?></td>
                    <td>
                        <span class="badge bg-secondary"><?= esc($book['kategori']) ?></span>
                    </td>
                    <td>
                        <span class="badge bg-<?= $book['status'] === 'Tersedia' ? 'success' : 'warning' ?>">
                            <?= esc($book['status']) ?>
                        </span>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="<?= base_url('/books/edit/' . $book['id']) ?>" class="btn btn-warning">Edit</a>
                            <form action="<?= base_url('/books/delete/' . $book['id']) ?>" method="POST" class="d-inline">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<div class="mt-3">
    <a href="<?= base_url('/books/debug') ?>" class="btn btn-outline-secondary btn-sm">Debug API</a>
</div>
<?= $this->endSection() ?>