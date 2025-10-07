<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="<?= base_url('notes') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>
                Kembali ke Daftar
            </a>
            
            <div class="btn-group" role="group">
                <a href="<?= base_url('notes/edit/' . $note['id']) ?>" class="btn btn-warning">
                    <i class="fas fa-edit me-1"></i>
                    Edit
                </a>
                <a href="<?= base_url('notes/delete/' . $note['id']) ?>" 
                   class="btn btn-danger"
                   onclick="return confirm('Apakah Anda yakin ingin menghapus catatan ini?')">
                    <i class="fas fa-trash me-1"></i>
                    Hapus
                </a>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h1 class="h4 mb-0">
                    <i class="fas fa-sticky-note me-2"></i>
                    <?= esc($note['title']) ?>
                </h1>
            </div>
            
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted">
                        <i class="fas fa-calendar-plus me-1"></i>
                        Dibuat: <?= date('d F Y, H:i', strtotime($note['created_at'])) ?>
                    </small>
                    
                    <?php if ($note['updated_at'] !== $note['created_at']): ?>
                        <br>
                        <small class="text-muted">
                            <i class="fas fa-calendar-edit me-1"></i>
                            Diupdate: <?= date('d F Y, H:i', strtotime($note['updated_at'])) ?>
                        </small>
                    <?php endif; ?>
                </div>
                
                <hr>
                
                <div class="note-content">
                    <?php if (!empty($note['content'])): ?>
                        <?= nl2br(esc($note['content'])) ?>
                    <?php else: ?>
                        <em class="text-muted">Tidak ada konten catatan.</em>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>