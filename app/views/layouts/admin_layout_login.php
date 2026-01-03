<?php 
$this->render('templates/admin/layout/header-login', $sub_content);

$this->render($content, $sub_content);

$this->render('templates/admin/layout/footer-login');
?>