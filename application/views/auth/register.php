<?php $this->load->view('layout/header', ['title' => 'Register']); ?>

<div class="hero">
    <div class="brand">
        <div class="logo">SU</div>
        <div>
            <div style="font-weight:700">Create account</div>
            <div class="small">Secure and private</div>
        </div>
    </div>

    <h1>Join Secure Upload</h1>
    <p class="small">Create an account and keep your files private — encrypted on disk.</p>
</div>

<div class="card">
    <h2>Create account</h2>
    <div class="small">Fill details below</div>

    <?= validation_errors('<div class="alert alert-error">', '</div>'); ?>

    <?= form_open('auth/register') ?>
    <div class="form-row"><label>Email</label><input type="email" name="email" required></div>
    <div class="form-row"><label>Password</label><input type="password" name="password" required></div>

    <div style="display:flex;gap:8px;align-items:center;justify-content:space-between">
        <button class="btn" type="submit">Register</button>
        <a href="<?= site_url('/') ?>" class="btn btn-ghost">Back to login</a>
    </div>
    <?= form_close() ?>

    <div class="note">Password must be at least 6 characters.</div>
</div>

<?php $this->load->view('layout/footer'); ?>