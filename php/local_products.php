<?php
require 'connect.php';

$sql = "SELECT * FROM `san_pham` ORDER BY id_san_pham DESC LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<img src='" . $row["image"] . "' alt='" . $row["ten_san_pham"] . "'>";
        echo "<h3>" . $row["ten_san_pham"] . "</h3>";
        echo "<p class='price'>" . $row["gia"] . "</p>";
    }
} else {
    echo "Không có sản phẩm nào.";
}

$conn->close();
?>
