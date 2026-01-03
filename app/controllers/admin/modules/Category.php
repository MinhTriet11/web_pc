<?php
class Category extends Controller{
    public $data = [];
    public $cate_model;

    public function __construct()
    {
        $this->cate_model = $this->model('CategoryModel', 'admin');    
    }

    public function index(){
        $limit = 4;
        $key = '';
        $page = 1;
        $request = new Request();
        
        if ($request->isPost()){
            $body = $request->getFields();
            if (!empty($body['name'])){
                $nameCate = $body['name'];
                if (!empty($nameCate)){
                    $query = $this->cate_model->addCate(['TenDanhMuc' => $nameCate]);
                    if ($query){
                        Session::flash('msg', 'Thêm thành công');
                        Session::flash('msg_type', 'success');
                        header("Location: danh-muc.html");
                        exit;
                    }
                }
            }else{
                Session::flash('msg', 'Vui lòng nhập dữ liệu');
                Session::flash('msg_type', 'danger');
            }
        }
        
        //phan trang - search
        if ($request->isGet()){
            if (!empty($request->getFields()['key'])){
                $key = $request->getFields()['key'];
            }

            if(!empty($request->getFields()['page'])){
                $page = $request->getFields()['page'];
            }
        }
        $offset = ($page - 1) * $limit;
        $totalRecords = $this->cate_model->countCate($key);

        $dataCate = $this->cate_model->getCate($offset, $limit, $key);

        $pagination = new Pagination($totalRecords, $page, $limit ,_WEB_ROOT.'/admin/danh-muc.html');

        
        $this->data['sub_content']['cate_list'] = $dataCate;
        $this->data['sub_content']['pagination'] = $pagination; //lop pagination
        
        $this->data['sub_content']['msg'] = $request->showErrors('msg', 'msg_type');
        $this->data['sub_content']['page_title'] = 'Thêm - Danh mục';
        $this->data['sub_content']['activeMenu'] = 'danhmuc';
        $this->data['content'] = 'admin/modules/category';
        $this->render('layouts/admin_layout', $this->data);
    }

    //update
    public function updateCate($id){
        $limit = 4;
        $key = '';
        $page = 1;
        if (!empty($id)){
            $dataId = ['MaDanhMuc' => $id];
        }
        $dataDetailCate = $this->cate_model->getDetailCate($dataId);

        $this->data['sub_content']['cate_detail'] = $dataDetailCate;
        

        $request = new Request();
        if ($request->isPost()){
            $body = $request->getFields();
            if (!empty($body['name'])){
                $nameCate = $body['name'];
                if (!empty($nameCate)){
                    $query = $this->cate_model->updateCategory(['TenDanhMuc' => $nameCate,'MaDanhMuc' => $id ]);
                    if ($query){
                        Session::flash('msg', 'Cập nhật thành công');
                        Session::flash('msg_type', 'success');
                        header("Location: cap-nhat-danh-muc-$id.html");
                        exit;
                    }
                }
            }else{
                Session::flash('msg', 'Vui lòng nhập dữ liệu');
                Session::flash('msg_type', 'danger');
            }
        }

        //phan trang - search
        if ($request->isGet()){
            if (!empty($request->getFields()['key'])){
                $key = $request->getFields()['key'];
            }

            if(!empty($request->getFields()['page'])){
                $page = $request->getFields()['page'];
            }
        }

        $offset = ($page - 1) * $limit;
        $totalRecords = $this->cate_model->countCate($key);
        $dataCate = $this->cate_model->getCate($offset, $limit, $key);
        $this->data['sub_content']['cate_list'] = $dataCate;

        $pagination = new Pagination($totalRecords, $page, $limit ,_WEB_ROOT.'/admin/cap-nhat-danh-muc-'.$id.'.html');

        $this->data['sub_content']['msg'] = $request->showErrors('msg', 'msg_type');
        $this->data['sub_content']['pagination'] = $pagination; //lop pagination
        $this->data['sub_content']['page_title'] = 'Cập nhật - Danh mục';
        $this->data['sub_content']['checkForm'] = 'capnhat';
        $this->data['content'] = 'admin/modules/category';
        $this->render('layouts/admin_layout', $this->data);
    }

    public function deleteCate($id){
        if (!empty($id)){
            $dataId = ['MaDanhMuc' => $id];
            
            $data = $this->cate_model->canDelete($dataId);

            if ($data){
                Session::flash('msg', 'Không thành công');
                Session::flash('msg_type', 'danger');
            }else{
                if (!empty($dataId)){
                    
                    $query = $this->cate_model->deleteCategory($dataId);
                    if ($query){
                        Session::flash('msg', 'Xóa thành công');
                        Session::flash('msg_type', 'success');
                    }else{
                        Session::flash('msg', 'Không thành công');
                        Session::flash('msg_type', 'danger');
                    }
                }
            }
            header("Location: danh-muc.html");
            exit;
        }
    }

    public function searchCate(){
        $request = new Request();
        if ($request->isGet()){
            $keyword = $_GET['key'];
            if (!empty($keyword)){
                $dataSearch  = $this->cate_model->searchCate($keyword);
                if ($dataSearch){
                    return $dataSearch;
                }
            }
        }
    }
}

?>