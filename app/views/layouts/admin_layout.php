<?php 
$this->render('templates/admin/layout/header', $sub_content);
$this->render('templates/admin/layout/sidebar', $sub_content);
$this->render('templates/admin/layout/breadcrumb', $sub_content);

$this->render($content, $sub_content);

$this->render('templates/admin/layout/footer');
?>