<?php 
//base model
abstract class Model extends Database{
    protected $db;
    function __construct()
    {
        $this->db = new Database();
    }
    abstract function where();

    abstract function tableFill();

    abstract function fieldFill();

    public function getAll(){
        $tableName = $this->tableFill();
        $fieldSelect = $this->fieldFill();

        if (empty($fieldSelect)){
            $fieldSelect = '*';
        }
        $sql = "SELECT $fieldSelect FROM $tableName";

        $query = $this->db->query($sql); //vì khởi tạo db = new database nên phải gọi thông qua db ;
        if (!empty($query)){
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }
        return false;
    }

    public function first($data = [], $where = ''){
        $tableName = $this->tableFill();
        $fieldSelect = $this->fieldFill();
        $sql = "SELECT $fieldSelect FROM $tableName";

         if (empty($fieldSelect)){
            $fieldSelect = '*';
        }
        $sql = "SELECT $fieldSelect FROM $tableName WHERE $where ";

        $query = $this->db->query($sql , $data); //vì khởi tạo db = new database nên phải gọi thông qua db ;
        if (!empty($query)){
            return $query->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }
}
?>