<?php
class Staff extends Controller{
    public $data = [];
    public $staff_model;

    public function __construct()
    {
        $this->staff_model = $this->model('StaffModel', 'admin');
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
        $totalRecords = $this->staff_model->countAdmin($key);

        $dataAdmin = $this->staff_model->getAdmin($offset, $limit, $key);


        $pagination = new Pagination($totalRecords, $page, $limit ,_WEB_ROOT.'/admin/nhan-vien.html');

        $this->data['sub_content']['admin_list'] = $dataAdmin;
        $this->data['sub_content']['pagination'] = $pagination; //lop pagination


        $this->data['sub_content']['msg'] = $request->showErrors('msg', 'msg_type');
        $this->data['sub_content']['page_title'] = 'Nhân viên';
        $this->data['sub_content']['activeMenu'] = 'staff';
        $this->data['content'] = 'admin/modules/staff';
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
                $query = $this->staff_model->update(['MaAdmin'=> $id, 'status' => $status]);
    
                return $query;
                header("Location: nhan-vien.html");
            }
        }
    }

    public function deleteAdmin(){
        $request = new Request();
        //lay status
        if ($request->isGet()){
            if(!empty($request->getFields()['id'])){
                $id = $request->getFields()['id'];
            }

            if ((isset($id))){  //neu su dung !empty($status) => $status = 0
                $query = $this->staff_model->delete(['MaAdmin'=> $id]);

                if ($query){
                    Session::flash('msg', 'Xóa thành công');
                    Session::flash('msg_type', 'success');
                }

                header("Location: nhan-vien.html");
            }
        }
    }

    
}

?>