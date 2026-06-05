<div class="d-flex justify-content-between mb-3">
    <h4>Manage Jobs</h4>
    <a href="<?= base_url('admin/create_job') ?>" class="btn btn-primary">Add New Job</a>
</div>

<div class="card shadow">
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($jobs as $job): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $job['title'] ?></td>
                    <td><?= $job['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>' ?></td>
                    <td><?= date('d-m-Y H:i:s', strtotime($job['created_at'])) ?></td>
                    <td>
                        <a href="<?= base_url('admin/edit_job/' . (int) $job['id']) ?>" class="btn btn-sm btn-info">Edit</a>
                        <a href="<?= base_url('admin/delete_job/' . (int) $job['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus lowongan ini? Lamaran yang terkait juga akan terhapus.');">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
