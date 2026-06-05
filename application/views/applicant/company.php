<div class="d-flex justify-content-end mb-3">
    <a href="<?= base_url('applicant') ?>" class="btn btn-outline-primary">
         Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-2 text-center mb-3 mb-md-0">
                <?php if (!empty($company['logo_file'])): ?>
                    <img src="<?= base_url('uploads/' . $company['logo_file']) ?>" alt="<?= htmlspecialchars($company['company_name']) ?>" class="img-fluid rounded" style="max-height: 100px;">
                <?php else: ?>
                    <div class="rounded bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="bi bi-building fs-2"></i>
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-md-10">
                <h2 class="mb-1"><?= htmlspecialchars($company['company_name']) ?></h2>
                <?php if (!empty($company['tagline'])): ?>
                    <p class="text-muted mb-3"><?= htmlspecialchars($company['tagline']) ?></p>
                <?php endif; ?>
                <?php if (!empty($company['description'])): ?>
                    <p class="mb-3"><?= nl2br(htmlspecialchars($company['description'])) ?></p>
                <?php endif; ?>
                <div class="row g-2 small">
                    <?php if (!empty($company['email'])): ?>
                        <div class="col-md-6">
                            <i class="bi bi-envelope me-2 text-primary"></i>
                            <a href="mailto:<?= htmlspecialchars($company['email']) ?>"><?= htmlspecialchars($company['email']) ?></a>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($company['phone'])): ?>
                        <div class="col-md-6">
                            <i class="bi bi-telephone me-2 text-primary"></i><?= htmlspecialchars($company['phone']) ?>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($company['website'])): ?>
                        <div class="col-md-6">
                            <i class="bi bi-globe me-2 text-primary"></i>
                            <a href="<?= (strpos($company['website'], 'http') === 0) ? htmlspecialchars($company['website']) : 'https://' . htmlspecialchars($company['website']) ?>" target="_blank" rel="noopener">
                                <?= htmlspecialchars($company['website']) ?>
                            </a>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($company['address'])): ?>
                        <div class="col-12">
                            <i class="bi bi-geo-alt me-2 text-primary"></i><?= nl2br(htmlspecialchars($company['address'])) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
