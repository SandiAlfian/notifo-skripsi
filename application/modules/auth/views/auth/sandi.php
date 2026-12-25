<!DOCTYPE html>
<html>

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">

  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= isset($title) ? $title : 'CUSTOMER EMERGENCY RESPONSE'; ?></title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">


  <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap/dist/css/bootstrap.min.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/styles/font-awesome.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/styles/themify-icons.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/styles/animate.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/styles/sublime.css'); ?>">

  <!-- page level plugin styles -->
  <link rel="stylesheet" href="<?= base_url('assets/vendor/chosen_v1.4.0/chosen.min.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/datatables/dataTables.bootstrap.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/fullcalendar/dist/fullcalendar.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap-datepicker/dist/css/bootstrap-datepicker3.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/jt.timepicker/jquery.timepicker.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/mjolnic-bootstrap-colorpicker/dist/css/bootstrap-colorpicker.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap-daterangepicker/daterangepicker-bs3.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap-colorpalette/css/bootstrap-colorpalette.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/vendor/select2/select2.min.css'); ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/vendor/select2/select2-bootstrap.css'); ?>" />
  <!-- /page level plugin styles -->

  <script src="<?= base_url('assets/vendor/modernizr.js'); ?>"></script>


  <meta name="msapplication-TileColor" content="#ffffff">
  <meta name="theme-color" content="#ffffff">

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');

    body,
    p,
    h1,
    h2,
    h3,
    h4,
    h5,
    h6,
    a,
    span {
      font-family: 'Poppins', sans-serif !important;
    }
  </style>

  <?= isset($style) ? $this->load->view($style) : ''; ?>
</head>

<body class="bg-primary">

  <div class="cover" style="background-image: url(<?= base_url('assets/images/cover.jpg') ?>)"></div>

  <div class="overlay bg-primary"></div>

  <div class="center-wrapper">
    <div class="center-content">
      <div class="row no-m">
        <div class="col-xs-10 col-xs-offset-1 col-sm-6 col-sm-offset-3 col-md-4 col-md-offset-4">
          <section class="panel bg-white no-b">
            <h1 class="text-center p25">RESET PASSWORD</h1>
            <?php if ($this->session->flashdata('flashconfirm')): ?>
              <div class="alert alert-success alert-dismissable m10">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <?php echo $this->session->flashdata('flashconfirm'); ?>
              </div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('flasherror')): ?>
              <div class="alert alert-warning alert-dismissable m10">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <?php echo $this->session->flashdata('flasherror'); ?>
              </div>
            <?php endif; ?>
            <div class="p15">
              <?= form_open('auth/reset'); ?>
              <input type="email" class="form-control input-lg mb25" placeholder="Email" name="email" id="email" autofocus>

              <div>
                <button class="btn btn-primary btn-lg btn-block" type="submit" <i class="fa fa-key"></i> Password Baru</button>
              </div>
              <?= form_close(); ?>
            </div>
          </section>
        </div>
      </div>

    </div>
  </div>

  <script src="<?= base_url('assets/vendor/jquery/dist/jquery.js'); ?>"></script>
  <script src="<?= base_url('assets/vendor/bootstrap/dist/js/bootstrap.js'); ?>"></script>
</body>

</html>