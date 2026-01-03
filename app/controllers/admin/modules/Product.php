<?php
class Product extends Controller
{
    public $data = [];
    public $pro_model;

    public function __construct()
    {
        $this->pro_model = $this->model('ProductModel', 'admin');
    }

    public function index()
    {
        $limit = 4;
        $key = '';
        $page = 1;
        $cate_id = '';
        $request = new Request();

        //phan trang - search
        if ($request->isGet()) {
            if (!empty($request->getFields()['key'])) {
                $key = $request->getFields()['key'];
            }

            if (!empty($request->getFields()['page'])) {
                $page = $request->getFields()['page'];
            }

            if (!empty($request->getFields()['cate_id'])) {
                $cate_id = $request->getFields()['cate_id'];
            }
        }
        $offset = ($page - 1) * $limit;
        $totalRecords = $this->pro_model->countPro($key, $cate_id);

        $dataPro = $this->pro_model->getProduct($offset, $limit, $key, $cate_id);
        $cate = $this->pro_model->getCate();


        $pagination = new Pagination($totalRecords, $page, $limit, _WEB_ROOT . '/admin/san-pham.html');

        $this->data['sub_content']['cate'] = $cate;
        $this->data['sub_content']['pro_list'] = $dataPro;
        $this->data['sub_content']['pagination'] = $pagination; //lop pagination


        $this->data['sub_content']['msg'] = $request->showErrors('msg', 'msg_type');
        $this->data['sub_content']['page_title'] = 'Sản phẩm';
        $this->data['sub_content']['activeMenu'] = 'sanpham';
        $this->data['content'] = 'admin/modules/product/product';
        $this->render('layouts/admin_layout', $this->data);
    }

    public function addProduct()
    {
        $targetDir = realpath(__DIR__ . '/../../../views/templates/client/img');  //Hàm `realpath()` chuẩn hoá lại đường dẫn tuyệt đối, bỏ các dấu `..` hoặc `.` còn dư thừa.
        $login_token = Session::data('login_token');
        $request = new Request();
        if ($request->isPost()) {
            $body = $request->getFields();
            if (!empty($_FILES['url'])) {
                $img = $_FILES['url']['name'];
                $body['nameImg'] = $img;
                $fileName = explode('.', $body['nameImg']);
                $fileText = end($fileName);
                $fileNameBefore = str_replace('.' . $fileText, '', $body['nameImg']);
                $body['nameImg'] = $fileNameBefore . '_' . uniqid(time()) . '.' . $fileText;
                if (!empty($body)) {
                    if ($body['price'] < 0 || $body['SoLuongTon'] < 0) {
                        Session::flash('msg', 'Giá và số lượng tồn phải là số dương');
                        Session::flash('msg_type', 'danger');
                        header("Location: " . $_SERVER['HTTP_REFERER']);
                        exit;
                    } else {
                        $queryPro = $this->pro_model->add([
                            'TenSanPham' => $body['name'],
                            'Gia' => $body['price'],
                            'MoTa' => $body['description'],
                            'SoLuongTon' => $body['SoLuongTon'],
                            'MaDanhMuc' => $body['cate_id'],
                            'MaAdmin' => $login_token['admin_id'],
                            'NgayTao' => date("Y-m-d H:i:s"),
                            'NoiDung' => $body['content']
                        ]);

                        $maSanPham =  $this->pro_model->lastInsertId();

                        $upload = move_uploaded_file($_FILES['url']['tmp_name'], $targetDir . '/' . $body['nameImg']);

                        if ($upload) {
                            $queryImg = $this->pro_model->add([
                                'URL' => $body['nameImg'],
                                'MaDanhMuc' => $body['cate_id'],
                                'MaSanPham' => $maSanPham,
                            ], 'hinhanhsanpham');
                        }

                        if ($queryPro && $queryImg) {
                            Session::flash('msg', 'Thêm thành công');
                            Session::flash('msg_type', 'success');
                            header("Location: them-san-pham.html");
                            exit;
                        }
                    }
                } else {
                    Session::flash('msg', 'Vui lòng nhập dữ liệu');
                    Session::flash('msg_type', 'danger');
                }
            }
        }
        $cate = $this->pro_model->getCate();
        $this->data['sub_content']['cate'] = $cate;
        $this->data['sub_content']['msg'] = $request->showErrors('msg', 'msg_type');
        $this->data['sub_content']['page_title'] = 'Thêm sản phẩm';
        $this->data['sub_content']['activeMenu'] = 'sanpham';
        $this->data['content'] = 'admin/modules/product/addProduct';
        $this->render('layouts/admin_layout', $this->data);
    }


    public function updatePro($id)
    {
        $targetDir = realpath(__DIR__ . '/../../../views/templates/client/img');
        if (!empty($id)) {
            $dataId = ['MaSanPham' => $id];
        }
        $dataDetailPro = $this->pro_model->getDetailProduct($dataId);

        $this->data['sub_content']['pro_detail'] = $dataDetailPro;

        $request = new Request();
        if ($request->isPost()) {
            $body = $request->getFields();
            if (!empty($body)) {
                if ($body['price'] < 0 || $body['SoLuongTon'] < 0) {
                    Session::flash('msg', 'Giá và số lượng tồn phải là số dương');
                    Session::flash('msg_type', 'danger');
                    header("Location: " . $_SERVER['HTTP_REFERER']);
                    exit;
                }
                $old_url = $body['old_url'];
                $namePro = $body['name'];
                $pricePro = $body['price'];
                $cate_id = $body['cate_id'];
                $descriptionPro = $body['description'];
                $SoLuongTon = $body['SoLuongTon'];
                $contentPro = $body['content'];
                if (!empty($_FILES['url']['name'])) {
                    $imgPro = $_FILES['url']['name'];
                    $fileName = explode('.', $imgPro);
                    $fileText = end($fileName);
                    $fileNameBefore = str_replace('.' . $fileText, '', $imgPro);
                    $imgPro = $fileNameBefore . '_' . uniqid(time()) . '.' . $fileText;
                } else {
                    $imgPro = $old_url;
                }
                if (!empty($namePro)) {
                    $query = $this->pro_model->update([
                        'MaSanPham' => $id,
                        'TenSanPham' => $namePro,
                        'MoTa' => $descriptionPro,
                        'SoLuongTon' => $SoLuongTon,
                        'NoiDung' => $contentPro,
                        'Gia' => $pricePro,
                        'MaDanhMuc' => $cate_id,
                        'NgayTao' => date("Y-m-d H:i:s"),
                        'NoiDung' => $body['content']
                    ]);

                    if (!empty($imgPro)) {
                        $upload = move_uploaded_file($_FILES['url']['tmp_name'], $targetDir . '/' . $imgPro);
                        $query = $this->pro_model->update([
                            'URL' => $imgPro,
                            'MaSanPham' => $id
                        ], 'hinhanhsanpham');
                    }

                    if ($query) {
                        Session::flash('msg', 'Cập nhật thành công');
                        Session::flash('msg_type', 'success');
                        header("Location: cap-nhat-san-pham-$id.html");
                        exit;
                    }
                }
            } else {
                Session::flash('msg', 'Vui lòng nhập dữ liệu');
                Session::flash('msg_type', 'danger');
            }
        }

        $dataCate = $this->pro_model->getCate();
        $this->data['sub_content']['cate_list'] = $dataCate;

        $this->data['sub_content']['msg'] = $request->showErrors('msg', 'msg_type');

        $this->data['sub_content']['page_title'] = 'Cập nhật - Sản phẩm';
        $this->data['content'] = 'admin/modules/product/update';
        $this->render('layouts/admin_layout', $this->data);
    }

    public function deletePro($id)
    {
        if (!empty($id)) {
            $dataId = ['MaSanPham' => $id];
            $data = $this->pro_model->canDelete($dataId);
            if ($data) {
                Session::flash('msg', 'Không thành công vì sản phẩm tồn tại trong đơn hàng');
                Session::flash('msg_type', 'danger');
            } else {
                if (!empty($dataId)) {
                    $query = $this->pro_model->delete($dataId);
                    if ($query) {
                        Session::flash('msg', 'Xóa thành công');
                        Session::flash('msg_type', 'success');
                    } else {
                        Session::flash('msg', 'Không thành công');
                        Session::flash('msg_type', 'danger');
                    }
                }
            }
            header("Location: san-pham.html");
            exit;
        }
    }
}
