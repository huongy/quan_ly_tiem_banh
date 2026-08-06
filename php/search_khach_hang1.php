<?php
    require 'connect.php';
    mysqli_set_charset($conn, 'UTF8');
    $tai_khoan_khach_hang = $_GET['tai_khoan_khach_hang'];
    $sql = "SELECT * FROM `khach_hang` WHERE tai_khoan_khach_hang LIKE '$tai_khoan_khach_hang%'";
    $result = $conn->query($sql);
    echo "<caption>THÔNG TIN KHÁCH HÀNG</caption>
            <tr style='background-color: lightblue; color:white'>
            <th>TÀI KHOẢN KHÁCH HÀNG</th>
            <th>MẬT KHẨU</th>
            <th>HỌ VÀ TÊN</th>
            </tr>";
    if($result->num_rows > 0){
        $col = 0;
        while($row = $result->fetch_assoc()){
            $col++;
            echo '<tr class=';
            if ($col%2 == 0){
                echo 'bg-lb';
            }
            else{
                echo 'bg-yellow';
            }
            echo '>';
            echo '<td>'. $row['tai_khoan_khach_hang'] .'</td>';
            echo '<td>'. $row['mat_khau'] .'</td>';
            echo '<td>'. $row['ho_ten'] .'</td>';
            echo '</tr>';
        }
    }
?>
