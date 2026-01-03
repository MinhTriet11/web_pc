<?php
/*
* Ke thua tu class model
**/

class HomeModel extends Model{
    // private $table = 'sanpham';

    function where()
    {
        return '';
    }

    function tableFill(){
        return 'sanpham';
    }

    function fieldFill(){
        return '*';
    }

    

}

?>