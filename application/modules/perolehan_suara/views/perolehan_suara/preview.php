<head>
    <meta name="<?php echo $this->security->get_csrf_token_name(); ?>" content="<?php echo $this->security->get_csrf_hash(); ?>">
</head>
<div class="row">
    <div class="col-md-12">
        <iframe src="<?= site_url('uploads/dokumen_c1/' . $dokumen) ?>" height="510px" width="100%" frameborder="0"></iframe>
    </div>
</div>