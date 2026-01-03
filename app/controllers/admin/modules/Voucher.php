<?php 
class Voucher extends Controller {

    public $data = [];
    public $vou_model;

    public function __construct()
    {
        $this->vou_model = $this->model('VoucherModel', 'admin');
    }

    public function index() {
        $this->data['sub_content']['page_title'] = 'Mã giảm giá';
        $this->data['sub_content']['activeMenu'] = 'voucher';
        $this->data['content'] = 'admin/modules/voucher';
        $this->render('layouts/admin_layout', $this->data);
    }

    public function deleteVoucher() {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $this->vou_model->deleteVoucherById($id);
        }
        header('Location: ' . _WEB_ROOT . '/admin/ma-giam-gia.html');
        exit();
    }
}


?>