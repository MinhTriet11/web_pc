<?php
// if (!defined('_INCODE')) die('Access Deined...');
// autoRemovetoken();
$request = new Request();
if (($request->isLogin())) {
    header("Location: http://localhost/web_t2/admin");
    exit();
} 
?>
<html>
<head>
    <title><?php echo !empty($page_title) ? $page_title:'Dashboard'; ?></title>
    <meta charset="utf-8"/>
    <link rel="stylesheet" href="<?php echo _WEB_ROOT; ?>/app/views/templates/admin/assets/css/adminlte.min.css">
    <link rel="stylesheet" href="<?php echo _WEB_ROOT; ?>/app/views/templates/admin/assets/plugins/fontawesome-free/css/all.min.css">
    <link type="text/css" rel="stylesheet" href="<?php echo _WEB_ROOT ?>/app/views/templates/admin/assets/css/auth.css?ver=<?php echo rand(); ?>"/>
</head>
<body>
<?php
