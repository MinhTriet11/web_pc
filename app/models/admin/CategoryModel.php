<?php 
class CategoryModel extends Model{

    public function where()
    {
        return 'MaDanhMuc=:MaDanhMuc';
    }

    public function tableFill()
    {
        return 'danhmuc';
    }

    public function fieldFill()
    {
        return '*';
    }

    public function getCate($offset = '', $limit = '', $keyword = ''){
        $sql = 'SELECT ' .$this->fieldFill().' FROM '.$this->tableFill(). ' WHERE 1';
        
        //keyword
        if(!empty($keyword)){
            $sql.=" AND TenDanhMuc LIKE '%$keyword%' ";
        }

        if (!empty($limit) && !empty($offset)){
            $sql.= " LIMIT $offset, $limit";
        }
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDetailCate($dataId = []){
        return $data = $this->db->query('SELECT ' .$this->fieldFill().' FROM '.$this->tableFill().' WHERE '. $this->where(), $dataId)->fetch(PDO::FETCH_ASSOC);
    }

    public function addCate($data = []){
        return $this->db->insertData($this->tableFill(),$data);
    }

    public function updateCategory($dataUpdate = []){
        return $this->db->updateData($this->tableFill(), $dataUpdate, $this->where());
    }

    public function deleteCategory($dataDelete = []){
        return $this->db->deleteData($this->tableFill(), $dataDelete , $this->where());
    }

    public function canDelete($dataId = []){
        //check sanpham, hinhanh, chitiet co ton tai danh muc ko
        $data= $this->db->query('
        SELECT 
            (EXISTS (SELECT 1 FROM sanpham WHERE '.$this->where().' ))
        OR  (EXISTS (SELECT 1 FROM hinhanhsanpham WHERE '.$this->where().' ))
        ', $dataId)->fetchColumn();

        return $data;
    }

    public function searchCate($keyword){
        return $data = $this->db->query("SELECT {$this->fieldFill()} FROM {$this->tableFill()} WHERE TenDanhMuc LIKE '%$keyword%' ")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countCate($keyword = ''){
        $sql = 'SELECT ' .$this->fieldFill().' FROM '.$this->tableFill(). ' WHERE 1';

        if(!empty($keyword)){
            $sql.=" AND TenDanhMuc LIKE '%$keyword%' ";
        }

        return $this->db->getRows($sql); 
    }

    public function getCountCate(){
        return $this->db->query('SELECT s.MaDanhMuc, TenDanhMuc, count(s.MaDanhMuc) as Tong FROM danhmuc d LEFT JOIN sanpham s ON d.MaDanhMuc=s.MaDanhMuc GROUP BY TenDanhMuc')->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>