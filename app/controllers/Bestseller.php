<?php 
class Bestseller extends Controller{

    public $data = [];
    public $sale_model;
    public $saleProduct = [];

    public function __construct()
    {
        if (!empty(Session::data('login_token_client'))){
            $session = Session::data('login_token_client');
            $this->data['sub_content']['countCart'] = $this->countProCart(['MaKhachHang'=>$session['client_id']]);
        }
        $this->sale_model = $this->model('SaleModel');
        $this->data['sub_content']['cate'] = $this->getCate();
    }

    public function index(){
        $limit = $this->getCountPro();
        $offset = 0;
        $this->saleProduct = $this->getProduct($offset, $limit);

        $this->data['content'] = 'pages/bestseller';
        $this->data['sub_content']['page_title']= 'Bestseller';
        $this->data['sub_content']['nav'] = 'bestseller';
        $this->render('layouts/client_layout', $this->data, $this->saleProduct);
    }
}

?>