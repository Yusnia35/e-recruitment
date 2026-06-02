<div class="auth-card">
    <div class="auth-card__brand">
        
        <h1 class="auth-card__title">Buat Akun Baru</h1>
       
    </div>

    <div class="auth-card__body">
        <form action="<?= base_url('auth/register') ?>" method="post" novalidate>
            <div class="auth-input-group">
                <label for="full_name" class="auth-label">Nama Lengkap</label>
                <div class="auth-input-wrap">
                    <span class="auth-input-icon" aria-hidden="true">
                        <i class="bi bi-person-vcard"></i>
                    </span>
                    <input
                        type="text"
                        class="form-control"
                        id="full_name"
                        name="full_name"
                        placeholder="Masukkan nama lengkap"
                        value="<?= set_value('full_name') ?>"
                        autocomplete="name"
                        required
                    >
                </div>
                <?= form_error('full_name', '<small class="text-danger">', '</small>') ?>
            </div>

            <div class="auth-input-group">
                <label for="username" class="auth-label">Username</label>
                <div class="auth-input-wrap">
                    <span class="auth-input-icon" aria-hidden="true">
                        <i class="bi bi-person"></i>
                    </span>
                    <input
                        type="text"
                        class="form-control"
                        id="username"
                        name="username"
                        placeholder="Masukkan username"
                        value="<?= set_value('username') ?>"
                        autocomplete="username"
                        required
                    >
                </div>
                <?= form_error('username', '<small class="text-danger">', '</small>') ?>
            </div>

            <div class="auth-input-group">
                <label for="password" class="auth-label">Password</label>
                <div class="auth-input-wrap auth-input-wrap--password">
                    <span class="auth-input-icon" aria-hidden="true">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        placeholder="Minimal 5 karakter"
                        autocomplete="new-password"
                        required
                    >
                    <button type="button" class="auth-toggle-password" data-toggle="password" data-icon="togglePasswordIcon" aria-label="Tampilkan password">
                        <i class="bi bi-eye" id="togglePasswordIcon"></i>
                    </button>
                </div>
                <?= form_error('password', '<small class="text-danger">', '</small>') ?>
            </div>

            <div class="auth-input-group">
                <label for="passconf" class="auth-label">Konfirmasi Password</label>
                <div class="auth-input-wrap auth-input-wrap--password">
                    <span class="auth-input-icon" aria-hidden="true">
                        <i class="bi bi-shield-lock"></i>
                    </span>
                    <input
                        type="password"
                        class="form-control"
                        id="passconf"
                        name="passconf"
                        placeholder="Ulangi password"
                        autocomplete="new-password"
                        required
                    >
                    <button type="button" class="auth-toggle-password" data-toggle="passconf" data-icon="togglePassconfIcon" aria-label="Tampilkan konfirmasi password">
                        <i class="bi bi-eye" id="togglePassconfIcon"></i>
                    </button>
                </div>
                <?= form_error('passconf', '<small class="text-danger">', '</small>') ?>
            </div>

            <button type="submit" class="btn btn-auth-submit">
                Daftar
            </button>
        </form>
    </div>

    <div class="auth-card__footer">
        Sudah punya akun? <a href="<?= base_url('auth/login') ?>">Masuk di sini</a>
    </div>
</div>


<script>
(function () {
    document.querySelectorAll('.auth-toggle-password[data-toggle]').forEach(function (btn) {
        var input = document.getElementById(btn.getAttribute('data-toggle'));
        var icon = document.getElementById(btn.getAttribute('data-icon'));
        if (!input || !icon) return;

        btn.addEventListener('click', function () {
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            icon.classList.toggle('bi-eye', !show);
            icon.classList.toggle('bi-eye-slash', show);
            btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
        });
    });
})();
</script>
