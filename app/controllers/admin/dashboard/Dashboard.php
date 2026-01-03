<?php 
class Dashboard extends Controller{
    public $data = [];
    public $com_model;
    public $order_model;
    public $pro_model;
    public $cus_model;

    public function __construct()
    {
        $this->com_model = $this->model('CommentModel', 'admin');
        $this->order_model = $this->model('OrderModel');
        $this->pro_model = $this->model('ProductModel', 'admin');
        $this->cus_model = $this->model('CustomerModel', 'admin');
    }
    
    public function index(){
        $cus = $this->cus_model->countCus();
        $order = $this->order_model->countOrder();
        $products = $this->pro_model->countPro();
        $cmt = $this->com_model->countCom();

        $this->data['sub_content']['dashboard'] = [
            'cus' => $cus,
            'order' => $order,
            'products' => $products,
            'cmt'=> $cmt
        ];

        $this->data['content'] = 'admin/dashboard/lists';
        $this->data['sub_content']['page_title'] = 'Tổng quan';
        $this->data['sub_content']['activeMenu'] = 'tongquan';
        $this->render('layouts/admin_layout', $this->data);
    }
}
 
 
?> 