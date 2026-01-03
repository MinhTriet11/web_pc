<?php 
class Revenue extends Controller{
    public $data = [];
    public $re_model;

    public function __construct()
    {
        $this->re_model = $this->model('RevenueModel', 'admin');
    }

    public function index(){
        $request = new Request();

        if($request->isGet()){
            $body = $request->getFields();


            if (!empty($body['dateTo'])){
                $dateTo = $body['dateTo'];
            }

            if (!empty($body['dateFrom'])){
                $dataFrom = $body['dateFrom'];
            }

            if (!empty($body['year'])){
                $year = $body['year'];
            }

            if(!empty($dateTo) && !empty($dataFrom)){
                $query = $this->re_model->getRevenue($dateTo, $dataFrom);
                $queryUser = $this->re_model->getUserOrder($dateTo, $dataFrom);
                $queryOrder = $this->re_model->getUserOrder($dateTo, $dataFrom, '', false);
                $this->data['sub_content']['queryOrder'] = $queryOrder;
                $this->data['sub_content']['queryUser'] = $queryUser;
                $this->data['sub_content']['dataDate'] = $query;

            }elseif(!empty($year)){
                $query = $this->re_model->getRevenue('', '', $year);
                $queryUser = $this->re_model->getUserOrder('', '', $year);
                $queryOrder = $this->re_model->getUserOrder('', '', $year, false);
                $this->data['sub_content']['queryOrder'] = $queryOrder;
                $this->data['sub_content']['queryUser'] = $queryUser;
                $this->data['sub_content']['dataYear'] = $query;
            }
            
        }
        //$this->data['sub_content']['msg'] = $request->showErrors('msg', 'msg_type');
        $this->data['sub_content']['page_title'] = 'Doanh thu';
        $this->data['sub_content']['activeMenu'] = 'revenue';
        $this->data['content'] = 'admin/modules/revenue';
        $this->render('layouts/admin_layout', $this->data);
    }
}

?>