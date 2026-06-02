<div class="auth-card">
    <div class="auth-card__brand">
        
        
        <h1 class="auth-card__title">Login</h1>
      
    </div>

    <div class="auth-card__body">
        <form action="<?= base_url('auth/login') ?>" method="post" novalidate>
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
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                    >
                    <button type="button" class="auth-toggle-password" id="togglePassword" aria-label="Tampilkan password">
                        <i class="bi bi-eye" id="togglePasswordIcon"></i>
                    </button>
                </div>
                <?= form_error('password', '<small class="text-danger">', '</small>') ?>
            </div>

            <button type="submit" class="btn btn-auth-submit">
                Masuk
            </button>
        </form>
    </div>

    <div class="auth-card__footer">
        Belum punya akun? <a href="<?= base_url('auth/register') ?>">Daftar sekarang</a>
    </div>
</div>


<script>
(function () {
    var toggle = document.getElementById('togglePassword');
    var input = document.getElementById('password');
    var icon = document.getElementById('togglePasswordIcon');
    if (!toggle || !input || !icon) return;

    toggle.addEventListener('click', function () {
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        icon.classList.toggle('bi-eye', !show);
        icon.classList.toggle('bi-eye-slash', show);
        toggle.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
    });
})();
</script>
