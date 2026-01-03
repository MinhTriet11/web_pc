<?php 
if (!defined('_INCODE')) die('Access deined...');
layout('header-login', 'admin');
$token=getBody()['token'];
if(!empty($token)){
    $queryToken=firstRaw("SELECT * FROM users WHERE active_token='$token'");
    if (!empty($queryToken)){
        $userId=$queryToken['id'];
        $dataUpdate=[
            'status'=>1,
            'active_token'=>null
        ];
        $statusUpdate=update('users', $dataUpdate, "id=$userId");
        if ($statusUpdate){
            setFalshData('msg', 'Kích hoạt tài khoản thành công! Vui lòng đăng nhập tài khoản');
            setFalshData('msg_type', 'success');
        }else{
            setFalshData('msg', 'Kích hoạt tài khoản không thành công');
            setFalshData('msg_type', 'danger');
        }
        redirect('admin?module=auth&action=login');
    }else{
        getMsg('Liên kết đã tồn tại hoặc hết hạn', 'danger');
    }
}else{
    getMsg('Liên kết đã tồn tại hoặc hết hạn', 'danger');
}
layout('footer-login', 'admin');
?>