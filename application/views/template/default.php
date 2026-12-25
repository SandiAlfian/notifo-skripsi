<!DOCTYPE html>
<html>

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= isset($title) ? $title : 'NOTIFO | OUTAGE NOTIFICATION'; ?></title>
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
  <link rel="apple-touch-icon" sizes="57x57" href="<?= base_url('assets/favicon') ?>/apple-icon-57x57.png">
  <link rel="apple-touch-icon" sizes="60x60" href="<?= base_url('assets/favicon') ?>/apple-icon-60x60.png">
  <link rel="apple-touch-icon" sizes="72x72" href="<?= base_url('assets/favicon') ?>/apple-icon-72x72.png">
  <link rel="apple-touch-icon" sizes="76x76" href="<?= base_url('assets/favicon') ?>/apple-icon-76x76.png">
  <link rel="apple-touch-icon" sizes="114x114" href="<?= base_url('assets/favicon') ?>/apple-icon-114x114.png">
  <link rel="apple-touch-icon" sizes="120x120" href="<?= base_url('assets/favicon') ?>/apple-icon-120x120.png">
  <link rel="apple-touch-icon" sizes="144x144" href="<?= base_url('assets/favicon') ?>/apple-icon-144x144.png">
  <link rel="apple-touch-icon" sizes="152x152" href="<?= base_url('assets/favicon') ?>/apple-icon-152x152.png">
  <link rel="apple-touch-icon" sizes="180x180" href="<?= base_url('assets/favicon') ?>/apple-icon-180x180.png">
  <link rel="icon" type="image/png" sizes="192x192" href="<?= base_url('assets/favicon') ?>/android-icon-192x192.png">
  <link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('assets/favicon') ?>/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="96x96" href="<?= base_url('assets/favicon') ?>/favicon-96x96.png">
  <link rel="icon" type="image/png" sizes="16x16" href="<?= base_url('assets/favicon') ?>/favicon-16x16.png">
  <link rel="manifest" href="<?= base_url('assets/favicon') ?>/manifest.json">
  <meta name="msapplication-TileColor" content="#ffffff">
  <meta name="msapplication-TileImage" content="<?= base_url('assets/favicon') ?>/ms-icon-144x144.png">
  <meta name="theme-color" content="#ffffff">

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

<body class="hold-transition layout-top-nav">

  <div class="app">
    <!-- top header -->
    <header class="header header-fixed navbar">
      <div class="brand">
        <!-- toggle offscreen menu -->
        <a href="javascript:;" class="ti-menu off-left visible-xs" data-toggle="offscreen" data-move="ltr"></a>
        <!-- /toggle offscreen menu -->

        <!-- logo -->
        <a href="<?= site_url('dashboard') ?>" class="navbar-brand">
          <img width="50px" src="<?= base_url('assets/images/logo-pln.png') ?>" alt="PLN">
          <span class="heading-font">
            N O T I F O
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
              <a href="#" data-toggle="modal" data-target="#modal-ganti-password" id="gantiPassword">Ganti Password</a>
            </li>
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
            <!-- Dashboard  -->
            <li>
              <a href="<?= site_url('dashboard') ?>">
                <i class="fa fa-dashboard"></i>
                <span>Dashboard</span>
              </a>
            </li>

            <li>
              <a href="<?= site_url('monitoring') ?>">
                <i class="fa fa-desktop"></i>
                <span>Monitoring</span>
              </a>
            </li>
            <!-- /Dashboard  -->

            <!-- Gangguan  -->
            <li>
              <a href="javascript:;">
                <i class="toggle-accordion"></i>
                <i class="fa fa-warning"></i>
                <span>Gangguan</span>
              </a>
              <ul class="sub-menu">
                <li>
                  <a href="<?= site_url('gangguan/laporan') ?>">
                    <span>Laporan Gangguan</span>
                  </a>
                </li>
                <li>
                  <a href="<?= site_url('gangguan/laporan_masyarakat') ?>">
                    <span>Laporan Masyarakat</span>
                  </a>
                </li>
              </ul>
            </li>
            <!-- /Gangguan  -->

            <!-- Pelanggan  -->
            <li>
              <a href="javascript:;">
                <i class="toggle-accordion"></i>
                <i class="fa fa-phone"></i>
                <span>Pelanggan</span>
              </a>
              <ul class="sub-menu">
                <li>
                  <a href="<?= site_url('pelanggan/daftar') ?>">
                    <span>Daftar Pelanggan</span>
                  </a>
                </li>
                <li>
                  <a href="<?= site_url('pelanggan/kategori_pelanggan') ?>">
                    <span>Kategori Pelanggan</span>
                  </a>
                </li>
              </ul>
            </li>
            <!-- /Pelanggan  -->

            <!-- Penyulang  -->
            <li>
              <a href="javascript:;">
                <i class="toggle-accordion"></i>
                <i class="fa fa-plug"></i>
                <span>Penyulang</span>
              </a>
              <ul class="sub-menu">
                <li>
                  <a href="<?= site_url('penyulang/daftar') ?>">
                    <span>Daftar Penyulang</span>
                  </a>
                </li>
              </ul>
            </li>
            <!-- /Penyulang  -->

            <!-- Laporan  -->
            <li>
              <a href="javascript:;">
                <i class="toggle-accordion"></i>
                <i class="fa fa-folder"></i>
                <span>Laporan</span>
              </a>
              <ul class="sub-menu">
                <li>
                  <a href="<?= site_url('laporan/history') ?>">
                    <span>History Gangguan</span>
                  </a>
                </li>
                <li>
                  <a href="<?= site_url('laporan/rekap_pelanggan') ?>">
                    <span>Rekap Pelanggan Terdampak</span>
                  </a>
                </li>
                <li>
                  <a href="<?= site_url('laporan/rekap_penyulang') ?>">
                    <span>Rekap Penyulang Terdampak</span>
                  </a>
                </li>
                <li>
                  <a href="<?= site_url('laporan/rekap_wilayah') ?>">
                    <span>Rekap Wilayah Terdampak</span>
                  </a>
                </li>
                <li>
                  <a href="<?= site_url('laporan/rekap_penyebab') ?>">
                    <span>Rekap Penyebab Gangguan</span>
                  </a>
                </li>
                <li>
                  <a href="<?= site_url('laporan/rekap_pemulihan') ?>">
                    <span>Rekap Pemulihan Gangguan</span>
                  </a>
                </li>
              </ul>
            </li>
            <!-- /Laporan  -->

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

            <!-- Dosen  -->
            <li>
              <a href="javascript:;">
                <i class="toggle-accordion"></i>
                <i class="fa fa-users"></i>
                <span>Data Dosen</span>
              </a>
              <ul class="sub-menu">
                <li>
                  <a href="<?= site_url('data/dosen') ?>">
                    <span>Daftar Dosen</span>
                  </a>
                </li>

              </ul>
            </li>
            <!-- <#?php endif; ?> -->
            <!-- /Users  -->

            <!-- Master Data  -->
            <!-- <#?php if (group(array('1'))): ?> -->
            <li>
              <a href="javascript:;">
                <i class="toggle-accordion"></i>
                <i class="fa fa-dropbox"></i>
                <span>Master Data</span>
              </a>
              <ul class="sub-menu">
                <li>
                  <a href="<?= site_url('data/unit') ?>">
                    <span>Unit</span>
                  </a>
                </li>
                <li>
                  <a href="<?= site_url('data/up3') ?>">
                    <span>UP3</span>
                  </a>
                </li>
                <li>
                  <a href="<?= site_url('data/ulp') ?>">
                    <span>ULP</span>
                  </a>
                </li>
                <li>
                  <a href="<?= site_url('data/daya') ?>">
                    <span>Daya</span>
                  </a>
                </li>
                <li>
                  <a href="<?= site_url('data/segmen') ?>">
                    <span>Segmen</span>
                  </a>
                </li>
                <li>
                  <a href="<?= site_url('data/tarif') ?>">
                    <span>Tarif</span>
                  </a>
                </li>
                <li>
                  <a href="<?= site_url('data/kategori_gangguan') ?>">
                    <span>Gangguan</span>
                  </a>
                </li>
              </ul>
            </li>
            <!-- /Master Data  -->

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

  <div id="modal-ganti-password" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
          <h4 class="modal-title">
            <i class="fa fa-lock"></i> Ganti Password
          </h4>
        </div>
        <div class="modal-body">
          <div id="modal-loader" style="display: none; text-align: center;">
            <!-- ajax loader -->
            <p>Loading...</p>
          </div>
          <div id="ganti-password-content"></div>
        </div>
      </div>
    </div>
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

  <script>
    // MODAL Ganti Pasword
    $(document).on('click', '#gantiPassword', function(e) {
      e.preventDefault();

      $('#ganti-password-content').html(''); // leave this div blank
      $('#modal-loader').show(); // load ajax loader on button click

      $.ajax({
          url: '<?php echo site_url('users/daftar/form_ganti_password'); ?>',
          type: 'POST',
          data: {
            '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
          },
          dataType: 'html'
        })
        .done(function(data) {
          //console.log(data);
          $('#ganti-password-content').html(''); // blank before load.
          $('#ganti-password-content').html(data); // load here
          $('#modal-loader').hide(); // hide loader  
        })
        .fail(function() {
          $('#daftar-content').html('<i class="fa fa-info-circle"></i> Terjadi kesalahan coba lagi...');
          $('#modal-loader').hide();
        });
    });
  </script>

  <?= isset($js) ? $this->load->view($js) : ''; ?>

</body>

</html>