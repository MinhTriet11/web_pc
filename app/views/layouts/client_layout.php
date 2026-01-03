<?php 
$this->render('templates/client/layout/header', $sub_content);

if (!empty($dataProduct)){
    $this->render($content, $sub_content, $dataProduct);
}else{
    $this->render($content, $sub_content);
}


$this->render('templates/client/layout/footer');
?>