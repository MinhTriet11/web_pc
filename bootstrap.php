<?php 
date_default_timezone_set('Asia/Ho_Chi_Minh');
$dir_root = str_replace('\\', '/', __DIR__);

define('_DIR_ROOT', $dir_root);

//xu ly http root
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']=='on'){
    $web_root = 'https://'.$_SERVER['HTTP_HOST'];
}else{
    $web_root = 'http://'.$_SERVER['HTTP_HOST'];
}

$folder = str_replace(strtolower($_SERVER['DOCUMENT_ROOT']), '', strtolower(_DIR_ROOT));


$web_root = $web_root. $folder;

define('_WEB_ROOT', $web_root);
define('_WEB_ROOT_ADMIN', $web_root.'/admin');

$config_dir = scandir('config');

if (!empty($config_dir)){
    foreach ($config_dir as $item){
        if ($item!='.' && $item!='..' && file_exists('config/'.$item)){
            require_once 'config/'.$item;
        }
    }
}

require_once 'core/Session.php';
//Load PHP Mailer
require_once 'core/mailer/Exception.php';
require_once 'core/mailer/PHPMailer.php';
require_once 'core/mailer/SMTP.php';

//kiem tra config va load database
if (!empty($config['database'])){
    $db_config = array_filter($config['database'], function($value){
        return $value !== null;
    }); //neu ko co function($value) callback , thi key pass se bi loai bo vi rong

    if (!empty($db_config)){
        require_once 'core/Connection.php';
        require_once 'core/Database.php';
    }
}
require_once 'core/Mail.php';
require_once 'core/Hash.php';
require_once 'core/Pagination.php';
require_once 'core/Model.php';
require_once 'core/Route.php';
require_once 'app/App.php';
require_once 'core/Controller.php'; //load base controller

require_once 'core/Request.php';
