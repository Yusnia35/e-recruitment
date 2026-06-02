<?php if (!empty($company)): ?>
<div class="card shadow-sm mb-4 border-0" style="border-left: 4px solid #0d6efd !important;">
    <div class="card-body py-3">
        <div class="d-flex align-items-center flex-wrap gap-3">
            <?php if (!empty($company['logo_file'])): ?>
                <img src="<?= base_url('uploads/' . $company['logo_file']) ?>" alt="Logo" class="rounded" style="height: 48px;">
            <?php else: ?>
                <span class="rounded bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-building"></i>
                </span>
            <?php endif; ?>
            <div class="flex-grow-1">
                <h5 class="mb-0"><?= htmlspecialchars($company['company_name']) ?></h5>
                <?php if (!empty($company['tagline'])): ?>
                    <small class="text-muted"><?= htmlspecialchars($company['tagline']) ?></small>
                <?php endif; ?>
            </div>
            <a href="<?= base_url('applicant/company') ?>" class="btn btn-sm btn-outline-primary">Lihat Profil</a>
        </div>
    </div>
</div>
<?php endif; ?>

<h2 class="mb-4">Available Jobs</h2>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="<?= base_url('applicant/index') ?>" method="get" class="row g-3">
            <div class="col-md-10">
                <input type="text" name="keyword" class="form-control" placeholder="Search by title or description..." value="<?= isset($keyword) ? $keyword : '' ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Search</button>
            </div>
        </form>
    </div>
</div>

<?php if(empty($jobs)): ?>
    <div class="alert alert-info">No jobs found.</div>
<?php else: ?>
    <div class="row">
        <?php foreach($jobs as $job): ?>
            <div class="col-md-12 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><?= $job['title'] ?></h5>
                        <p class="card-text text-muted">Posted at: <?= date('d M Y', strtotime($job['created_at'])) ?></p>
                        <p class="card-text"><?= substr($job['description'], 0, 150) ?>...</p>
                        <a href="<?= base_url('applicant/apply/'.$job['id']) ?>" class="btn btn-success">Apply Now</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <div class="d-flex justify-content-center mt-4">
        <?= $pagination ?>
    </div>
<?php endif; ?>
