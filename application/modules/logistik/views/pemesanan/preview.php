<div class="row">
    <div class="col-md-12">
        <?php if ($dokumen) : ?>
            <iframe src="<?= site_url('uploads/' . $dokumen) ?>" height="510px" width="100%" frameborder="0"></iframe>
        <?php else: ?>
            <h5>Bukti Kuitansi Belum Diupload</h5>
        <?php endif; ?>
    </div>
</div>