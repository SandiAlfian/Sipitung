<!DOCTYPE html>
<html>

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">

  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= isset($title) ? $title : 'SIPITUNG - SISTEM INFORMASI PERHITUNGAN SUARA'; ?></title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">


  <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap/dist/css/bootstrap.min.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/styles/font-awesome.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/styles/themify-icons.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/styles/animate.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/styles/sublime.css'); ?>">

  <!-- page level plugin styles -->
  <link rel="stylesheet" href="<?= base_url('assets/vendor/chosen_v1.4.0/chosen.min.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/datatables/dataTables.bootstrap.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/datatables/buttons.dataTables.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/datatables/responsive/responsive.bootstrap.min.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/fullcalendar/dist/fullcalendar.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap-datepicker/dist/css/bootstrap-datepicker3.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/jt.timepicker/jquery.timepicker.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/mjolnic-bootstrap-colorpicker/dist/css/bootstrap-colorpicker.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap-daterangepicker/daterangepicker-bs3.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap-colorpalette/css/bootstrap-colorpalette.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/select2/dist/css/select2.min.css'); ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/vendor/select2/dist/css/select2-bootstrap.min.css'); ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/vendor/calendar-gc/src/calendar-gc.css'); ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/vendor/sweetalert2/dist/sweetalert2.min.css'); ?>" />
  <!-- /page level plugin styles -->

  <script src="<?= base_url('assets/vendor/modernizr.js'); ?>"></script>


  <meta name="msapplication-TileColor" content="#ffffff">
  <meta name="theme-color" content="#ffffff">

  <?= isset($style) ? $this->load->view($style) : ''; ?>

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');

    body,
    p,
    b,
    h1,
    h2,
    h3,
    h4,
    h5,
    h6,
    a {
      font-family: 'Poppins', sans-serif !important;
    }
  </style>

</head>

<!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->

<body>
  <div class="app horizontal-layout">
    <!-- top header -->
    <header class="header header-fixed navbar">
      <div class="brand">
        <!-- logo -->
        <a href="<?= site_url('dashboard') ?>" class="navbar-brand">
          <img src="<?= base_url('assets/images/logo.png'); ?>" alt="">
          <span class="heading-font">
            SIPITUNG 2024
          </span>
        </a>
        <!-- /logo -->
      </div>

      <ul class="nav navbar-nav navbar-right">
        <li class="off-right">
          <a href="javascript:;" data-toggle="dropdown">
            <img src="<?= base_url('assets/images/avatar.jpg'); ?>" class="header-avatar img-circle" alt="user" title="user">
            <span class="hidden-xs ml10"><?= $this->session->userdata('fullname'); ?></span>
            <i class="fa fa-angle-down hidden-xs"></i>
          </a>
          <ul class="dropdown-menu animated fadeInRight">
            <li>
              <a href="<?= site_url('auth/logout') ?>">Logout</a>
            </li>
          </ul>
        </li>
      </ul>
    </header>
    <!-- /top header -->

    <section class="layout">
      <!-- main content -->
      <section class="main-content">

        <!-- content wrapper -->
        <div class="content-wrap">
          <!-- inner content wrapper -->
          <div class="wrapper">
            <?= isset($content) ? $this->load->view($content) : ''; ?>
          </div>
        </div>
        <!-- /content wrapper -->

      </section>
      <!-- /main content -->
    </section>
  </div>


  <!-- build:js({.tmp,app}) scripts/app.min.js -->
  <script src="<?= base_url('assets/vendor/jquery/dist/jquery.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/bootstrap/dist/js/bootstrap.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/slimScroll/jquery.slimscroll.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/jquery.easing/jquery.easing.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/jquery_appear/jquery.appear.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/jquery.placeholder.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/fastclick/lib/fastclick.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/select2/dist/js/select2.min.js'); ?>"></script>
  <!-- endbuild -->

  <!-- page level scripts -->
  <script src="<?= base_url('assets/vendor/blockUI/jquery.blockUI.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/chosen_v1.4.0/chosen.jquery.min.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/datatables/jquery.dataTables.min.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/datatables/buttons.dataTables.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/datatables/dataTables.bootstrap.min.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/datatables/responsive/dataTables.responsive.min.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/datatables/responsive/responsive.bootstrap.min.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/moment/moment.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/jquery-ui.custom.min.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/fullcalendar/dist/fullcalendar.min.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/bootstrap-daterangepicker/daterangepicker.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/bootstrap-datepicker/dist/js/bootstrap-datepicker.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/jt.timepicker/jquery.timepicker.min.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/mjolnic-bootstrap-colorpicker/dist/js/bootstrap-colorpicker.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/bootstrap-colorpalette/js/bootstrap-colorpalette.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/calendar-gc/dist/calendar-gc.min.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/typeahead/typeahead.min.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/sweetalert2/dist/sweetalert2.min.js'); ?>"></script>
  <!-- /page level scripts -->

  <!-- template scripts -->
  <script src="<?= base_url('assets/scripts/offscreen.js'); ?>"></script>
  <script src="<?= base_url('assets/scripts/main.js'); ?>"></script>
  <!-- /template scripts -->

  <!-- page script -->
  <script src="<?= base_url('assets/scripts/bootstrap-datatables.js'); ?>"></script>
  <script src="<?= base_url('assets/scripts/datatables.js'); ?>"></script>
  <script src="<?= base_url('assets/scripts/buttons.js'); ?>"></script>
  <script src="<?= base_url('assets/scripts/general.js'); ?>"></script>
  <script src="<?= base_url('assets/scripts/pickers.js'); ?>"></script>
  <!-- /page script -->


  <script src="<?= base_url('assets/vendor/tinymce/tinymce.min.js'); ?>"></script>
  <script src="<?= base_url('assets/app.js'); ?>"></script>

  <!-- add script -->
  <script>
    $(".select2").select2({
      width: '100%',
      theme: 'bootstrap',
    });
  </script>


  <?= isset($js) ? $this->load->view($js) : ''; ?>

</body>

</html>