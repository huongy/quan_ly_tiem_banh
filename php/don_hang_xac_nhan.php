<!DOCTYPE html>
<html lang="vi" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch hẹn</title>
    <style>
        a {
            display: block; /* để full td nếu k chỉ nhấp vào chữ mới ấn dc link */
            text-decoration: none;
            color: black;
        }
        table {
            border-collapse: collapse;
            margin-left: 31%;
        }
        th {
            height: 40px;
        }
        td {
            width: 200px;
            height: 30px;
        }
        .bg-lb {
            background-color: lightblue;
        }
        .bg-yellow {
            background-color: lightyellow;
        }
        caption {
            font-weight: bold;
            font-size: 130%;
        }
        #xac_nhan {
            cursor: pointer; /* con trỏ chuột sẽ thay đổi hình dạng sang mũi tên trỏ cho biết rằng phần tử đó có thể được click */
        }
    </style>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('xac_nhan')) {
                    const row = e.target.closest('tr');
                    const id_don_hang = row.querySelector('.id_don_hang').textContent;
                    const tai_khoan_nhan_vien = row.querySelector('.tai_khoan_nhan_vien').textContent;

                    fetch(`xac_nhan_don_hang.php?id_don_hang=${id_don_hang}&tai_khoan_nhan_vien=${tai_khoan_nhan_vien}`)
                        .then(response => response.text())
                        .then(data => {
                            alert('success');
                            location.reload();
                        })
                        .catch(error => {
                            alert('error');
                            console.error('Error:', error);
                        });
                }
            });
        });
    </script>
</head>
<body>
    <table border="1px">
        <caption>Danh sách các lịch hẹn</caption>
        <tr style='background-color: blue; color:white'>
            <th>ID đơn hàng</th>
            <th>Tài khoản nhân viên</th>
            <th>Tài khoản khách hàng</th>
            <th>ID Trạng thái</th>
            <th>Thời gian đặt</th>
            <th>Thời gian xác nhận đơn</th>
            <th>Sđt</th>
            <th>Địa chỉ</th>
            <th>Hành động</th>
        </tr>

<?php
session_start();
if (isset($_SESSION['tai_khoan_nhan_vien'])){
    $tai_khoan_nhan_vien = $_SESSION['tai_khoan_nhan_vien'];

    require 'connect.php';
    mysqli_set_charset($conn, 'UTF8');

    $sql = 'SELECT * FROM don_hang';
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $col = 0;
        while ($row = $result->fetch_assoc()) {
            $col++;
            $row_class = $col % 2 == 0 ? 'bg-lb' : 'bg-yellow';
            echo "<tr class='$row_class'>";
            echo "<td class='id_don_hang'>" . htmlspecialchars($row['id_don_hang']) . "</td>";
            echo "<td class='tai_khoan_nhan_vien'>" . htmlspecialchars($tai_khoan_nhan_vien) . "</td>";
            echo "<td>" . htmlspecialchars($row['tai_khoan_khach_hang']) . "</td>";
            echo "<td>" . htmlspecialchars($row['trang_thai']) . "</td>";
            echo "<td>" . htmlspecialchars($row['thoi_gian']) . "</td>";
            echo "<td>" . htmlspecialchars($row['don_hang_xac_nhan']) . "</td>";
            echo "<td>" . htmlspecialchars($row['sdt']) . "</td>";
            echo "<td>" . htmlspecialchars($row['dia_chi']) . "</td>";
            if ($row['trang_thai'] == 0) {
                echo '<td><img src="../img/v.png" with="65px" height="40px" class="xac_nhan" ></td>';
            } 
            else {
                echo '<td>Đã xác nhận</td>';
            }
            echo '</tr>';
        }
    }
}

$conn->close();
?>

    </table>
</body>
</html>
