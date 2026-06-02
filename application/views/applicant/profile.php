<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">My Profile</h5>
    </div>
    <div class="card-body">
        <form action="<?= base_url('applicant/profile') ?>" method="post">
            <div class="mb-3">
                <label for="full_name" class="form-label">Full Name</label>
                <input type="text" class="form-control" id="full_name" name="full_name" value="<?= set_value('full_name', isset($profile['full_name']) ? $profile['full_name'] : '') ?>">
                <?= form_error('full_name', '<small class="text-danger">', '</small>') ?>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= set_value('email', isset($profile['email']) ? $profile['email'] : '') ?>">
                <?= form_error('email', '<small class="text-danger">', '</small>') ?>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" class="form-control" id="phone" name="phone" value="<?= set_value('phone', isset($profile['phone']) ? $profile['phone'] : '') ?>">
                <?= form_error('phone', '<small class="text-danger">', '</small>') ?>
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <textarea class="form-control" id="address" name="address" rows="4"><?= set_value('address', isset($profile['address']) ? $profile['address'] : '') ?></textarea>
                <?= form_error('address', '<small class="text-danger">', '</small>') ?>
            </div>

            <button type="submit" class="btn btn-primary">Save Profile</button>
        </form>
    </div>
</div>
