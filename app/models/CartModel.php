<?php 
class CartModel extends Model{
    // private $table = 'sanpham';

    function where()
    {
        return 'MaGioHang = :MaGioHang';
    }

    function tableFill(){
        return 'giohang';
    }

    function fieldFill(){
        return '*';
    }

    //dem gio hang co trong bang giohang
    public function getCountCart($dataId = []){
        return $this->db->getRows("SELECT {$this->fieldFill()} FROM {$this->tableFill()} WHERE MaKhachHang=:MaKhachHang", $dataId);
    }

    public function getCart($dataId = []){
        return $this->db->query("SELECT {$this->fieldFill()} FROM {$this->tableFill()} WHERE MaKhachHang=:MaKhachHang", $dataId)->fetch(PDO::FETCH_ASSOC);
    }

    public function add($data = []){
        return $this->db->insertData($this->tableFill(),$data);
    }

    public function update($dataUpdate = []){
        return $this->db->updateData($this->tableFill(), $dataUpdate, $this->where());
    }

    public function delete($dataDelete = []){
        return $this->db->deleteData($this->tableFill(), $dataDelete , $this->where());
    }

    public function lastInsertId()
    {
        return $this->db->lastInsertId();
    }

    //chi tiet gio hang
    public function getDetailCart($data = []){
        return $this->db->query("SELECT * FROM chitietgiohang WHERE MaSanPham = :MaSanPham AND MaGioHang = :MaGioHang", $data)->fetch(PDO::FETCH_ASSOC);
    }

    //them vao gio hang
    public function addDetailCart($data = []){
        return $this->db->insertData('chitietgiohang', $data);
    }

    //updateDetailCart
    public function updateDetailCart($data = []){
        return $this->db->updateData('chitietgiohang', $data , 'MaSanPham=:MaSanPham');
    }

    public function deleteDetailCart($data = []){
        return $this->db->deleteData('chitietgiohang', $data , 'MaSanPham=:MaSanPham');
    }

    //lay tat ca san pham trong chi tiet gio hang
    public function getAllCart($data = []){
        return $this->db->query('SELECT s.MaSanPham, URL, TenSanPham, Gia, SoLuong FROM chitietgiohang c INNER JOIN sanpham s ON c.MaSanPham=s.MaSanPham INNER JOIN hinhanhsanpham h ON s.MaSanPham = h.MaSanPham WHERE c.MaKhachHang = :MaKhachHang ', $data)->fetchAll(PDO::FETCH_ASSOC);
    }

    //dem san pham trong chitietgiohang
    public function getCountDetailCart($dataId = []){
        return $this->db->getRows("SELECT {$this->fieldFill()} FROM chitietgiohang WHERE MaKhachHang=:MaKhachHang", $dataId);
    }


}


?>