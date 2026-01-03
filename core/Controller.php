<?php 
class Controller{
    public function model($model, $admin = ''){
        if (!empty($admin)){
            if (file_exists( _DIR_ROOT.'/app/models/'.$admin.'/'.$model.'.php')){
                require_once _DIR_ROOT.'/app/models/'.$admin.'/'.$model.'.php';
                if (class_exists($model)){
                    $model = new $model();
                    return $model;
                    // var_dump($model);
                }
                
            }
        }else{
            if (file_exists( _DIR_ROOT.'/app/models/'.$model.'.php')){
                require_once _DIR_ROOT.'/app/models/'.$model.'.php';
                if (class_exists($model)){
                    $model = new $model();
                    return $model;
                }
                
            }
        }
        return false;
    }

    public function render ($view, $data=[], $Product = []){
        if (file_exists(_DIR_ROOT.'/app/views/'.$view.'.php')){
            if (!empty($Product)){
                $dataProduct = $Product;
            }
            extract($data);  //biến các phần tử của mảng thành biến cục bộ
            require_once _DIR_ROOT.'/app/views/'.$view.'.php';
        }
    }


    public function getCate(){
        $cate = $this->model('CategoryModel', 'admin');
        if(is_object($cate)){
            return $cate->getCountCate();
        }else{
            return false;
        }
    }

    public function getProduct($offset = '', $limit = '', $keyword = '', $cate_id = ''){
        
        $product = $this->model('ProductModel', 'admin');
        if(is_object($product)){
            return $product->getProduct($offset, $limit, $keyword, $cate_id);
        }else{
            return false;
        }
    }


    public function getProductDetail($dataId = []){
        
        $product = $this->model('ProductModel', 'admin');
        if(is_object($product)){
            return $product->getDetailProduct($dataId);
        }else{
            return false;
        }
    }

    public function getCountPro($keyword = '', $cate_id = ''){
        $product = $this->model('ProductModel', 'admin');
        if(is_object($product)){
            return $product->countPro($keyword, $cate_id);
        }else{
            return false;
        }
    }

    //dem so san pham trong chitietgiohang
    public function countProCart($data){
        $cart = $this->model('CartModel');
        if(is_object($cart)){
            return $cart->getCountDetailCart($data);
        }else{
            return false;
        }
    }

}

?>