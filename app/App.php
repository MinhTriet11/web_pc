<?php 
class App{
    public $__controller, $__action, $__params, $__routes;

    public static $app;

    function __construct()
    {
        global $routes;

        App::$app = $this;

        $this->__routes = new Route();
        if (!empty($routes['default_controller'])){
            $this->__controller = $routes['default_controller'];
            $this->__action = 'index';
            $this->__params = [];
    
            $this->handleUrl();
        }

    }

    function getUrl(){
        if (!empty($_SERVER['PATH_INFO'])){
            $url = $_SERVER['PATH_INFO'];
        }else{
            $url = '/';
        }
        return $url;
    }

    public function handleUrl(){

        $url = $this->getUrl();

        $url = $this->__routes->handleRoute($url);

        $urlArr = array_filter(explode("/",$url));

        $urlArr = array_values($urlArr);

        $urlCheck = '';

        if (!empty($urlArr)){
            foreach ($urlArr as $key=>$item){
                $urlCheck.=$item.'/';
                $fileCheck = rtrim($urlCheck, '/');
                $fileArr = explode('/',$fileCheck); //tach chuoi
                $fileArr[count($fileArr)-1] = ucfirst($fileArr[count($fileArr)-1]); //ky tu cuoi viet hoa để giống class
                $fileCheck = implode('/', $fileArr); //noi chuoi
                
                if (!empty($urlArr[$key-1])){
                    unset($urlArr[$key-1]);
                }
                
                if(file_exists('app/controllers/'. ($fileCheck) .'.php')){
                    $urlCheck = $fileCheck;
                    break;
                }
            }
        }


        $urlArr = array_values($urlArr);
        
        //xu ly controller
        if (!empty($urlArr[0])){
            $this->__controller = ucfirst($urlArr['0']);
            
        }else{
            $this->__controller = ucfirst($this->__controller);
        }

        if (empty($urlCheck)){
            $urlCheck = $this->__controller;
        }
        if (file_exists('app/controllers/'.$urlCheck.'.php')){
                require_once 'controllers/'.$urlCheck.'.php';
                //kiem tra class $this->__controller ton tai
                if (class_exists($this->__controller)){
                    $this->__controller = new $this->__controller;
                    unset($urlArr[0]);
                }else{
                $this->loadError();
            }
            }else{
                $this->loadError();
            }

        //xu ly action
        if (!empty($urlArr[1])){
            $this->__action = $urlArr[1];
            unset($urlArr[1]);
        }

        //xu ly params
        $this->__params = array_values($urlArr);

        //kiem tra method ton tai
        if (method_exists($this->__controller, $this->__action)){
            call_user_func_array([$this->__controller, $this->__action], $this->__params); //callback: goi phuong thuc action trong class controller truyen vao mang tham so hoặc có thể hiểu là sẽ check method có tồn tại hay ko , nếu có thì sẽ callback bằng hàm call_user... , [$this->__controller, $this->__action]: là lấy method trong class , this->params sẽ là mảng tham số truyền vào method đó;
        }else{
            $this->loadError();
        }
    }

    public function loadError ($name = '404', $data = []){
        extract($data);
        require_once _DIR_ROOT.'/app/errors/'.$name.'.php';
    }
}
?>