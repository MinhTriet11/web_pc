<?php 
class Connection{
    private static $instance = null , $con = null;

    private $conn;

    private function __construct($config)
    {
        try {

            //cau hinh dsn
            $dsn = 'mysql:dbname='.$config['db'].';host='.$config['host'];

            $option = [
                PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8',
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ];

            $conn = new PDO($dsn, $config['user'],$config['pass'] ,$option);

            self::$con = $conn;

        } catch (Exception $exception) {
            $mess = $exception->getMessage();
            $data['message'] = $mess;
            $data['file'] = $exception->getFile();
            $data['line'] = $exception->getLine();
            App::$app->loadError('database', $data);
            die();
        }
    }

    public static function getInstance($config){
        if (self::$instance == null){
            $connection = new Connection($config);
            self::$instance = self::$con;
        }

        return self::$instance;
    }
}

?>