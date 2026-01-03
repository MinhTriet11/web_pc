<?php 
class Auth extends Controller {

    public $data = [];

    public $auth_model;

    public function __construct()
    {
        $this->auth_model = $this->model('AuthModel');
    }

    public function index(){
        $request = new Request();
        $this->data['sub_content']['msg'] = $request->showErrors('msg', 'msg_type');
        $this->data['sub_content']['page_title']= 'Đăng nhập';
        $this->data['content'] = 'auth/login';
        $this->render('layouts/client_layout_login', $this->data);
    }

    public function handleLogin(){
        $request = new Request();
        if ($request->isPost()){
            $body = $request->getFields();
            if (empty($body['email']) || empty($body['password'])){
                Session::flash('msg', 'Vui lòng nhập email và mật khẩu');
                Session::flash('msg_type', 'danger');
            }else{
                //lay du lieu
                $user = $this->auth_model->getUser(['email' => $body['email']]);
                if (!$user){
                    Session::flash('msg', 'Không tìm thấy tài khoản');
                    Session::flash('msg_type', 'danger');
                }else{
                    $passwordHash = $user['MatKhau'];
                    $checkPass = Hash::check($body['password'], $user['MatKhau']);
                    if (!$checkPass){
                        Session::flash('msg', 'Sai tài khoản hoặc mật khẩu');
                        Session::flash('msg_type', 'danger');
                    }else{
                        if ($user['TrangThai'] == 0){
                            Session::flash('msg', 'Tài khoản bị khóa, vui lòng liên hệ shop');
                            Session::flash('msg_type', 'danger');
                        }else{
                            $dataToken = [
                                'token_login' => sha1(uniqid().time()),
                                'client_id' => $user['MaKhachHang']
                            ];
                            $query = $this->auth_model->addToken($dataToken);
                            Session::data('login_token_client', $dataToken);
                            if ($query){
                                header("Location: "._WEB_ROOT);
                                exit();
                            }
                        }
                    }
                }

            }
        }
        header("Location: dang-nhap.html");
        exit;
    }

    public function logout(){
        $request = new Request();
        if($request->isLogin('login_token_client')){
            $delete = Session::delete('login_token_client');
            if ($delete){
                Session::flash('msg', 'Đăng xuất thành công');
                Session::flash('msg_type', 'success');
                $this->data['content'] = 'auth/login';
                header("Location:" ._WEB_ROOT . "/dang-nhap.html");
                exit();
            }  
        }
        // Session::flash('msg', 'Lỗi hệ thống vui lòng thử lại sau');
        // Session::flash('msg_type', 'danger');
        // header("Location: dashboard");
        // exit;
    }

    public function register(){
        $request = new Request();
        $this->data['sub_content']['msg'] = $request->showErrors('msg', 'msg_type');
        $this->data['sub_content']['page_title']= 'Đăng ký';
        $this->data['content'] = 'auth/register';
        $this->render('layouts/client_layout_login', $this->data);
    }

    public function handleRegister(){
        $request = new Request();
        if ($request->isPost()){
            $body = $request->getFields();
            if (empty($body['email']) || empty($body['password']) || empty($body['fullname']) || empty($body['phone']) || empty($body['confirm-password'])){
                Session::flash('msg', 'Vui lòng nhập đầy đủ dữ liệu');
                Session::flash('msg_type', 'danger');
            }elseif(($this->auth_model->countUser(['email'=>$body['email']])>0)){
                Session::flash('msg', 'Email đã tồn tại');
                Session::flash('msg_type', 'danger');
            }elseif( $body['password'] != $body['confirm-password']){
                Session::flash('msg', 'Mật khẩu không hợp lệ');
                Session::flash('msg_type', 'danger');
            }else{
                $password = Hash::make($body['password']);
                $dataInsert = [
                    'HoTen' => $body['fullname'],
                    'Email' => $body['email'],
                    'SoDienThoai' =>$body['phone'],
                    'MatKhau' => $password,
                    'NgayTao' => Date("Y-m-d H:i:s")
                ];
                $this->auth_model->addUser($dataInsert);
                Session::flash('msg', 'Đăng ký tài khoản thành công');
                Session::flash('msg_type', 'success');
            }
            header("Location: dang-ky.html");
            exit;
        }
    }

    public function forgot(){
        $this->data['sub_content']['page_title']= 'Quên mật khẩu';
        $this->data['content'] = 'auth/forgot';
        $this->render('layouts/client_layout_login', $this->data);
    }

    public function reset(){
        $this->data['sub_content']['page_title']= 'Đặt lại mật khẩu';
        $this->data['content'] = 'auth/reset';
        $this->render('layouts/client_layout_login', $this->data);
    }
}

?>