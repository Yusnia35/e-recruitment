<div class="d-flex justify-content-between mb-3">
    <h4>Manage Applications</h4>
    <a href="<?= base_url('admin/export_excel') ?>" class="btn btn-success"><i class="bi bi-file-excel"></i> Export Excel</a>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Job Title</th>
                        <th>Applicant</th>
                        <th>Status</th>
                        <th>Files</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($applications as $app): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $app['job_title'] ?></td>
                        <td>
                            <strong><?= $app['full_name'] ?></strong><br>
                            <small><?= $app['email'] ?></small><br>
                            <small><?= $app['phone'] ?></small>
                        </td>
                        <td>
                            <?php 
                                $badge = 'bg-secondary';
                                if($app['status'] == 'reviewed') $badge = 'bg-info';
                                if($app['status'] == 'accepted') $badge = 'bg-success';
                                if($app['status'] == 'rejected') $badge = 'bg-danger';
                            ?>
                            <span class="badge <?= $badge ?>"><?= ucfirst($app['status']) ?></span>
                        </td>
                        <td>
                            <a href="<?= base_url('uploads/'.$app['cv_file']) ?>" target="_blank" class="btn btn-sm btn-outline-primary mb-1">CV</a>
                            <a href="<?= base_url('uploads/'.$app['photo_file']) ?>" target="_blank" class="btn btn-sm btn-outline-info">Photo</a>
                        </td>
                        <td>
                            <form action="<?= base_url('admin/update_application_status/'.$app['id']) ?>" method="post" class="d-inline">
                                <select name="status" class="form-select form-select-sm d-inline w-auto" onchange="this.form.submit()">
                                    <option value="pending" <?= $app['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="reviewed" <?= $app['status'] == 'reviewed' ? 'selected' : '' ?>>Reviewed</option>
                                    <option value="accepted" <?= $app['status'] == 'accepted' ? 'selected' : '' ?>>Accepted</option>
                                    <option value="rejected" <?= $app['status'] == 'rejected' ? 'selected' : '' ?>>Rejected</option>
                                </select>
                            </form>
                            <a href="<?= base_url('admin/export_pdf/'.$app['id']) ?>" class="btn btn-sm btn-danger mt-1"><i class="bi bi-file-pdf"></i> PDF</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
