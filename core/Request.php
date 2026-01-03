<?php
class Request extends Model
{
    public $__error = [];

    public $db;
    public $dataAdmin = [];

    public function __construct()
    {
        $this->db = new Database();
    }

    function where() {}

    function tableFill() {}

    function fieldFill() {}

    public function getMethod()
    {
        return $_SERVER['REQUEST_METHOD'];
    }

    public function isGet()
    {
        if ($this->getMethod() == 'GET') {
            return true;
        }
        return false;
    }

    public function isPost()
    {
        if ($this->getMethod() == 'POST') {
            return true;
        }
        return false;
    }

    public function getFields()
    {
        $dataFields = [];

        if (!empty($_GET)) {
            foreach ($_GET as $key => $value) {
                if (is_array($value)) {
                    $dataFields[$key] = filter_input(INPUT_GET, $key, FILTER_SANITIZE_SPECIAL_CHARS, FILTER_REQUIRE_ARRAY);
                } else {
                    $dataFields[$key] = filter_input(INPUT_GET, $key, FILTER_SANITIZE_SPECIAL_CHARS);
                }
            }
        }

        if (!empty($_POST)) {
            foreach ($_POST as $key => $value) {
                if (is_array($value)) {
                    $dataFields[$key] = filter_input(INPUT_POST, $key, FILTER_SANITIZE_SPECIAL_CHARS, FILTER_REQUIRE_ARRAY);
                } else {
                    $dataFields[$key] = filter_input(INPUT_POST, $key, FILTER_SANITIZE_SPECIAL_CHARS);
                }
            }
        }

        return $dataFields;
    }

    public function showErrors($key, $type = 'type')
    {
        $msg = Session::flash($key);
        $type = Session::flash($type);
        if (!empty($msg)) {
            $error = '<div class="alert alert-' . $type . '" role="alert">
                        ' . $msg . '
                    </div>';
            return $error;
        }
        return false;
    }

    public function isLogin($login_token = 'login_token')
    {
        $checkLogin = false;
        $login_user = Session::data($login_token);
        if (!empty($login_user['token_login'])){
            $tokenLogin = $login_user['token_login'];
            $querySession = $this->db->query("SELECT * FROM tokenlogin WHERE token_login = '$tokenLogin'")->fetch(PDO::FETCH_ASSOC);
            if (!empty($querySession)) {
                $checkLogin = $querySession;
            } else {
                Session::delete($tokenLogin);
            }
        }
        return $checkLogin;
    }

    function autoRemovetoken()
    {
        $dataAdmin = $this->db->query("SELECT * FROM admin WHERE status=1")->fetchAll(PDO::FETCH_ASSOC);
        
        if (!empty($dataAdmin)) {
            
            foreach ($dataAdmin as $admin) {
                $now = date('Y-m-d H:i:s');

                $before = $admin['last_activity'];

                $diff = strtotime($now) - strtotime($before);
                $diff = floor($diff / 60);

                if ($diff>1) {
                    $this->db->deleteData('tokenlogin', ['admin_id' => $admin['MaAdmin']], "admin_id=:admin_id");
                }
            }
        }
    }

    function saveActivity(){
        $admin_id = $this->isLogin()['admin_id'];

        $this->db->updateData('admin', ['last_activity' => date('Y-m-d H:i:s'), 'MaAdmin'=>$admin_id], "MaAdmin=:MaAdmin");
    }
}
