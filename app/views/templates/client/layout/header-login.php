<?php
$request = new Request();
if (($request->isLogin('login_token_client'))) {
    header("Location: "._WEB_ROOT);
    exit();
} 
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng nhập / Đăng ký</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= _WEB_ROOT.'/app/views/templates/client/css/login.css' ?>">
</head>
<body>

  <div class="auth-container">