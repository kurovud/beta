<?php
include '../cls_api/clsketnoi.php';
$p = new connect();
if(isset($_REQUEST['idgv'])&& isset($_REQUEST['mans']) && isset($_REQUEST['hodem']) &&isset($_REQUEST['ten']) &&isset($_REQUEST['ngaysinh']) &&isset($_REQUEST['idkhoa']) ){
    $idgv= $_REQUEST['idgv'];
    $mans= $_REQUEST['mans'];
    $hodem= $_REQUEST['hodem'];
    $ten= $_REQUEST['ten'];
    $ngaysinh= $_REQUEST['ngaysinh'];
    $idkhoa= $_REQUEST['idkhoa'];
    $p->themxoasua("update giangvien set idgv='$idgv',mans='$mans',hodem='$hodem',ten='$ten',ngaysinh='$ngaysinh',idkhoa='$idkhoa' where idgv='$idgv'"); 
}
?>