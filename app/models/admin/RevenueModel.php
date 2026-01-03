<?php 
class RevenueModel extends Model{
    public function where()
    {
        return 'MaSanPham=:MaSanPham';
    }

    public function tableFill()
    {
        return 'donhang';
    }

    public function fieldFill()
    {
        return '*';
    }

    public function getRevenue($dateTo = '', $dateFrom = '', $year= ''){

        $sql = "SELECT c.MaSanPham, HoTen, Email, SoDienThoai, count(d.MaDonHang) as DonHoanTat, h.URL, s.TenSanPham, c.Gia, SUM(c.SoLuong) as TongSoLuong, (c.Gia*Sum(c.SoLuong)) as Tong FROM `donhang` d RIGHT JOIN chitietdonhang c ON c.MaDonHang = d.MaDonHang RIGHT JOIN sanpham s ON s.MaSanPham = c.MaSanPham LEFT JOIN hinhanhsanpham h ON h.MaSanPham = s.MaSanPham WHERE d.TrangThai=3 ";

        if(!empty($dateTo) && !empty($dateFrom)){
            $sql.= " AND date(d.NgayDat) BETWEEN '$dateTo' AND '$dateFrom'";
        }elseif (!empty($year)){
            $sql.= " AND YEAR(NgayDat) = $year";
        }

        $sql.= " GROUP BY c.MaSanPham, s.TenSanPham, d.MaKhachHang ORDER BY TongSoLuong DESC";


        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getUserOrder($dateTo = '', $dateFrom = '', $year= '', $user = true){
        $sql = "SELECT HoTen, Email, SoDienThoai, SUM(CASE WHEN d.TrangThai = 3 THEN 1 ELSE 0 END) AS DonHoanTat,
        SUM(CASE WHEN d.TrangThai = 4 THEN 1 ELSE 0 END) AS DonHuy,
        SUM(CASE WHEN d.TrangThai = 2 THEN 1 ELSE 0 END) AS DonGiao 
        FROM `donhang` d WHERE 1 ";

        if(!empty($dateTo) && !empty($dateFrom)){
            $sql.= " AND date(d.NgayDat) BETWEEN '$dateTo' AND '$dateFrom'";
        }elseif (!empty($year)){
            $sql.= " AND YEAR(NgayDat) = $year";
        }
        
        if($user){
            $sql.= " GROUP BY d.MaKhachHang ORDER BY DonHoanTat DESC";
        }

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

}

?>