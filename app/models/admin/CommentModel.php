<?php
class CommentModel extends Model
{
    public function where()
    {
        return 'MaDanhGia=:MaDanhGia';
    }

    public function tableFill()
    {
        return 'danhgia';
    }

    public function fieldFill()
    {
        return '*';
    }

    public function addComment($data)
    {
        return $this->db->insertData($this->tableFill(), $data);
    }

    public function getAllComments($offset = '', $limit = '', $keyword = '')
    {

        $sql = 'SELECT d.MaDanhGia, d.SoSao, d.BinhLuan, d.NgayTao, d.status,
       d.IdOrder, dh.MaKhachHang, dh.HoTen, dh.Email
FROM danhgia d
INNER JOIN donhang dh ON d.IdOrder = dh.IdOrder WHERE 1 ';

        //keyword
        if (!empty($keyword)) {
            $sql .= " AND (dh.HoTen LIKE '%$keyword%' OR BinhLuan LIKE '%$keyword%') ";
        }

        $sql .= " ORDER BY d.NgayTao DESC LIMIT $offset, $limit";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countCom($keyword = '')
    {
        $sql = 'SELECT MaDanhGia, SoSao, BinhLuan, d.NgayTao, status, IdOrder, d.MaKhachHang, HoTen, Email  FROM danhgia d INNER JOIN khachhang k ON d.MaKhachHang = k.MaKhachHang WHERE 1';

        if (!empty($keyword)) {
            $sql .= " AND (HoTen LIKE '%$keyword%' OR BinhLuan LIKE '%$keyword%') ";
        }

        return $this->db->getRows($sql);
    }

    public function update($dataUpdate = [])
    {
        return $this->db->updateData($this->tableFill(), $dataUpdate, $this->where());
    }

    public function delete($dataDelete = [])
    {
        return $this->db->deleteData($this->tableFill(), $dataDelete, $this->where());
    }

    //lay id sanpham de xem binh luan khi duoc duyet
    public function getIdProduct($idOrder)
    {
        return $this->db->query("SELECT c.MaSanPham, d.MaDanhGia FROM danhgia d INNER JOIN donhang dh ON d.IdOrder = dh.IdOrder INNER JOIN chitietdonhang c ON dh.MaDonHang=c.MaDonHang WHERE d.IdOrder = '$idOrder'")->fetchAll(PDO::FETCH_ASSOC);
    }

    //lay cmt theo san pham
    // public function getAllCmtPro($data= []){
    //     return $this->db->query("SELECT MaDanhGia, SoSao, BinhLuan, d.NgayTao, status, d.IdOrder, d.MaKhachHang, HoTen, Email FROM danhgia d INNER JOIN donhang dh ON d.IdOrder = dh.IdOrder INNER JOIN chitietdonhang c ON dh.MaDonHang=c.MaDonHang WHERE c.MaSanPham=:MaSanPham", $data)->fetchAll(PDO::FETCH_ASSOC);
    // }

    public function getAllCmtPro($offset = '', $limit = '', $data = [])
    {

        $sql = 'SELECT MaDanhGia, SoSao, BinhLuan, d.NgayTao, status, d.IdOrder, d.MaKhachHang, HoTen, Email FROM danhgia d INNER JOIN donhang dh ON d.IdOrder = dh.IdOrder INNER JOIN chitietdonhang c ON dh.MaDonHang=c.MaDonHang WHERE status=1 AND c.MaSanPham=:MaSanPham ';

        $sql .= " ORDER BY d.NgayTao DESC LIMIT $offset, $limit";

        return $this->db->query($sql, $data)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCountCmtId($data = [])
    {
        $sql = 'SELECT MaDanhGia, SoSao, BinhLuan, d.NgayTao, status, d.IdOrder, d.MaKhachHang, HoTen, Email FROM danhgia d INNER JOIN donhang dh ON d.IdOrder = dh.IdOrder INNER JOIN chitietdonhang c ON dh.MaDonHang=c.MaDonHang WHERE status=1 AND c.MaSanPham=:MaSanPham ';

        return $this->db->getRows($sql, $data);
    }
}
