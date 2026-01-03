<?php
class Order extends Controller{
    public $data = [];
    public $order_model;
    public $orderData = [];
    public $cart_model;
    private $detailOder = [];
    private $com_model;

    public function __construct()
    {
        $this->data['sub_content']['cate'] = $this->getCate();
        if (!empty(Session::data('login_token_client'))){
            $session = Session::data('login_token_client');
            $this->data['sub_content']['countCart'] = $this->countProCart(['MaKhachHang'=>$session['client_id']]);
            $this->order_model = $this->model('OrderModel');
            $this->cart_model = $this->model('CartModel');
        }else{
            header("Location: "._WEB_ROOT."/dang-nhap.html");
        }
    }

    public function index(){
        $limit = 3;
        $key = '';
        $page = 1;
        $session = Session::data('login_token_client');
        $request = new Request();

        if ($request->isGet()){
            
            if (!empty($request->getFields()['key'])){
                $key = $request->getFields()['key'];
            }

            if(!empty($request->getFields()['page'])){
                $page = $request->getFields()['page'];
            }
        }

        $offset = ($page - 1) * $limit;

        $totalRecords = $this->order_model->countOrder(['MaKhachHang' => $session['client_id']], $key);

    
        // $this->shopProduct = $this->getProduct($offset, $limit, $key);
        $pagination = new Pagination($totalRecords, $page, $limit ,_WEB_ROOT.'/theo-doi-don-hang.html');
        
        //lay don hang
        $this->orderData = $this->order_model->getAllOrder(['MaKhachHang' => $session['client_id']],  $offset, $limit, $key);

        //lay chi tiet don hang
        foreach ($this->orderData as $value){
            $this->detailOder = $this->order_model->getAllDetailOrder(['MaDonHang'=> $value['MaDonHang']]);
            $this->data['sub_content']['detailOder'][] = $this->detailOder;
        }

        $this->data['sub_content']['pagination'] = $pagination; //lop pagination
        $this->data['sub_content']['page_title']= 'Theo dõi đơn hàng';
        $this->data['content'] = 'pages/follow';
        $this->render('layouts/client_layout', $this->data, $this->orderData);
    }

    public function cancelOrder($id){
        $idOrder = $id;

        $query = $this->order_model->cancel(['IdOrder'=> $idOrder, 'TrangThai'=>4]);

        if($query){
            Header('Location: ' . $_SERVER['HTTP_REFERER']);
        }
    }

}

?>