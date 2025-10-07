<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3">
                <i class="fas fa-plus text-primary me-2"></i>
                <?= esc($title) ?>
            </h1>
            <a href="<?= base_url('notes') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>
                Kembali
            </a>
        </div>

        <div class="card shadow">
            <div class="card-body">
                <?= form_open('notes/store') ?>
                    <div class="mb-3">
                        <label for="title" class="form-label">
                            <i class="fas fa-heading me-1"></i>
                            Judul Catatan <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control <?= ($validation->hasError('title')) ? 'is-invalid' : '' ?>" 
                               id="title" 
                               name="title" 
                               value="<?= old('title') ?>" 
                               placeholder="Masukkan judul catatan..." 
                               required>
                        <?php if ($validation->hasError('title')): ?>
                            <div class="invalid-feedback">
                                <?= $validation->getError('title') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <label for="content" class="form-label">
                            <i class="fas fa-align-left me-1"></i>
                            Isi Catatan
                        </label>
                        <textarea class="form-control <?= ($validation->hasError('content')) ? 'is-invalid' : '' ?>" 
                                  id="content" 
                                  name="content" 
                                  rows="10" 
                                  placeholder="Tulis catatan Anda di sini..."><?= old('content') ?></textarea>
                        <?php if ($validation->hasError('content')): ?>
                            <div class="invalid-feedback">
                                <?= $validation->getError('content') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?= base_url('notes') ?>" class="btn btn-secondary me-md-2">
                            <i class="fas fa-times me-1"></i>
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>
                            Simpan Catatan
                        </button>
                    </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Auto focus on title input
    document.getElementById('title').focus();
    
    // Auto-resize textarea
    const textarea = document.getElementById('content');
    textarea.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });
</script>
<?= $this->endSection() ?>