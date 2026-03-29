<?php
include '../cls_api/clsketnoi.php';
$p = new connect();
$p->xuatdulieu("select g.idgv,g.mans,g.hodem,g.ten,g.ngaysinh,k.tenkhoa from giangvien g join khoa k on g.idkhoa=k.idkhoa ");

?>