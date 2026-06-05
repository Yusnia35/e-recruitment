        <!-- Sidebar -->
        <nav id="sidebar" class="text-white">
            <div class="p-4">
                <h3 class="mb-4 text-center">E-Recruitment</h3>
                <ul class="nav flex-column">
                    <?php if ($this->session->userdata('role_id') == 1): ?>
                        <li class="nav-item mb-2">
                            <a class="nav-link text-white" href="<?= base_url('admin/dashboard') ?>"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link text-white" href="<?= base_url('admin/jobs') ?>"><i class="bi bi-briefcase me-2"></i> Manage Jobs</a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link text-white" href="<?= base_url('admin/applications') ?>"><i class="bi bi-file-earmark-person me-2"></i> Applications</a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link text-white" href="<?= base_url('admin/company_profile') ?>"><i class="bi bi-building me-2"></i> Profil Perusahaan</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item mb-2">
                            <a class="nav-link text-white" href="<?= base_url('applicant') ?>"><i class="bi bi-house me-2"></i> Home</a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link text-white" href="<?= base_url('applicant/company') ?>"><i class="bi bi-building me-2"></i> Profil Perusahaan</a>
                        </li>
                        <?php if ($this->session->userdata('user_id')): ?>
                        <li class="nav-item mb-2">
                            <a class="nav-link text-white" href="<?= base_url('applicant/my_applications') ?>"><i class="bi bi-file-earmark-check me-2"></i> My Applications</a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link text-white" href="<?= base_url('applicant/profile') ?>"><i class="bi bi-person me-2"></i> Profile</a>
                        </li>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <li class="nav-item mt-5">
                        <?php if ($this->session->userdata('user_id')): ?>
                            <a class="nav-link text-danger" href="<?= base_url('auth/logout') ?>"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
                        <?php else: ?>
                            <a class="nav-link text-success" href="<?= base_url('auth/login') ?>"><i class="bi bi-box-arrow-in-right me-2"></i> Login</a>
                        <?php endif; ?>
                    </li>
                </ul>
            </div>
        </nav>
        
        <!-- Page Content -->
        <div id="content">
            <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4 shadow-sm rounded">
                <div class="container-fluid">
                    <span class="navbar-brand">
                        <?php if ($this->router->fetch_class() == 'admin' && $this->router->fetch_method() == 'dashboard'): ?>
                            <?php if($this->session->userdata('username')): ?>
                                Welcome, <?= $this->session->userdata('username') ?>
                            <?php else: ?>
                                Welcome to E-Recruitment
                            <?php endif; ?>
                        <?php endif; ?>
                    </span>
                </div>
            </nav>
            
            <div class="container-fluid">
                <!-- Flash messages -->
                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
                <?php endif; ?>
                <?php if($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
                <?php endif; ?>
