<?php $this->load->view('layout/header', ['title' => 'Login']); ?>
<div class="hero">
    <div class="brand">
        <div class="logo">SU</div>
        <div>
            <div style="font-weight:700">Secure Upload</div>
            <div class="small">Encrypted images • Per-user access • Safe upload</div>
        </div>
    </div>

    <h1>Secure file uploads</h1>
    <p class="small">Login to upload and view your encrypted image. Each user may have only one stored file.</p>
    <div class="note">Tip: Upload images only (jpg, png, gif, webp). Files are encrypted at rest.</div>
</div>

<div class="card">
    <h2>Sign in</h2>
    <div class="small">Welcome back — enter your credentials</div>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-error"><?= $this->session->flashdata('error') ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
    <?php endif; ?>

    <?= form_open('auth/login_action') ?>
    <div class="form-row">
        <label>Email</label>
        <input type="email" name="email" required placeholder="you@example.com">
    </div>

    <div class="form-row">
        <label>Password</label>
        <input type="password" name="password" required placeholder="••••••••">
    </div>

    <div style="display:flex;gap:8px;align-items:center;justify-content:space-between">
        <button class="btn" type="submit">Sign in</button>
        <a href="<?= site_url('auth/register') ?>" class="btn btn-ghost">Create account</a>
    </div>
    <?= form_close() ?>

    <div class="note">Don't share your password. For test accounts use a valid email format.</div>
</div>

<?php $this->load->view('layout/footer'); ?>