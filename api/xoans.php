<?php
include '../cls_api/clsketnoi.php';
$p = new connect();
if(isset($_REQUEST['idgv']) ){
    $idgv= $_REQUEST['idgv'];
    $p->themxoasua("delete from giangvien  where idgv='$idgv' ");
    
}
?>