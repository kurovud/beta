<?php
class connect{
    public function connect(){
        $conn = mysqli_connect("localhost","vud","123456","db_test");
        if(!$conn){
            echo 'khong ket noi';
        }
        else{
            mysqli_select_db($conn, "db_test");
            mysqli_query($conn, "SET NAMES UTF-8");
            return $conn;
        }
    }
    public function xuatdulieu($sql){
        $link = $this->connect();
        $ketqua = mysqli_query($link, $sql);
        $i = mysqli_num_rows($ketqua);
        if($i>0){
            $dulieu= array();
            while($row = mysqli_fetch_array($ketqua)){
                $idgv=$row['idgv'];
                $mans=$row['mans'];
                $hodem=$row['hodem'];
                $ten=$row['ten'];
                $ngaysinh=$row['ngaysinh'];
                $tenkhoa=$row['tenkhoa'];
                $dulieu[] = array('idgv'=>$idgv,'mans'=>$mans,'hodem'=>$hodem,'ten'=>$ten,'ngaysinh'=>$ngaysinh,'tenkhoa'=>$tenkhoa);

            }
            header("content-Type:application/json; charset=UTF-8");
            echo json_encode($dulieu);
        }
    }
    public function themxoasua($sql){
        $link = $this->connect();
        if(mysqli_query($link, $sql)){
            return 1;
        }
        else{
            return 0;
        }
    }
}



?>