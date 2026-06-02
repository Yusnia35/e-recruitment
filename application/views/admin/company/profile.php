<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Profil Perusahaan</h5>
    </div>
    <div class="card-body">
        <form action="<?= base_url('admin/company_profile') ?>" method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="company_name" class="form-label">Nama Perusahaan</label>
                        <input type="text" class="form-control" id="company_name" name="company_name" value="<?= set_value('company_name', $company['company_name']) ?>">
                        <?= form_error('company_name', '<small class="text-danger">', '</small>') ?>
                    </div>
                    <div class="mb-3">
                        <label for="tagline" class="form-label">Tagline / Slogan</label>
                        <input type="text" class="form-control" id="tagline" name="tagline" value="<?= set_value('tagline', $company['tagline']) ?>" placeholder="Contoh: Membangun masa depan bersama">
                        <?= form_error('tagline', '<small class="text-danger">', '</small>') ?>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi Perusahaan</label>
                        <textarea class="form-control" id="description" name="description" rows="5"><?= set_value('description', $company['description']) ?></textarea>
                        <?= form_error('description', '<small class="text-danger">', '</small>') ?>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= set_value('email', $company['email']) ?>">
                        <?= form_error('email', '<small class="text-danger">', '</small>') ?>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Telepon</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="<?= set_value('phone', $company['phone']) ?>">
                        <?= form_error('phone', '<small class="text-danger">', '</small>') ?>
                    </div>
                    <div class="mb-3">
                        <label for="website" class="form-label">Website</label>
                        <input type="text" class="form-control" id="website" name="website" value="<?= set_value('website', $company['website']) ?>" placeholder="https://www.perusahaan.com">
                        <?= form_error('website', '<small class="text-danger">', '</small>') ?>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Alamat</label>
                        <textarea class="form-control" id="address" name="address" rows="3"><?= set_value('address', $company['address']) ?></textarea>
                        <?= form_error('address', '<small class="text-danger">', '</small>') ?>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="logo_file" class="form-label">Logo Perusahaan</label>
                        <?php if (!empty($company['logo_file'])): ?>
                            <div class="mb-2 text-center p-3 border rounded bg-light">
                                <img src="<?= base_url('uploads/' . $company['logo_file']) ?>" alt="Logo" class="img-fluid" style="max-height: 120px;">
                            </div>
                        <?php endif; ?>
                        <input type="file" class="form-control" id="logo_file" name="logo_file" accept=".jpg,.jpeg,.png">
                        <small class="text-muted">Format JPG/PNG, maks. 2MB. Kosongkan jika tidak ingin mengubah logo.</small>
                    </div>
                    <?php if (!empty($company['updated_at'])): ?>
                        <p class="text-muted small mb-0">
                            <i class="bi bi-clock me-1"></i> Terakhir diperbarui: <?= date('d M Y H:i', strtotime($company['updated_at'])) ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i> Simpan Profil
            </button>
        </form>
    </div>
</div>
