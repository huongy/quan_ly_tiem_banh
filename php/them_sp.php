<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Them tin tuc</title>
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
    <div class="container" >
        <!-- <div id="icon">
            <a href="trang_chu.html"><i class="fa-solid fa-arrow-left icon_datlich"></i></a>
        </div> -->
        <div class="tintuc">
            <h2>Thêm san pham</h2>
        </div>
        <div class="phu_de1">
            Vui lòng nhập đủ thông tin!
        </div>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="input-group">
                <span class="input-group-text" id="basic-addon1">Tên sản phẩm</span>
                <input type="text" class="form-control" name="ten_san_pham" aria-label="Username"
                    aria-describedby="basic-addon1">
            </div>
    
            <div class="input-group">
                <span class="input-group-text" id="basic-addon2">Ảnh</span>
                <input type="file" class="form-control" name="image" 
                    aria-label="Recipient's username" aria-describedby="basic-addon2">
            </div>
            <div class="input-group">
                <span class="input-group-text">Giá</span>
                <textarea class="form-control" name="gia" aria-label="With textarea"></textarea>
            </div>

            <div class="input-group">
                <span class="input-group-text">URL</span>
                <input type="text" name="url" class="form-control" >
            </div>
            <div class="input-group">
                <span class="input-group-text">Loại bánh</span>
                <textarea class="form-control" name="loai_banh" aria-label="With textarea"></textarea>
            </div>
            <div class="input-group">
                <span class="input-group-text">Tình trạng</span>
                <textarea class="form-control" name="tinh_trang" aria-label="With textarea"></textarea>
            </div>

            <label for="basic-url" class="form-label"><b id="hen_kham">Bạn có thể hẹn Plendid bất cứ khi nào
                    ^^</b></label>
            <div style="text-align: center;">
                <button type="submit" name="upload" class ="submit">POST</button>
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
        <?php
        require 'connect.php';
        if (isset($_POST['ten_san_pham'])) 
        {
        $ten_san_pham = $_POST['ten_san_pham'];
        $gia = $_POST['gia'];
        $url =$_POST['url'];
        $loai_banh =$_POST['loai_banh'];
        $tinh_trang =$_POST['tinh_trang'];
        $sql_san_pham = "INSERT INTO `san_pham`(`ten_san_pham`, `gia`, `url`, `loai_banh`, `tinh_trang`) VALUES ('$ten_san_pham','$gia','$url','$loai_banh','$tinh_trang')";
        $result_san_pham = $conn -> query($sql_san_pham);
        if ($result_san_pham == TRUE)
        {
            $sql = "SELECT `id_san_pham` FROM `san_pham` ORDER BY `id_san_pham` DESC LIMIT 1";
            $row = $conn -> query($sql) -> fetch_assoc();
            $id_san_pham = $row["id_san_pham"];
            $image = $_FILES["image"];
            $image_product = $image["name"];
            // echo $image_product;
            $sql_img_san_pham = "INSERT INTO `img_product`( `id_san_pham`, `img`) VALUES ('$id_san_pham','$image_product')";
            $result_img = $conn -> query($sql_img_san_pham);
            if($result_img == TRUE)
            {
                // echo '<script>alert("Đã upload thành công!");</script>';
                echo 'Them thanh cong';
                echo '<a href="item.php">ve trang item</a>';
            }
            else
            {
                echo "Thêm ảnh thất bại". $errors;
            }
            // $sql = "SELECT * FROM `san_pham` INNER JOIN img_product ON img_product.id_san_pham = san_pham.id_san_pham";
            // $result_question = $conn -> query($sql);
            // while ($row = $result_question -> fetch_assoc())
            // {
            //     $url_show = $row["url"];
            //     $img_show = $row["img"];
            //     echo "<a href='$url_show'><img src='../item/img_item/$img_show'></a>";
            // }
        }
        $conn -> close();
        }
        ?>
        </form>
</body>
</html>