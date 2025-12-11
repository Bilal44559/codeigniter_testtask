<?php $this->load->view('layout/header', ['title' => 'Upload']); ?>

<div class="card">
    <h2>Upload your image</h2>
    <div class="small">One file per account. Files are encrypted and stored securely.</div>

    <p style="margin:8px 0">Logged in as: <strong><?= html_escape($this->session->userdata('email')) ?></strong>
        | <a style="color:var(--muted)" href="<?= site_url('auth/logout') ?>">Logout</a></p>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-error"><?= $this->session->flashdata('error') ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
    <?php endif; ?>

    <?php if ($file): ?>
        <div class="form-row">
            <label>Stored file</label>
            <div class="file-preview">
                <div class="thumb">
                    <img id="preview-img" src="<?= site_url('file/' . $file->id) ?>" alt="preview">
                </div>
                <div>
                    <div style="font-weight:600"><?= html_escape($file->original_name) ?></div>
                    <div class="small">Uploaded: <?= date('Y-m-d H:i', strtotime($file->created_at)) ?></div>
                    <div style="margin-top:8px;">
                        <a class="btn" href="<?= site_url('file/' . $file->id) ?>" target="_blank">View / Download</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="note">Upload a new image to replace the existing one (old file will be removed).</div>

        <div style="margin-top:12px;">
            <?= form_open_multipart('upload/do_upload') ?>
            <label class="small">Replace image</label>
            <input type="file" name="image" accept="image/*">
            <div style="margin-top:10px;">
                <button class="btn" type="submit">Upload & Replace</button>
            </div>
            <?= form_close() ?>
        </div>

    <?php else: ?>

        <?= form_open_multipart('upload/do_upload') ?>
        <div class="form-row">
            <label>Select image to upload</label>
            <input type="file" name="image" accept="image/*" required>
        </div>
        <div class="file-preview">
            <div class="thumb"><img id="preview-img" src="" alt=""></div>
            <div class="small">Preview will be shown here before uploading</div>
        </div>

        <div style="margin-top:14px;">
            <button class="btn" type="submit">Upload image</button>
        </div>
        <?= form_close() ?>

    <?php endif; ?>

    <div class="note">Allowed: jpg, png, gif, webp. Max size: 5MB.</div>
</div>

<?php $this->load->view('layout/footer'); ?>