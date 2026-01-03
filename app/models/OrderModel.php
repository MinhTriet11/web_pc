<?php
class OrderModel extends Model{
    function where()
    {
        return 'MaDonHang=:MaDonHang';
    }

    function tableFill(){
        return 'donhang';
    }

    function fieldFill(){
        return '*';
    }

    //lay tat ca don hang theo khach hang
    // public function getAllOrder($data=[]){
    //     return $this->db->query("SELECT {$this->fieldFill()} FROM {$this->tableFill()} WHERE MaKhachHang=:MaKhachHang", $data)->fetchAll(PDO::FETCH_ASSOC);
    // }

    public function getAllOrder($data = [], $offset = '', $limit = '', $keyword = ''){
        
        if (!empty($data)){
            $sql = "SELECT {$this->fieldFill()} FROM {$this->tableFill()} WHERE MaKhachHang=:MaKhachHang ";
        }else{
            $sql = "SELECT {$this->fieldFill()} FROM {$this->tableFill()} WHERE 1 ";
        }
        
        //keyword
        if(!empty($keyword)){
            $sql.=" AND IdOrder LIKE '%$keyword%' ";
        }

        $sql.= " ORDER BY NgayDat DESC LIMIT $offset, $limit";

        if (!empty($data)){
            return $this->db->query($sql, $data)->fetchAll(PDO::FETCH_ASSOC);
        }else{
            return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        }

        
    }

    //lay thong tin khach theo ma don hang
    public function getDetailUserOrder($data = []){
        return $this->db->query("SELECT * FROM ". $this->tableFill() . " WHERE ". $this->where(),$data)->fetchAll(PDO::FETCH_ASSOC);
    }

    //chi tiet don hang
    public function getAllDetailOrder($data = []){
        return $this->db->query('SELECT s.MaSanPham, c.MaDonHang, h.URL, s.TenSanPham, c.Gia, c.SoLuong FROM chitietdonhang c INNER JOIN sanpham s ON c.MaSanPham=s.MaSanPham INNER JOIN hinhanhsanpham h ON s.MaSanPham = h.MaSanPham WHERE c.MaDonHang =:MaDonHang ', $data)->fetchAll(PDO::FETCH_ASSOC);
    }

    //thay doi trang thai don hang (huy)
    public function cancel($data = []){
        return $this->db->updateData($this->tableFill(), $data, 'IdOrder=:IdOrder');
    }

    //dem so don hang
    public function countOrder($data = [], $keyword=''){

        if(!empty($data)){
            $sql = 'SELECT * FROM donhang WHERE MaKhachHang=:MaKhachHang ';
        }else{
            $sql = 'SELECT * FROM donhang WHERE 1 ';
        }

        if(!empty($keyword)){
            $sql.=" AND IdOrder LIKE '%$keyword%' ";
        }

        if(!empty($data)){
            return $this->db->getRows($sql, $data); 
        }else{
            return $this->db->getRows($sql); 
        }
        
    }

    //cap nhat trang thai
    public function updateStatus($data = []){
        return $this->db->updateData($this->tableFill(), $data, $this->where());
    }

    //cap nhat so luong khi hoan tat don
    public function updateQuantity($data = []){
        return $this->db->updateData('sanpham', $data, 'MaSanPham=:MaSanPham');
    }
}

?>