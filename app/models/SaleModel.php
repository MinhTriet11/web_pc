<?php
class SaleModel extends Model{
    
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

    
}

?>