<?php
class docapi{
    public function docjson($url){
        $client = curl_init($url);
        curl_setopt($client, CURLOPT_RETURNTRANSFER,1);
        $response = curl_exec($client);
        $results = json_decode($response);
        return $results;


    }
    public function xuatdulieu($url){
        $results = $this->docjson($url);
        echo '<table border="1">
                <tbody>
                    <tr>
                        <td>STT</td>
                        <td>ID GV</td>
                        <td>MA Nhan su</td>
                        <td>ho dem</td>
                        <td>ten</td>
                        <td>ngay sinh</td>
                        <td>ten khoa</td>
                    </tr>';
                    $dem=1;
            foreach($results as $data){
                echo '        <tr>
                                <td>'.$dem.'</td>
                                <td>'.$data->idgv.'</td>
                                <td>'.$data->mans.'</td>
                                <td>'.$data->hodem.'</td>
                                <td>'.$data->ten.'</td>
                                <td>'.$data->ngaysinh.'</td>
                                <td>'.$data->tenkhoa.'</td>
                            </tr>';
                            $dem++;
            }
            echo '    </tbody>
                    </table>';
    }
}


?>



