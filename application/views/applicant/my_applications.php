<h2 class="mb-4">My Applications</h2>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Job Title</th>
                        <th>Applied At</th>
                        <th>Status</th>
                        <th>Uploaded Files</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($applications)): ?>
                    <tr>
                        <td colspan="5" class="text-center">You haven't applied for any jobs yet.</td>
                    </tr>
                    <?php else: ?>
                        <?php $no=1; foreach($applications as $app): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $app['job_title'] ?></td>
                            <td><?= date('d-m-Y H:i:s', strtotime($app['applied_at'])) ?></td>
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
                                <a href="<?= base_url('uploads/'.$app['cv_file']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">CV</a>
                                <a href="<?= base_url('uploads/'.$app['photo_file']) ?>" target="_blank" class="btn btn-sm btn-outline-info">Photo</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
