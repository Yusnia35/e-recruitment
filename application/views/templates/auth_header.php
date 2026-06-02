<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Recruitment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --auth-primary: #0d6efd;
            --auth-primary-light: #0a58ca;
            --auth-accent: #0d6efd;
            --auth-surface: #ffffff;
            --auth-text: #1e293b;
            --auth-muted: #64748b;
            --auth-border: #e2e8f0;
            --auth-radius: 16px;
        }

        * {
            box-sizing: border-box;
        }

        body.auth-page {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            margin: 0;
            background:rgb(234, 231, 231);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .auth-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
        }

        .auth-flash .alert {
            border: none;
            border-radius: 12px;
            font-size: 0.875rem;
            font-weight: 500;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
            margin-bottom: 1rem;
        }

        .auth-flash .alert-success {
            background: #ecfdf5;
            color: #047857;
        }

        .auth-flash .alert-danger {
            background: #fef2f2;
            color: #b91c1c;
        }

        .auth-card {
            background: var(--auth-surface);
            border-radius: var(--auth-radius);
            border: 1px solid var(--auth-border);
            box-shadow: 0 4px 24px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        .auth-card__brand {
            text-align: center;
            padding: 2rem 2rem 1.25rem;
            background: linear-gradient(180deg, #f8fafc 0%, #fff 100%);
            border-bottom: 1px solid var(--auth-border);
        }

        .auth-card__logo {
            width: 56px;
            height: 56px;
            margin: 0 auto 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--auth-primary), var(--auth-accent));
            border-radius: 14px;
            color: #fff;
            font-size: 1.5rem;
            box-shadow: 0 8px 24px rgba(13, 110, 253, 0.35);
        }

        .auth-card__title {
            font-size: 1.375rem;
            font-weight: 700;
            color: var(--auth-text);
            margin: 0 0 0.25rem;
            letter-spacing: -0.02em;
        }

        .auth-card__subtitle {
            font-size: 0.875rem;
            color: var(--auth-muted);
            margin: 0;
        }

        .auth-card__body {
            padding: 1.75rem 2rem 2rem;
        }

        .auth-card__footer {
            padding: 1rem 2rem 1.5rem;
            text-align: center;
            background: #f8fafc;
            border-top: 1px solid var(--auth-border);
            font-size: 0.875rem;
            color: var(--auth-muted);
        }

        .auth-card__footer a {
            color: var(--auth-primary);
            font-weight: 600;
            text-decoration: none;
        }

        .auth-card__footer a:hover {
            color: var(--auth-accent);
            text-decoration: underline;
        }

        .auth-label {
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--auth-text);
            margin-bottom: 0.375rem;
        }

        .auth-input-group {
            margin-bottom: 1.25rem;
        }

        .auth-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .auth-input-icon,
        .auth-toggle-password {
            position: absolute;
            top: 0;
            bottom: 0;
            width: 2.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2;
        }

        .auth-input-icon {
            left: 0;
            color: var(--auth-muted);
            font-size: 1.0625rem;
            pointer-events: none;
        }

        .auth-input-wrap .form-control {
            width: 100%;
            padding: 0.75rem 0.875rem 0.75rem 2.75rem;
            border: 1.5px solid var(--auth-border);
            border-radius: 10px;
            font-size: 0.9375rem;
            line-height: 1.5;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .auth-input-wrap .form-control:focus {
            border-color: var(--auth-accent);
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.2);
        }

        .auth-input-wrap .form-control:invalid,
        .auth-input-wrap .form-control.is-invalid {
            border-color: var(--auth-border);
            box-shadow: none;
            outline: none;
        }

        .auth-input-wrap .form-control:invalid:focus,
        .auth-input-wrap .form-control.is-invalid:focus {
            border-color: var(--auth-accent);
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.2);
        }

        .auth-input-wrap--password .form-control {
            padding-right: 2.75rem;
        }

        .auth-toggle-password {
            right: 0;
            left: auto;
            border: none;
            background: transparent;
            color: var(--auth-muted);
            padding: 0;
            cursor: pointer;
            font-size: 1.0625rem;
            line-height: 1;
        }

        .auth-toggle-password:hover {
            color: var(--auth-primary);
        }

        .auth-input-wrap:focus-within .auth-input-icon {
            color: var(--auth-accent);
        }

        .auth-input-group .text-danger,
        .auth-input-group small.text-danger {
            display: block;
            margin-top: 0.35rem;
            font-size: 0.75rem;
        }

        .btn-auth-submit {
            width: 100%;
            padding: 0.8rem 1rem;
            font-size: 0.9375rem;
            font-weight: 600;
            border: none;
            border-radius: 10px;
            color: #fff;
            background: linear-gradient(135deg, var(--auth-primary) 0%, var(--auth-primary-light) 100%);
            box-shadow: 0 4px 14px rgba(13, 110, 253, 0.4);
            transition: transform 0.15s, box-shadow 0.2s;
        }

        .btn-auth-submit:hover {
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(13, 110, 253, 0.45);
        }

        .btn-auth-submit:active {
            transform: translateY(0);
        }

        .auth-back-home {
            display: block;
            text-align: center;
            margin-top: 1.25rem;
            font-size: 0.8125rem;
            color: var(--auth-muted);
            text-decoration: none;
        }

        .auth-back-home:hover {
            color: var(--auth-primary);
        }

        @media (max-width: 480px) {
            .auth-card__brand,
            .auth-card__body,
            .auth-card__footer {
                padding-left: 1.25rem;
                padding-right: 1.25rem;
            }
        }
    </style>
</head>
<body class="auth-page">
    <div class="auth-wrapper">
        <div class="auth-flash">
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i><?= $this->session->flashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i><?= $this->session->flashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        </div>
