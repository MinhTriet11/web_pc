<?php 
class ShopModel extends Model {

    function where()
    {
        return 'MaSanPham=:MaSanPham';
    }

    function tableFill(){
        return 'sanpham';
    }

    function fieldFill(){
        return '*';
    }

    public function getShopLists(){
        $dataLists['products'] = $this->db->query("SELECT s.MaSanPham, TenSanPham, Gia, GiaKhuyenMai, h.URL, d.TenDanhMuc FROM sanpham s INNER JOIN hinhanhsanpham h ON s.MaSanPham = h.MaSanPham INNER JOIN danhmuc d ON s.MaDanhMuc = d.MaDanhMuc ORDER BY s.NgayTao DESC")->fetchAll(PDO::FETCH_ASSOC);

        return $dataLists;
    }

    public function getShopDetail($id = []){
        $data['category'] =  $this->db->query("SELECT TenDanhMuc, count(s.MaDanhMuc) as Tong FROM danhmuc d LEFT JOIN sanpham s ON d.MaDanhMuc=s.MaDanhMuc GROUP BY TenDanhMuc")->fetchAll(PDO::FETCH_ASSOC);
        $data['product_detail'] = $this->db->query('SELECT s.MaSanPham, MoTa, SoLuongTon, TenSanPham, Gia, GiaKhuyenMai, h.URL, d.TenDanhMuc FROM sanpham s INNER JOIN hinhanhsanpham h ON s.MaSanPham = h.MaSanPham INNER JOIN danhmuc d ON s.MaDanhMuc = d.MaDanhMuc WHERE s.'.$this->where().' ORDER BY s.NgayTao DESC', $id)->fetchAll(PDO::FETCH_ASSOC);
        return $data;
    }
}
?>