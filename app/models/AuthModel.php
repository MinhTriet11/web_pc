<?php 
class AuthModel extends Model{

    public function where()
    {
        return 'email=:email';
    }

    public function tableFill()
    {
        return 'khachhang';
    }

    public function fieldFill()
    {
        return '*';
    }

    public function getUser($data = [], $keyword = '', $limit = ''){
        return $this->db->query('SELECT '.$this->fieldFill().' FROM '. $this->tableFill().' WHERE '.$this->where(), $data)->fetch(PDO::FETCH_ASSOC);
    }

    public function addUser($data = []){
        $this->db->insertData($this->tableFill(), $data);
    }

    public function updateUser($data = [], $condition = ''){
        $this->db->updateData($this->tableFill(), $data, $condition);
    }

    public function deleteUser(){

    }

    public function addToken($data = []){
        return $this->db->insertData('tokenlogin', $data);
    }

    public function countUser($data = []){
        $sql = "SELECT * FROM khachhang WHERE email=:email";
        return $this->db->getRows($sql, $data);
    }
}

?>