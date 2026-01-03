<?php 
class CheckOutModel extends Model{
    function where()
    {
        return 'MaKhachHang = :MaKhachHang';
    }

    function tableFill(){
        return 'donhang';
    }

    function fieldFill(){
        return '*';
    }

    public function addOrder($data = [], $table = 'donhang'){
        return $this->db->insertData($table, $data);
    }

    public function updateOrder($data = [], $table = 'donhang'){
        return $this->db->updateData($table, $data, 'MaDonHang=:MaDonHang');
    }

    public function lastInsertId()
    {
        return $this->db->lastInsertId();
    }
}


?>