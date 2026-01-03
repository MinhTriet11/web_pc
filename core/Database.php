<?php 
class Database{
    private $__conn;
    function __construct()
    {
        global $db_config;
        $this->__conn = Connection::getInstance($db_config);
    }


    //them du lieu
    public function insertData($table, $data){
        
        if (!empty($data)){
            $fieldStr = '';
            $valueStr = '';

            foreach ($data as $key=>$value){
                $fieldStr .= $key.', ';
                $valueStr .= ":".$key.", ";
            }

            
            $fieldStr = rtrim($fieldStr, ', ');
            $valueStr =rtrim($valueStr, ', ');

            $sql = "INSERT INTO $table ($fieldStr) VALUES ($valueStr) ";


            if (!empty($data)){
                $status = $this->query($sql, $data);
            }else{
                $status = $this->query($sql);
            }

            if ($status){
                return true;
            }

            return false;
        }


    }

    //cap nhat du lieu
    public function updateData($table, $data, $condition = ''){
        if (!empty($data)){
            $updateStr = '';

            foreach ($data as $key=>$value){
                $updateStr .= $key.'= :'.$key.', ';
            }

            $updateStr = rtrim($updateStr,', ');

            if (!empty($condition)){
                $sql = "UPDATE $table SET $updateStr WHERE $condition";
            }else{
                $sql = "UPDATE $table SET $updateStr";
            }

            if (!empty($data)){
                $status = $this->query($sql, $data);
            }else{
                $status = $this->query($sql);
            }


            if ($status){
                return true;
            }

            return false;
            
        }
    }

    //xoa du lieu
    public function deleteData($table, $data ,$condition = ''){
        if (!empty($condition)){
            $sql = "DELETE FROM $table WHERE $condition ";
        }else{
            $sql = "DELETE FROM $table ";
        }

        if (!empty($data)){
                $status = $this->query($sql, $data);
            }else{
                $status = $this->query($sql);
            }

            if ($status){
                return true;
            }

            return false;
    }


    //query 
    public function query($sql, $data = []){
        try {

            $statement = $this->__conn->prepare($sql);
            
            if (!empty($data)){
                $statement->execute($data);
            }else{
                $statement->execute();
            }
            return $statement;
        } catch (Exception $exception) {
            $mess = $exception->getMessage();
            $data['message'] = $mess;
            $data['file'] = $exception->getFile();
            $data['line'] = $exception->getLine();
            App::$app->loadError('database', $data);
            die();
        }
    }


    //Trả về id mới nhất sau khi đã insert
    function lastInsertId()
    {
        return $this->__conn->lastInsertId();
    }

    //lay so dong truy van
    public function getRows($sql, $data = ''){
        if (!empty($data)){
            $statement = $this->query($sql, $data);
        }else{
            $statement = $this->query($sql);
        }

        if (is_object($statement)){
            return $statement->rowCount();
            
        }
        return false;
    }
}



?>