<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>
<!doctype html>
<title>404 Page Not Found</title>
<style>
    article {
        display: block;
        text-align: left;
        margin: 0 auto;
        padding: 150px;
        margin: auto;
    }

    a {
        color: #dc8100;
        text-decoration: none;
    }

    a:hover {
        color: #333;
        text-decoration: none;
    }
</style>

<article>
    <h1>Hai!</h1>
    <div>
        <p>Halaman yang anda cari mungkin dalam tahap pengembangan. <br>Silahkan <a href="mailto:#">hubungi kami</a>, atau kembali ke <a href="<?= site_url('dashboard'); ?>">dashboard</a> </p>
        <p>&mdash; The Team</p>
    </div>
</article>