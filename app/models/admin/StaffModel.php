<?php
class StaffModel extends Model{

    public function where()
    {
        return 'MaAdmin=:MaAdmin';
    }

    public function tableFill()
    {
        return 'admin';
    }

    public function fieldFill()
    {
        return '*';
    }

    public function getAdmin($offset = '', $limit = '', $keyword = ''){
        
        $sql = 'SELECT MaAdmin, HoTen, email, Phone, status, created_at FROM admin WHERE 1 ';
        
        //keyword
        if(!empty($keyword)){
            $sql.=" AND HoTen LIKE '%$keyword%' ";
        }

        $sql.= " ORDER BY created_at DESC LIMIT $offset, $limit";
        
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update($dataUpdate = []){
        return $this->db->updateData($this->tableFill(), $dataUpdate, $this->where());
    }

    public function countAdmin($keyword = ''){
        $sql = 'SELECT HoTen FROM admin WHERE 1';

        if(!empty($keyword)){
            $sql.=" AND HoTen LIKE '%$keyword%' ";
        }

        return $this->db->getRows($sql); 
    }

    public function delete($dataDelete = []){
        return $this->db->deleteData($this->tableFill(), $dataDelete, $this->where());
    }

    public function lastInsertId()
    {
        return $this->db->lastInsertId();
    }
}

?>