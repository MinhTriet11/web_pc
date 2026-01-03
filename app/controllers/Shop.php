<?php
class Shop extends Controller{
    public $data = [];
    public $shop_model;
    public $shopProduct = [];

    private $com_model;

    public function __construct()
    {
        $this->shop_model = $this->model('ShopModel');
        $this->com_model = $this->model('CommentModel', 'admin');

        $this->data['sub_content']['cate'] = $this->getCate();

        if (!empty(Session::data('login_token_client'))){
            $session = Session::data('login_token_client');
            $this->data['sub_content']['countCart'] = $this->countProCart(['MaKhachHang'=>$session['client_id']]);
        }
        
    }

    public function list_shop(){
        $limit = 9;
        $key = '';
        $page = 1;
        $cate_id = 0;

        $request = new Request();

        if ($request->isGet()){
            
            if (!empty($request->getFields()['key'])){
                $key = $request->getFields()['key'];
            }

            if(!empty($request->getFields()['page'])){
                $page = $request->getFields()['page'];
            }

            if (!empty($request->getFields()['cate_id'])){
                $cate_id = $request->getFields()['cate_id'];
            }
        }

        $offset = ($page - 1) * $limit;
        $totalRecords = $this->getCountPro($key, $cate_id);

        $this->shopProduct = $this->getProduct($offset, $limit, $key, $cate_id);
        $pagination = new Pagination($totalRecords, $page, $limit ,_WEB_ROOT.'/cua-hang.html');

        $this->data['sub_content']['pagination'] = $pagination; 
        $this->data['sub_content']['page_title'] = 'Cửa hàng';
        $this->data['sub_content']['nav'] = 'cuahang';
        $this->data['content'] = 'shop/lists';
        $this->render('layouts/client_layout', $this->data, $this->shopProduct);
    }

    public function detail($id=0){
        $limit = 1;
        $page = 1;

        $request = new Request();

        if ($request->isGet()){
            
            if(!empty($request->getFields()['page'])){
                $page = $request->getFields()['page'];
            }
        }

        $offset = ($page - 1) * $limit;

        $totalRecords = $this->com_model->getCountCmtId(['MaSanPham'=>$id]);

        $this->data['sub_content']['allCmt'] = $this->com_model->getAllCmtPro($offset, $limit, ['MaSanPham'=>$id]);

        $pagination = new Pagination($totalRecords, $page, $limit , _WEB_ROOT.'/cua-hang/chi-tiet-'.$id.'.html');
        $this->data['sub_content']['pagination'] = $pagination; //lop pagination

        $this->shopProduct['all'] = $this->shop_model->getShopLists();
        $this->shopProduct['detail'] = $this->shop_model->getShopDetail(['MaSanPham' => $id]);
        $this->data['sub_content']['page_title']= 'Chi tiết sản phẩm';
        $this->data['content'] = 'shop/detail';
        $this->render('layouts/client_layout', $this->data, $this->shopProduct);
    }
}