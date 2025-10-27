<?= $this->extend('templates/index') ?>

<?= $this->section('pageBody') ?>
<!-- Page body -->
<div class="page-body">
    <div class="container-xl">
        <div class="row row-deck row-cards align-items-start">
            <div class="col-lg-4 col-md-12">
                <div class="card">
                    <form action="<?= base_url('/jurusan/update') ?>" method="post">
                        <?= csrf_field() ?>

                        <input type="hidden" name="id" value="<?= $jurusan['id'] ?>">
                        <input type="hidden" name="slug" value="<?= $jurusan['slug'] ?>">
                        <div class="card-body">
                            <label class="form-label">Nama Jurusan</label>
                            <div class="mb-3">
                                <input type="text" name="jurusan" class="form-control <?= validation_show_error('jurusan') ? 'is-invalid' : '' ?>" placeholder="e.g. Staff Finance" autocomplete="off" value="<?= old('jurusan', $jurusan['jurusan']) ?>">
                                <?php if (validation_show_error('jurusan')) : ?>
                                    <div class="invalid-feedback">
                                        <?= validation_show_error('jurusan') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <div class="d-flex">
                                <a href="<?= base_url('jurusan') ?>" class="btn btn-link">Batal</a>
                                <button class="btn btn-warning ms-auto" type="submit">Edit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>