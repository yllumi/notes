<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3">
                <i class="fas fa-sticky-note text-primary me-2"></i>
                <?= esc($title) ?>
            </h1>
            <a href="<?= base_url('notes/create') ?>" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>
                Buat Catatan Baru
            </a>
        </div>

        <!-- Search Form -->
        <div class="row mb-4">
            <div class="col-md-6">
                <form method="GET" action="<?= base_url('notes') ?>">
                    <div class="input-group">
                        <input type="text" class="form-control" name="search" 
                               placeholder="Cari catatan..." value="<?= esc($keyword) ?>">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                        <?php if ($keyword): ?>
                            <a href="<?= base_url('notes') ?>" class="btn btn-outline-danger">
                                <i class="fas fa-times"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <?php if ($keyword): ?>
            <div class="alert alert-info">
                <i class="fas fa-search me-2"></i>
                Hasil pencarian untuk: <strong><?= esc($keyword) ?></strong>
            </div>
        <?php endif; ?>

        <!-- Notes Grid -->
        <?php if (!empty($notes)): ?>
            <div class="row">
                <?php foreach ($notes as $note): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card note-card h-100 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <a href="<?= base_url('notes/show/' . $note['id']) ?>" 
                                       class="text-decoration-none">
                                        <?= esc($note['title']) ?>
                                    </a>
                                </h5>
                                
                                <div class="note-content text-muted mb-3">
                                    <?= character_limiter(strip_tags($note['content']), 100) ?>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        <?= date('d/m/Y H:i', strtotime($note['created_at'])) ?>
                                    </small>
                                    
                                    <div class="btn-group" role="group">
                                        <a href="<?= base_url('notes/show/' . $note['id']) ?>" 
                                           class="btn btn-sm btn-outline-primary" title="Lihat">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?= base_url('notes/edit/' . $note['id']) ?>" 
                                           class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="<?= base_url('notes/delete/' . $note['id']) ?>" 
                                           class="btn btn-sm btn-outline-danger" title="Hapus"
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus catatan ini?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                <?= $pager->links() ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-sticky-note fa-5x text-muted mb-3"></i>
                <h3 class="text-muted">Belum ada catatan</h3>
                <p class="text-muted">Mulai dengan membuat catatan pertama Anda.</p>
                <a href="<?= base_url('notes/create') ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>
                    Buat Catatan Baru
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>