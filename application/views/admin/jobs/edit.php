<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Edit Job</h5>
    </div>
    <div class="card-body">
        <form action="<?= base_url('admin/edit_job/' . (int) $job['id']) ?>" method="post">
            <div class="mb-3">
                <label for="title" class="form-label">Job Title</label>
                <input type="text" class="form-control" id="title" name="title" value="<?= set_value('title', $job['title']) ?>">
                <?= form_error('title', '<small class="text-danger">', '</small>') ?>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="4"><?= set_value('description', $job['description']) ?></textarea>
                <?= form_error('description', '<small class="text-danger">', '</small>') ?>
            </div>
            <div class="mb-3">
                <label for="requirements" class="form-label">Requirements</label>
                <textarea class="form-control" id="requirements" name="requirements" rows="4"><?= set_value('requirements', $job['requirements']) ?></textarea>
                <?= form_error('requirements', '<small class="text-danger">', '</small>') ?>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" <?= set_checkbox('is_active', '1', (int) $job['is_active'] === 1) ?>>
                <label class="form-check-label" for="is_active">Active</label>
            </div>
            <button type="submit" class="btn btn-primary">Update Job</button>
            <a href="<?= base_url('admin/jobs') ?>" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
