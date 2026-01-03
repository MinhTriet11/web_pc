<?php 
class Pagination{
    public $totalRecords;
    public $limit;
    public $page;
    public $totalPages;
    public $url;

    public function __construct($totalRecords = 10, $page=1, $limit=3, $url = ''){
        $this->totalRecords = $totalRecords;
        $this->limit = $limit;
        $this->page = max($page,1); //>=1
        $this->totalPages = ceil($totalRecords/$limit);
        $this->url = $url;
    } 


    public function getOffset(){
        return ($this->page - 1 )*$this->limit;
    }

    public function createLinks($client = '', $adjacents = 2){

        if ($client == 'client'){

            if ($this->totalPages <=1) return '';
    
            $html = '<div class="col-12 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="pagination d-flex justify-content-center mt-5">';

             //Previous
            if ($this->page>1){
                $html.= '<a href="'.$this->url.'?page='.($this->page-1).''.$this->queryString($this->page).'" class="rounded">&laquo;</a>';
            }else{
                $html.= '<a class="rounded disabled">&laquo;</a>';

            }

            //trang
            for ($i = 1; $i<= $this->totalPages; $i++){
                if ($i == $this->page){
                    $html .= '<a class="active rounded">'.$i.'</a>';
                    
                }else{
                    $html.= '<a href="'.$this->url.'?page='.$i.''.$this->queryString($this->page).'" class="rounded">'.$i.'</a>';
                }
            }

            //next
            if ($this->page < $this->totalPages){
                $html.= '<a href="'.$this->url.'?page='.($this->page+1).''.$this->queryString($this->page).'" class="rounded">&raquo;</a>';
            }else{
                $html.= '<a class="rounded disabled">&raquo;</a>';
            }

            $html.= '</div></div>';

        }else{

        //admin
            if ($this->totalPages <=1) return '';
    
            $html = '<nav aria-label="Page navigation example">
                    <ul class="pagination justify-content-end">';
            
            //Previous
            if ($this->page>1){
                $html.= '<li class="page-item">
                    <a class="page-link" href="'.$this->url.'?page='.($this->page-1).''.$this->queryString($this->page).'" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a></li>';
            }else{
                $html .= '<li class="page-item disabled">
                            <span class="page-link">&laquo;</span>
                          </li>';
            }
    
            //trang
            for ($i = 1; $i<= $this->totalPages; $i++){
                if ($i == $this->page){
                    $html .= '<li class="page-item active"><span class="page-link">'.$i.'</span></li>';
                }else{
                    $html .= '<li class="page-item"><a class="page-link" href="'.$this->url.'?page='.$i.''.$this->queryString($this->page).'">'.$i.'</a></li>';
                }
            }
    
            //next
            if ($this->page < $this->totalPages){
                $html .= '<li class="page-item">
                        <a class="page-link" href="'.$this->url.'?page='.($this->page + 1).''.$this->queryString($this->page).'" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                        </li>';
            }else{
                $html .= '<li class="page-item disabled">
                            <span class="page-link">&raquo;</span>
                          </li>';
            }
            $html.= '</ul></nav>';

        }
    

        return $html;
    }

    //xu ly chuoi url khi vua search vua phan trang
    public function queryString($i){
        
        if (!empty($_SERVER['QUERY_STRING'])){
            $queryString = $_SERVER['QUERY_STRING'];
            $queryString = str_replace('page='.$i, '', $queryString);
            $queryString = trim($queryString,'&');
            $queryString = '&'.$queryString;
            $queryString = rtrim($queryString,'&');
            return $queryString;

        }
        return false;
    }
}


?>