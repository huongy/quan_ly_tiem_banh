<!DOCTYPE html>
<html lang="vi" dir="ltr">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.4.2/css/all.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="hd.css">
    <link rel="stylesheet" href="ft.css">
    <link rel="stylesheet" href="them_sp.css">
    <meta charset="utf-8">
    <title>Xóa sản phẩm</title>
    <style>
        caption{
            font-size: 20px;
        }
        th{
            background-color: rgb(235, 192, 118);
        }
        .delete{
            border: 1px solid lightpink;
            border-radius: 5px;
            background-color: rgb(235, 192, 118);
            color: rgb(246, 33, 65);
            padding: 5px;
        }
        .mid_content{
            margin-left: 30% ;
        }
    </style>
</head>
<body>
    <header>
        <div class="header">
            <nav>
                <div class="nav">
                    <img class="img_head" src="../ảnh/image_web/logo3.png" width="20%" alt="">
                    <div class="nav__list">
                        <ul >
                            <li class="nav__item"><a href="">Trang chủ</a></li>
                            <li class="nav__item"><a href="nhap_gioi_thieu1.html">Giới thiệu</a></li>
                            <li class="nav__item"><a href="">Sản phẩm</a>
                                <ul class="item--c2">
                                    <div>
                                        <li><a id="item--c2-center" href="">Bánh kem</a></li>
                                        <li><a href="">Bánh sinh nhật</a></li>
                                        <li><a href="">Bánh sự kiện</a></li>
                                        <li><a href="">Bánh cho trẻ em</a></li>
                                    </div>
                                    <div>
                                        <li><a id="item--c2-center" href="">Bánh mì</a></li>
                                        <li><a href="">Bánh mì kẹp</a></li>
                                        <li><a href="">Bánh cán lớp</a></li>
                                        <li><a href="">Bánh gối</a></li>
                                        <li><a href="">Bánh mì ngọt</a></li>
                                    </div>
                                    <div>
                                        <li><a id="item--c2-center" href="">Bánh ngọt</a></li>
                                        <li><a href="">Bánh bông lan</a></li>
                                        <li><a href="">Bánh Chiffon</a></li>
                                        <li><a href="">Bánh cuộn</a></li>
                                        <li><a href="">Bánh su kem</a></li>
                                    </div>
                                    <div>
                                        <li><a id="item--c2-center" href="">Bánh tráng miệng</a></li>
                                        <li><a href="">Bánh miếng</a></li>
                                        <li><a href="">Bánh mousse</a></li>
                                        <li><a href="">Tiramisu/ Caramen</a></li>
                                        <li><a href="">Sữa chua</a></li>
                                        <li><a href="">Panna cotta & Pudding</a></li>
                                    </div>
                                </ul>
                            </li>
                            <li class="nav__item"><a href="nhap_tin_tuc1.html">Tin tức</a></li>
                            <li class="nav__item"><a href="">Liên hệ</a></li>
                            <li class="nav__item"><a href="">Hệ thống cửa hàng</a></li>
                        </ul>
                        <ul >
                            <li class="nav__item"><a href=""><i class="fa-solid fa-magnifying-glass"></i></a></li>
                            <li class="nav__item"><a href=""><i class="fa-solid fa-user"></i></a>
                                <ul class="item-c2">
                                    <div>
                                        <li><a href="">Đăng kí</a></li>
                                        <li><a href="">Đăng nhập</a></li>
                                    </div>
                                </ul>
                            </li>
                            <li class="nav__item"><a href=""><i class="fa-solid fa-cart-shopping"></i></a></li>
                        </ul>
                    </div>
                </div>
            </nav>
        </div>
        <div class="allpro">
            <h2> Tin tức </h2>
            <h3><span><a href="item.php">Trang chủ</a> > Product</span></h3>
        </div>
    </header>
    <div class="mid_content">
    <?php
        echo '<form method="post" action="">';
        require "connect.php";
        mysqli_set_charset($conn, 'UTF8');
        $sql = "SELECT * FROM img_product";
        $result = $conn->query($sql); 
        if ($result->num_rows > 0) { 
            echo " <form>
                    <table  border = '2px'>
                    <caption><b>Xóa sản phẩm</b></caption>
                    <tr>
                        <th>Select</th>
                        <th>ID Image</th>
                        <th>ID Sản phẩm</th>
                        <th>Img</th>
                    </tr>";
            while ($row = $result->fetch_assoc()) { 
                echo "<tr>
                        <td><input type='checkbox' name='checkbox[]' value='" . $row['id_image'] . "' /></td>
                        <td>" . $row['id_image'] . "</td>
                        <td>" . $row['id_san_pham'] . "</td>
                        <td>" . $row['img'] . "</td>
                    </tr>";
            }
            echo "</table> 
                <input type='submit' class='delete' name='delete' value='XÓA SẢN PHẨM'/>
            </form>";

            if (isset($_POST['delete'])) {
                if (isset ($_POST['checkbox'])) {
                    $chkarr = $_POST['checkbox'];
                    foreach ($chkarr as $id) { 
                        $sql = "DELETE FROM img_product WHERE id_image = '$id'";
                        $sql_del_pro = "DELETE FROM san_pham WHERE id_san_pham = '$id'";
                        $result1 = $conn->query($sql);
                        $result2 = $conn->query($sql_del_pro);
                        if($result1 == TRUE AND $result2 == TRUE){
                            echo "Đã xóa Sản phẩm được chọn";
                        }
                        else{
                            echo "Lỗi". $error;
                        }
                    }
                }
            }
        }
        $conn->close();
    ?>
    <p><a href="item.php">Quay lai</a></p>
    </div>
    <footer>
        <div class="footer"> 
            <div class="ft_pay">
                <div><img src="../ảnh/image_web/logo.png" width="30%"  alt=""></div>
                    <div>Hãy đến với Plendid Bakery và hãy để những món bánh tuyệt vời của chúng tôi làm cho cuộc sống bạn
                        thêm ngọt ngào</div>
                    <div class="yellow">HÌNH THỨC THANH TOÁN</div>
                    <!-- <div>
                        <img src="/img/payment_1.jpg" alt="">
                    <img src="/img/payment_2.jpg" alt="">
                    <img src="/img/payment_3.jpg" alt="">
                    </div> -->
                </div>
                <div class="ft_policy">
                    <div class="yellow">CHÍNH SÁCH</div>
                    <div class="policy">Chính sách thành viên</div>
                    <div class="policy">Chính sách thanh toán</div>
                    <div class="policy">Hướng dẫn mua hàng</div>
                    <div class="policy">Quà tặng tri ân</div>
                    <div class="policy">Bảo mật thông tin cá nhân</div>
                </div>
                <div class="ft_inf">
                    <div class="yellow">THÔNG TIN CHUNG</div>
                    <div class="inf"><span id="yellow">Địa chỉ: </span>70 Lữ Gia, Phường 15, Quận 11, TP.HCM</div>
                    <div class="inf"><span id="yellow">Điện thoại:</span>1900 6750</div>
                    <div class="inf"><span id="yellow">Email: </span>lyt10273@gmail.com</div>
                    <div class="yellow">LIÊN KẾT SÀN</div>
                </div>
                <div class="ft_sp">
                    <div class="yellow">HỖ TRỢ</div>
                    <div class="sp" style="font-weight: bold;">MUA ONLINE (08:00 - 21:00 mỗi ngày)</div>
                    <div class="yellow">19006750</div>
                    <div class="sp">Tất cả các ngày trong tuần (Trừ tết Âm Lịch)</div>
                    <div class="sp" style="font-weight: bold;">GÓP Ý & KHIẾU NẠI (08:30 - 20:30)</div>
                    <div class="yellow">19006750</div>
                    <div class="sp">Tất cả các ngày trong tuần (Trừ tết Âm Lịch)</div>
                    <div class="yellow">MẠNG XÃ HỘI</div>
                </div>
            </div>
        </div>
    </footer>
</body>
</html