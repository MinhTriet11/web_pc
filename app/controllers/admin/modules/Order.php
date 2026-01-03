<?php
class Order extends Controller
{
    public $data = [];
    public $or_model;
    private $dataOr;

    public function __construct()
    {
        $this->or_model = $this->model('OrderModel');
    }

    public function index()
    {
        $limit = 8;
        $key = '';
        $page = 1;
        $request = new Request();

        //phan trang - search
        if ($request->isGet()) {
            if (!empty($request->getFields()['key'])) {
                $key = $request->getFields()['key'];
            }

            if (!empty($request->getFields()['page'])) {
                $page = $request->getFields()['page'];
            }
        }
        $offset = ($page - 1) * $limit;

        $totalRecords = $this->or_model->countOrder('', $key);

        $pagination = new Pagination($totalRecords, $page, $limit, _WEB_ROOT_ADMIN . '/don-hang.html');

        $this->dataOr = $this->or_model->getAllOrder('', $offset, $limit, $key);

        $this->data['sub_content']['pagination'] = $pagination; //lop pagination
        $this->data['sub_content']['dataOr'] = $this->dataOr;
        $this->data['sub_content']['msg'] = $request->showErrors('msg', 'msg_type');
        $this->data['sub_content']['page_title'] = 'Đơn hàng';
        $this->data['sub_content']['activeMenu'] = 'order';
        $this->data['content'] = 'admin/modules/order/order';
        $this->render('layouts/admin_layout', $this->data);
    }


    public function orderDetail($id)
    {
        $orderId = $id;

        if(!empty($orderId)){
            $this->data['sub_content']['infoUser'] = $this->or_model->getDetailUserOrder(['MaDonHang' => $orderId]); 
            $this->data['sub_content']['orderDetail'] = $this->or_model->getAllDetailOrder(['MaDonHang'=>$orderId]);
        }
        
        $this->data['sub_content']['page_title'] = 'Chi Tiết Đơn hàng';
        $this->data['sub_content']['activeMenu'] = 'order';
        $this->data['content'] = 'admin/modules/order/detailOrder';
        $this->render('layouts/admin_layout', $this->data);
    }

    public function updateStatus($id){
        $orderId = $id;
        $request = new Request();
        if ($request->isPost()) {
            if (!empty($request->getFields())) {
                $status = $request->getFields()['status'];
                if (isset($status)) {
                    if (!empty($orderId)) {
                        if($status == 3){
                            $detailOrder = $this->or_model->getAllDetailOrder(['MaDonHang'=>$orderId]);
                            foreach ($detailOrder as $value){
                                $getProduct = $this->getProductDetail(['MaSanPham'=> $value['MaSanPham']]);

                                if (!empty($getProduct)){
                                    $update = $this->or_model->updateQuantity([
                                        'SoLuongTon' => $getProduct['SoLuongTon']-$value['SoLuong'],
                                        'MaSanPham' => $value['MaSanPham']
                                    ]);
                                }
                            }
                            
                        }
                        $query = $this->or_model->updateStatus(['MaDonHang' => $orderId, 'TrangThai'=>$status]);
                        if ($query){
                            header("Location: ".$_SERVER['HTTP_REFERER']);
                        }
                    }
                }
            }
        }
    }

}
