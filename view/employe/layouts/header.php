<?php
define('URL', 'http://localhost/company_app/');
require_once dirname(__DIR__, 3) . '/functions/helpers.php';
session_start();
if (empty($_SESSION['employee'])) {
    Redirct("view/employe/auth/login.php");
    exit;
}
?>
<!DOCTYPE html>

<html
  lang="en"
  class="light-style layout-navbar-fixed layout-menu-fixed layout-compact"
  dir="rtl"
  data-theme="theme-default"
  data-assets-path="<?= Assets("admin/assets/") ?>"
  data-template="vertical-menu-template">

<head>
  <meta charset="utf-8" />
  <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title>داشبورد - تجزیه و تحلیل | Vuexy - قالب مدیریت بوت استرپ</title>

  <meta name="description" content="" />

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="<?= Assets("admin/assets/img/favicon/favicon.ico") ?>" />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&ampdisplay=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="<?= Assets("admin/assets/fonts/yekan/stylesheet.css") ?>">

  <!-- Icons -->
  <link rel="stylesheet" href="<?= Assets("admin/assets/vendor/fonts/fontawesome.css") ?>" />
  <link rel="stylesheet" href="<?= Assets("admin/assets/vendor/fonts/tabler-icons.css") ?>" />
  <link rel="stylesheet" href="<?= Assets("admin/assets/vendor/fonts/flag-icons.css") ?>" />

  <!-- Core CSS -->
  <link rel="stylesheet" href="<?= Assets("admin/assets/vendor/css/rtl/core.css") ?>" class="template-customizer-core-css" />
  <link rel="stylesheet" href="<?= Assets("admin/assets/vendor/css/rtl/theme-default.css") ?>" class="template-customizer-theme-css" />
  <link rel="stylesheet" href="<?= Assets("admin/assets/css/demo.css") ?>" />

  <!-- Vendors CSS -->
  <link rel="stylesheet" href="<?= Assets("admin/assets/vendor/libs/node-waves/node-waves.css") ?>" />
  <link rel="stylesheet" href="<?= Assets("admin/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css") ?>" />
  <link rel="stylesheet" href="<?= Assets("admin/assets/vendor/libs/typeahead-js/typeahead.css") ?>" />
  <link rel="stylesheet" href="<?= Assets("admin/assets/vendor/libs/apex-charts/apex-charts.css") ?>" />
  <link rel="stylesheet" href="<?= Assets("admin/assets/vendor/libs/swiper/swiper.css") ?>" />
  <link rel="stylesheet" href="<?= Assets("admin/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css") ?>" />
  <link rel="stylesheet" href="<?= Assets("admin/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css") ?>" />
  <link rel="stylesheet" href="<?= Assets("admin/assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css") ?>" />

  <!-- Page CSS -->
  <link rel="stylesheet" href="<?= Assets("admin/assets/vendor/css/pages/cards-advance.css") ?>" />

  <!-- Helpers -->
  <script src="<?= Assets("admin/assets/vendor/js/helpers.js") ?>"></script>
  <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
  <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
  <script src="<?= Assets("admin/assets/vendor/js/template-customizer.js") ?>"></script>
  <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
</head>

<body>
  <!-- Layout wrapper -->
  <div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">