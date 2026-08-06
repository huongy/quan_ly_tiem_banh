<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.4.2/css/all.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="hd.css">
    <link rel="stylesheet" href="ft.css">
    <link rel="stylesheet" href="them_sp.css">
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
                            <li class="nav__item"><a href="item.php">Sản phẩm</a>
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
            <h2> Sản phẩm </h2>
            <h3><span><a href="item.php">Trang chủ</a> > Product</span></h3>
        </div>
    </header>

    <div class="container">
    <div class="tintuc">
            <h2>Sửa sản phẩm</h2>
        </div>
        <section>
            <div class = "update_sp">
                <?php
                    if(isset($_GET["id_san_pham"]))
                    {
                        require 'connect.php';
                        $id_san_pham = $_GET['id_san_pham'];
                        $sql_select = "SELECT * FROM `san_pham` WHERE `id_san_pham` = $id_san_pham";
                        $row = ($conn->query($sql_select))->fetch_assoc();
                    }
                ?>
                <form action="" method = "POST" enctype="multipart/form-data">
                    <div class="input-group">
                        Nhập tên sản phẩm mới : <br>
                        <input type="text" class = "name" name="name" value = "<?php echo $row['ten_san_pham']; ?>"> <br>
                    </div>
                    <div class="input-group">
                        Nhập giá mới : <br>
                        <input type="text" class = "gia" name="gia" id = "gia" value = "<?php echo $row['gia']; ?>"> <br>
                        <span id="span"></span>
                    </div>
                    <div class="input-group">
                        Nhập URL mới : <br>
                        <input type="text" class = "url" name="url" id = "url" value = "<?php echo $row['url']; ?>"> <br>
                        <span id="span"></span>
                    </div>
                    <div class="input-group">
                        Thêm ảnh mới : <br>
                        <input type="file" name="image"> <br>
                    </div>
                    <div class="input-group">
                        Nhập loại bánh : <br>
                        <input type="text" class = "loai_banh" name="loai_banh" id = "loai_banh" value = "<?php echo $row['loai_banh']; ?>"> <br>
                        <span id="span"></span>
                    </div>
                    <div class="input-group">
                        Nhập tình trạng bánh : <br>
                        <input type="text" class = "tinh_trang" name="tinh_trang" id = "tinh_trang" value = "<?php echo $row['tinh_trang']; ?>"> <br>
                        <span id="span"></span>
                    </div>
                    <div style="text-align: center;">
                        <button type="submit" name="update" class ="submit" id = "submit">Update</button> 
                    </div>
                    <?php
                        if(isset($_GET["id_san_pham"]) and isset($_POST["update"]))
                        {
                            require 'connect.php';
                            $id_san_pham = $_GET['id_san_pham'];
                            $ten_san_pham = $_POST['name'];
                            $gia = $_POST['gia'];
                            $url = $_POST['url'];
                            $loai_banh = $_POST['loai_banh'];
                            $tinh_trang = $_POST['tinh_trang'];
                            $image = $_FILES['image']['name'];
                            if ($image != '')
                            {
                                $sql_update_pro= "UPDATE `san_pham` SET `ten_san_pham`='$ten_san_pham',`gia`=' $gia',`url`='$url',`loai_banh`='$loai_banh',`tinh_trang`='$tinh_trang' WHERE id_san_pham = $id_san_pham";
                                $sql_update_img = "UPDATE `img_product` SET `img`='$image' WHERE id_san_pham = $id_san_pham";
                                if ($conn->query($sql_update_pro) == TRUE AND $conn->query($sql_update_img) == TRUE )
                                {
                                    echo '<script>alert("Đã upload thành công!");</script>';
                                }
                                else
                                {
                                    echo "Bạn gặp lỗi không thể update : " . $conn->error;
                                }
                            }
                            else 
                            {
                                $sql_update_pro= "UPDATE `san_pham` SET `ten_san_pham`='$ten_san_pham',`gia`=' $gia',`url`='$url',`loai_banh`='$loai_banh',`tinh_trang`='$tinh_trang' WHERE id_san_pham = $id_san_pham";
                                if ($conn->query($sql_update_pro) == TRUE)
                                {
                                    echo '<script>alert("Đã upload thành công!");</script>';
                                }
                                else
                                {
                                    echo "Bạn gặp lỗi không thể update : " . $conn->error;
                                }
                            }
                            echo '<br>';
                            echo 'Thông tin trên là thông tin khi bạn chưa update vui lòng quay về trang sản phẩm xem thông tin';
                        }
                    ?>
                </form>
                <a href="item.php" class = "return">Quay về</a>
            </div>
    </div>

        <footer>
            <div class="footer"> 
                <div class="ft_pay">
                    <div><img src="../ảnh/image_web/logo.png" width="30%"  alt=""></div>
                    <div>Hãy đến với Dola Bakery và hãy để những món bánh tuyệt vời của chúng tôi làm cho cuộc sống bạn
                        thêm ngọt ngào</div>
                    <div class="yellow">HÌNH THỨC THANH TOÁN</div>
                    <div>
                        <!-- <img src="/img/payment_1.jpg" alt="">
                    <img src="/img/payment_2.jpg" alt="">
                    <img src="/img/payment_3.jpg" alt=""> -->
                    </div>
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
</html>