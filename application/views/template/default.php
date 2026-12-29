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

<body class="hold-transition skin-red layout-top-nav">

  <div class="app">
    <!-- top header -->
    <header class="header header-fixed navbar">
      <div class="brand">
        <!-- toggle offscreen menu -->
        <a href="javascript:;" class="off-left visible-xs" data-toggle="offscreen" data-move="ltr"><i class="fa fa-bars"></i></a>
        <!-- /toggle offscreen menu -->

        <!-- logo -->
        <a href="<?= site_url('dashboard') ?>" class="navbar-brand">
          <img src="<?= base_url('assets/images/logo.png'); ?>" alt="">
          <span class="heading-font">
            SIPITUNG 2024
          </span>
        </a>
        <!-- /logo -->
      </div>

      <ul class="nav navbar-nav">
        <li class="hidden-xs">
          <!-- toggle small menu -->
          <a href="javascript:;" class="toggle-sidebar">
            <i class="fa fa-bars"></i>
          </a>
          <!-- /toggle small menu -->
        </li>
      </ul>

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
      <!-- sidebar menu -->
      <aside class="sidebar offscreen-left">
        <!-- main navigation -->
        <nav class="main-navigation" data-height="auto" data-size="6px" data-distance="0" data-rail-visible="true" data-wheel-step="10">
          <p class="nav-title">MENU</p>
          <ul class="nav">
            <!-- dashboard -->
            <li>
              <a href="<?= site_url('dashboard') ?>">
                <i class="fa fa-home"></i>
                <span>Dashboard</span>
              </a>
            </li>
            <!-- /dashboard -->

            <!-- Manajemen Tim -->
            <li>
              <a href="javascript:;">
                <i class="toggle-accordion"></i>
                <i class="fa fa-group"></i>
                <span>Manajemen Tim</span>
              </a>
              <ul class="sub-menu">
                <!-- daftar personil -->
                <li>
                  <a href="javascript:;">
                    <i class="toggle-accordion"></i>
                    <span>Personil</span>
                  </a>
                  <ul class="sub-menu">
                    <li>
                      <a href="<?= site_url('manajemen_tim/personil') ?>">
                        <span>Daftar Personil</span>
                      </a>
                    </li>
                    <!-- laporan -->
                    <li>
                      <a href="javascript:;">
                        <i class="toggle-accordion"></i>
                        <span>Laporan Rekap</span>
                      </a>
                      <ul class="sub-menu">
                        <li>
                          <a href="<?= site_url('dashboard/onprogres') ?>">
                            <span>Kecamatan</span>
                          </a>
                        </li>
                        <li>
                          <a href="<?= site_url('dashboard/onprogres') ?>">
                            <span>Kelurahan/Desa</span>
                          </a>
                        </li>
                      </ul>
                    </li>
                    <!-- /laporan -->
                  </ul>
                </li>
                <!-- /daftar personil -->

                <!-- daftar tim -->
                <li>
                  <a href="<?= site_url('manajemen_tim/tim') ?>">
                    <span>Daftar Tim</span>
                  </a>
                </li>
                <!-- /daftar tim -->
              </ul>
            </li>
            <!-- /Manajemen Tim -->

            <!-- Data Pemilih  -->
            <li>
              <a href="javascript:;">
                <i class="toggle-accordion"></i>
                <i class="fa fa-indent"></i>
                <span>Data Pemilih</span>
              </a>
              <ul class="sub-menu">
                <li>
                  <a href="<?= site_url('data_pemilih/dpt') ?>">
                    <span>DPT</span>
                  </a>
                </li>
                <!-- laporan -->
                <li>
                  <a href="javascript:;">
                    <i class="toggle-accordion"></i>
                    <span>Laporan Rekap</span>
                  </a>
                  <ul class="sub-menu">
                    <li>
                      <a href="<?= site_url('dashboard/onprogres') ?>">
                        <span>Kecamatan</span>
                      </a>
                    </li>
                    <li>
                      <a href="<?= site_url('dashboard/onprogres') ?>">
                        <span>Kelurahan/Desa</span>
                      </a>
                    </li>
                  </ul>
                </li>
                <!-- /laporan -->
              </ul>
            </li>
            <!-- /Data Pemilih  -->

            <!-- Agenda  -->
            <li>
              <a href="javascript:;">
                <i class="toggle-accordion"></i>
                <i class="fa fa-calendar"></i>
                <span>Agenda</span>
              </a>
              <ul class="sub-menu">
                <li>
                  <a href="<?= site_url('agenda/daftar') ?>">
                    <span>Daftar Agenda</span>
                  </a>
                </li>
                <li>
                  <a href="<?= site_url('agenda/kategori') ?>">
                    <span>Kategori</span>
                  </a>
                </li>
                <li>
                  <a href="<?= site_url('agenda/kalender') ?>">
                    <span>Kalender</span>
                  </a>
                </li>

                <!-- laporan -->
                <li>
                  <a href="javascript:;">
                    <i class="toggle-accordion"></i>
                    <span>Laporan Rekap</span>
                  </a>
                  <ul class="sub-menu">
                    <li>
                      <a href="<?= site_url('dashboard/onprogres') ?>">
                        <span>Kecamatan</span>
                      </a>
                    </li>
                    <li>
                      <a href="<?= site_url('dashboard/onprogres') ?>">
                        <span>Kelurahan/Desa</span>
                      </a>
                    </li>
                  </ul>
                </li>
                <!-- /laporan -->
              </ul>
            </li>
            <!-- /Agenda  -->

            <!-- Logistik  -->
            <?php if (group(array('1', '2', '4'))): ?>
              <li>
                <a href="javascript:;">
                  <i class="toggle-accordion"></i>
                  <i class="fa fa-truck"></i>
                  <span>Logistik</span>
                </a>
                <ul class="sub-menu">
                  <li>
                    <a href="<?= site_url('logistik/pemesanan') ?>">
                      <span>Pemesanan Barang</span>
                    </a>
                  </li>
                  <li>
                    <a href="<?= site_url('logistik/persediaan') ?>">
                      <span>Persediaan Barang</span>
                    </a>
                  </li>
                  <li>
                    <a href="<?= site_url('logistik/pengeluaran') ?>">
                      <span>Pengeluaran Barang</span>
                    </a>
                  </li>
                  <li>
                    <a href="<?= site_url('logistik/kategori') ?>">
                      <span>Kategori Barang</span>
                    </a>
                  </li>
                  <li>
                    <a href="<?= site_url('logistik/satuan') ?>">
                      <span>Satuan Barang</span>
                    </a>
                  </li>
                </ul>
              </li>
            <?php endif; ?>
            <!-- /Logistik  -->

            <!-- Survei  -->
            <!-- <li>
              <a href="javascript:;">
                <i class="toggle-accordion"></i>
                <i class="fa fa-check-square-o"></i>
                <span>Survei</span>
              </a>
              <ul class="sub-menu">
                <li>
                  <a href="<#?php //echo site_url('survei/daftar') ?>">
                    <span>Daftar Survei</span>
                  </a>
                </li>
              </ul>
            </li> -->
            <!-- /Survei  -->

            <!-- DTDC  -->
            <?php if (group(array('1', '2', '3'))): ?>
              <li>
                <a href="javascript:;">
                  <i class="toggle-accordion"></i>
                  <i class="fa fa-flag"></i>
                  <span>DTDC</span>
                </a>
                <ul class="sub-menu">
                  <li>
                    <a href="<?= site_url('dtdc/daftar') ?>">
                      <span>Daftar DTDC</span>
                    </a>
                  </li>
                  <!-- laporan -->
                  <li>
                    <a href="javascript:;">
                      <i class="toggle-accordion"></i>
                      <span>Laporan Rekap</span>
                    </a>
                    <ul class="sub-menu">
                      <li>
                        <a href="<?= site_url('dtdc/rekap_kecamatan') ?>">
                          <span>Kecamatan</span>
                        </a>
                      </li>
                      <li>
                        <a href="<?= site_url('dtdc/rekap_kelurahan') ?>">
                          <span>Kelurahan/Desa</span>
                        </a>
                      </li>
                      <li>
                        <a href="<?= site_url('dtdc/rekap_tps') ?>">
                          <span>TPS</span>
                        </a>
                      </li>
                      <li>
                        <a href="<?= site_url('dtdc/rekap_inputer') ?>">
                          <span>Inputer</span>
                        </a>
                      </li>
                    </ul>
                  </li>
                  <!-- /laporan -->
                </ul>
              </li>
            <?php endif; ?>
            <!-- /DTDC  -->

            <!-- Perhitungan  -->
            <li>
              <a href="javascript:;">
                <i class="toggle-accordion"></i>
                <i class="fa fa-line-chart"></i>
                <span>Perhitungan</span>
              </a>
              <ul class="sub-menu">
                <!-- Real Count -->
                <li>
                  <a href="javascript:;">
                    <i class="toggle-accordion"></i>
                    <span>Real Count</span>
                  </a>
                  <ul class="sub-menu">
                    <li>
                      <a href="<?= site_url('perhitungan/dashboard_rc') ?>">
                        <span>Dashboard</span>
                      </a>
                    </li>
                    <?php if (group(array('1'))): ?>
                      <li>
                        <a href="<?= site_url('perhitungan/perhitungan_rc') ?>">
                          <span>Perolehan Suara</span>
                        </a>
                      </li>
                    <?php endif; ?>
                    <!-- laporan -->
                    <li>
                      <a href="javascript:;">
                        <i class="toggle-accordion"></i>
                        <span>Laporan Rekap</span>
                      </a>
                      <ul class="sub-menu">
                        <li>
                          <a href="<?= site_url('perhitungan/rekap_perhitungan_rc') ?>">
                            <span>Perhitungan Suara</span>
                          </a>
                        </li>
                        <li>
                          <a href="<?= site_url('perhitungan/rekap_pengiriman_rc') ?>">
                            <span>Pengiriman Suara</span>
                          </a>
                        </li>
                      </ul>
                    </li>
                    <!-- /laporan -->
                  </ul>
                </li>
                <!-- //Real Count -->

                <!-- Quick Count -->
                <li>
                  <a href="javascript:;">
                    <i class="toggle-accordion"></i>
                    <span>Quick Count</span>
                  </a>
                  <ul class="sub-menu">
                    <li>
                      <a href="<?= site_url('perhitungan/dashboard_qc') ?>">
                        <span>Dashboard</span>
                      </a>
                    </li>
                    <!-- <#?php if (group(array('1'))): ?>
                      <li>
                        <a href="<#?= site_url('perhitungan/perhitungan_qc') ?>">
                          <span>Perolehan Suara</span>
                        </a>
                      </li>
                    <#?php endif; ?> -->
                    <!-- laporan -->
                    <li>
                      <a href="javascript:;">
                        <i class="toggle-accordion"></i>
                        <span>Laporan Rekap</span>
                      </a>
                      <ul class="sub-menu">
                        <li>
                          <a href="<?= site_url('perhitungan/rekap_perhitungan_qc') ?>">
                            <span>Perhitungan Suara</span>
                          </a>
                        </li>
                        <li>
                          <a href="<?= site_url('perhitungan/rekap_pengiriman_qc') ?>">
                            <span>Pengiriman Suara</span>
                          </a>
                        </li>
                      </ul>
                    </li>
                    <!-- /laporan -->
                  </ul>
                </li>
                <!-- //Quick Count -->
              </ul>
            </li>
            <!-- /Perhitungan  -->

            <!-- Manajemen Isu  -->
            <li>
              <a href="javascript:;">
                <i class="toggle-accordion"></i>
                <i class="fa fa-comments-o"></i>
                <span>Manajemen Isu</span>
              </a>
              <ul class="sub-menu">
                <li>
                  <a href="<?= site_url('manajemen_isu/daftar') ?>">
                    <span>Daftar Isu</span>
                  </a>
                </li>
                <li>
                  <a href="<?= site_url('manajemen_isu/kategori') ?>">
                    <span>Kategori Isu</span>
                  </a>
                </li>
              </ul>
            </li>
            <!-- /Manajemen Isu  -->

            <!-- Master Data  -->
            <?php if (group(array('1'))): ?>
              <li>
                <a href="javascript:;">
                  <i class="toggle-accordion"></i>
                  <i class="fa fa-dropbox"></i>
                  <span>Master Data</span>
                </a>
                <ul class="sub-menu">
                  <li>
                    <a href="<?= site_url('data/kecamatan') ?>">
                      <span>Kecamatan</span>
                    </a>
                  </li>
                  <li>
                    <a href="<?= site_url('data/kelurahan') ?>">
                      <span>Kelurahan</span>
                    </a>
                  </li>
                  <li>
                    <a href="<?= site_url('data/tps') ?>">
                      <span>TPS</span>
                    </a>
                  </li>
                  <li>
                    <a href="<?= site_url('data/calon') ?>">
                      <span>Calon</span>
                    </a>
                  </li>
                </ul>
              </li>
              <!-- /Master Data  -->

              <!-- Users  -->
              <li>
                <a href="javascript:;">
                  <i class="toggle-accordion"></i>
                  <i class="fa fa-users"></i>
                  <span>Users</span>
                </a>
                <ul class="sub-menu">
                  <li>
                    <a href="<?= site_url('users/daftar') ?>">
                      <span>Daftar User</span>
                    </a>
                  </li>
                </ul>
              </li>
            <?php endif; ?>
            <!-- /Users  -->

            <!-- Logout -->
            <li>
              <a href="<?= site_url('auth/logout') ?>">
                <i class="fa fa-sign-out"></i>
                <span>Logout</span>
              </a>
            </li>
            <!-- /Logout -->
          </ul>
        </nav>
      </aside>
      <!-- /sidebar menu -->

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


        <a class="exit-offscreen"></a>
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