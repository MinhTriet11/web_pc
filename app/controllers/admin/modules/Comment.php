<?php 
class Comment extends Controller {

    public $data = [];
    public $com_model;
    public $order_model;

    public function __construct()
    {
        $this->com_model = $this->model('CommentModel', 'admin');
        $this->order_model = $this->model('OrderModel');
    }

    public function index(){
        $limit = 6;
        $key = '';
        $page = 1;
        $request = new Request();
        $IdProduct = [];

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
        $totalRecords = $this->com_model->countCom($key);

        $dataComment = $this->com_model->getAllComments($offset, $limit, $key);

        
        
        foreach ($dataComment as $key => $value) {
            $IdProduct[$key] = $this->com_model->getIdProduct($value['IdOrder']);
        }


        $pagination = new Pagination($totalRecords, $page, $limit ,_WEB_ROOT.'/admin/danh-gia.html');
        
        $this->data['sub_content']['id_pro'] = $IdProduct;

        $this->data['sub_content']['com_list'] = $dataComment;
        $this->data['sub_content']['pagination'] = $pagination; //lop pagination

        $this->data['sub_content']['page_title'] = 'Đánh giá sản phẩm';
        $this->data['sub_content']['activeMenu'] = 'comment';
        $this->data['content'] = 'admin/modules/comment';
        $this->render('layouts/admin_layout', $this->data);
    }


    public function addComment(){
        $request = new Request();
        if ($request->isPost()) {
            $body = $request->getFields();

            $IdUser = Session::data('login_token_client')['client_id'];
            
            // Xử lý dữ liệu gửi lên từ form nếu cần
            if (!empty($body)){
                $query = $this->com_model->addComment([
                    'SoSao' => $body['rating'],
                    'BinhLuan' => $body['content'],
                    'IdOrder' => $body['order_id'],
                    'status' => 0, // Mặc định chưa duyệt
                    'NgayTao' => date("Y-m-d H:i:s"),
                    'MaKhachHang' => $IdUser
                ]);

                $updateCmt = $this->order_model->cancel(['IdOrder'=>$body['order_id'], 'comment'=>1]);
            
                if ($query && $updateCmt){
                    header("Location: ".$_SERVER['HTTP_REFERER']);
                }
            }
        }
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
                $query = $this->com_model->update(['MaDanhGia'=> $id, 'status' => $status]);
    
                return $query;
                header("Location: danh-gia.html");
            }
        }
    }


    public function deleteCmt(){
        $request = new Request();
        //lay status
        if ($request->isGet()){
            if(!empty($request->getFields()['id'])){
                $id = $request->getFields()['id'];
            }

            if ((isset($id))){  //neu su dung !empty($status) => $status = 0
                $query = $this->com_model->delete(['MaDanhGia'=> $id]);

                if ($query){
                    Session::flash('msg', 'Xóa thành công');
                    Session::flash('msg_type', 'success');
                }

                header("Location: danh-gia.html");
            }
        }
    }
}

?>