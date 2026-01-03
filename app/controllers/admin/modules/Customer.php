<?php
class Customer extends Controller{
    public $data = [];
    public $cus_model;

    public function __construct()
    {
        $this->cus_model = $this->model('CustomerModel', 'admin');
    }

    public function index(){
        $limit = 4;
        $key = '';
        $page = 1;
        $request = new Request();

        //phan trang - search
        if ($request->isGet()){
            if (isset($request->getFields()['id']) && isset($request->getFields()['status'] )){
                $query = $this->updateStatus();
            }
            if (!empty($request->getFields()['key'])){
                $key = $request->getFields()['key'];
            }

            if(!empty($request->getFields()['page'])){
                $page = $request->getFields()['page'];
            }
        }
        $offset = ($page - 1) * $limit;
        $totalRecords = $this->cus_model->countCus($key);

        $dataCus = $this->cus_model->getCus($offset, $limit, $key);


        $pagination = new Pagination($totalRecords, $page, $limit ,_WEB_ROOT.'/admin/khach-hang.html');

        $this->data['sub_content']['cus_list'] = $dataCus;
        $this->data['sub_content']['pagination'] = $pagination; //lop pagination


        $this->data['sub_content']['msg'] = $request->showErrors('msg', 'msg_type');
        $this->data['sub_content']['page_title'] = 'Khách hàng';
        $this->data['sub_content']['activeMenu'] = 'customer';
        $this->data['content'] = 'admin/modules/customer';
        $this->render('layouts/admin_layout', $this->data);
    }

    public function updateStatus(){
        $request = new Request();
        $status = 0;
        //lay status
        if ($request->isGet()){
            if (!empty($request->getFields()['status'])){
                $status = $request->getFields()['status'];
            }

            if(!empty($request->getFields()['id'])){
                $id = $request->getFields()['id'];
            }

            if ((isset($id)) && (isset($status))){  //neu su dung !empty($status) => $status = 0
                $query = $this->cus_model->update(['MaKhachHang'=> $id, 'TrangThai' => $status]);
    
                return $query;
                header("Location: khach-hang.html");
            }
        }
    }

    
}

?>