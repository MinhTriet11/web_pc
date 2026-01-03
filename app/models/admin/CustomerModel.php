<?php
class CustomerModel extends Model{

    public function where()
    {
        return 'MaKhachHang=:MaKhachHang';
    }

    public function tableFill()
    {
        return 'khachhang';
    }

    public function fieldFill()
    {
        return '*';
    }

    public function getCus($offset = '', $limit = '', $keyword = ''){
        
        $sql = 'SELECT MaKhachHang, HoTen, Email, SoDienThoai, TrangThai, DiaChi, NgayTao FROM khachhang WHERE 1 ';
        
        //keyword
        if(!empty($keyword)){
            $sql.=" AND HoTen LIKE '%$keyword%' ";
        }

        $sql.= " ORDER BY NgayTao DESC LIMIT $offset, $limit";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update($dataUpdate = []){
        return $this->db->updateData($this->tableFill(), $dataUpdate, $this->where());
    }

        public function countCus($keyword = ''){
        $sql = 'SELECT HoTen FROM khachhang WHERE 1';

        if(!empty($keyword)){
            $sql.=" AND HoTen LIKE '%$keyword%' ";
        }

        return $this->db->getRows($sql); 
    }

    public function lastInsertId()
    {
        return $this->db->lastInsertId();
    }
    
    public function getUserInfo($data = []){
        return $this->db->query('SELECT '.$this->fieldFill().' FROM '. $this->tableFill().' WHERE '.$this->where(), $data)->fetch(PDO::FETCH_ASSOC);
    }
}

?>