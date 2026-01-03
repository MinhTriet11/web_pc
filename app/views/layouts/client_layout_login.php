<?php 
$this->render('templates/client/layout/header-login', $sub_content);

$this->render($content, $sub_content);

$this->render('templates/client/layout/footer-login');
?>