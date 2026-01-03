<?php
class ProductModel extends Model{
    
    public function where()
    {
        return 'MaSanPham=:MaSanPham';
    }

    public function tableFill()
    {
        return 'sanpham';
    }

    public function fieldFill()
    {
        return '*';
    }

    public function getProduct($offset = '', $limit = '', $keyword = '', $cate_id = ''){
        
        $sql = 'SELECT NoiDung, SoLuongTon, d.MaDanhMuc, s.MaSanPham, TenSanPham, Gia, GiaKhuyenMai, MoTa, h.URL, d.TenDanhMuc, NgayTao FROM sanpham s INNER JOIN hinhanhsanpham h ON s.MaSanPham = h.MaSanPham INNER JOIN danhmuc d ON s.MaDanhMuc = d.MaDanhMuc WHERE 1 ';
        
        //keyword
        if(!empty($keyword)){
            $sql.=" AND TenSanPham LIKE '%$keyword%' ";
        }

        if (!empty($cate_id)){
            $sql.=" AND d.MaDanhMuc = $cate_id ";
        }

        $sql.= " ORDER BY s.NgayTao DESC LIMIT $offset, $limit";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDetailProduct($dataId = []){
        return $data = $this->db->query('SELECT NoiDung, SoLuongTon, d.MaDanhMuc, s.MaSanPham, TenSanPham, Gia, GiaKhuyenMai, MoTa, h.URL, d.TenDanhMuc, NgayTao FROM sanpham s INNER JOIN hinhanhsanpham h ON s.MaSanPham = h.MaSanPham INNER JOIN danhmuc d ON s.MaDanhMuc = d.MaDanhMuc WHERE s.'. $this->where(), $dataId)->fetch(PDO::FETCH_ASSOC);
    }

    public function getCate(){
        return $this->db->query("SELECT * FROM danhmuc")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function add($data = [], $table = 'sanpham'){
        return $this->db->insertData($table,$data);
    }

    public function update($dataUpdate = [], $table = 'sanpham'){
        return $this->db->updateData($table, $dataUpdate, $this->where());
    }

    public function delete($dataDelete = []){
        $this->db->deleteData('chitietgiohang', $dataDelete, $this->where());
        $this->db->deleteData('hinhanhsanpham', $dataDelete, $this->where());
        return $this->db->deleteData($this->tableFill(), $dataDelete , $this->where());
    }

    public function canDelete($dataId = []){
        //check chitietgiohang co ton tai san pham ko
        $data= $this->db->query('
        SELECT 
            (EXISTS (SELECT 1 FROM chitietdonhang WHERE '.$this->where().' ))', $dataId)->fetchColumn();
        return $data;
    }

    public function countPro($keyword = '', $cate_id = ''){
        $sql = 'SELECT d.MaDanhMuc, s.MaSanPham FROM sanpham s INNER JOIN danhmuc d ON s.MaDanhMuc = d.MaDanhMuc WHERE 1';

        if(!empty($keyword)){
            $sql.=" AND TenSanPham LIKE '%$keyword%' ";
        }

        if (!empty($cate_id)){
            $sql.=" AND d.MaDanhMuc = $cate_id ";
        }

        return $this->db->getRows($sql); 
    }

    public function lastInsertId()
    {
        return $this->db->lastInsertId();
    }
}


?>