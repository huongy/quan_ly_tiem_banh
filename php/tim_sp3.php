<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRODUCTS</title>
    <link rel="stylesheet" href="all_item.css">
    <link rel="stylesheet" href="ft.css">
    <link rel="stylesheet" href="../css/pro_detail.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.4.2/css/all.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Borel&family=Croissant+One&family=Dancing+Script&family=Inconsolata:wght@300;500&family=Lato:wght@300&family=Martian+Mono:wght@300&family=Mooli&family=Pacifico&family=Playball&family=Roboto+Condensed&family=Roboto+Mono:ital@1&family=Roboto:ital@1&display=swap"
        rel="stylesheet">
        <style>
            #searchForm {
                display: none; /* Mặc định ẩn form */
                position: absolute;
                margin-top: 20px ;
                right: 5px;
                top: 60px;
                z-index: 1000;
                background: white;
                padding: 10px;
                border: 1px solid #cd9b32;
                border-radius: 5px;
                width: 100%;
                height:80px;
            }
            .search {
                margin-top: 10px;
                margin-left: 25% ;
                width: 50%;
                padding: 10px;

            }
    </style>
    <script>
        function toggleSearchForm() {
            var form = document.getElementById("searchForm");
            if (form.style.display === "none" || form.style.display === "") {
                form.style.display = "block"; // Hiển thị form
            } else {
                form.style.display = "none"; // Ẩn form
            }
        }
    </script>
</head>
<body>
    <header>
        <div class="header">
            <nav>
                <div class="nav">
                    <div class="nav__img">
                        <img src="../ảnh/image_web/logo2.png" width="30%" alt="">
                    </div>
                    <ul class="nav__list">
                        <li class="nav__item"><a href="">Trang chủ</a></li>
                        <li class="nav__item"><a href="">Giới thiệu</a></li>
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
                        <li class="nav__item"><a href="">Tin tức</a></li>
                        <li class="nav__item"><a href="">Liên hệ</a></li>
                        <li class="nav__item"><a href="">Hệ thống cửa hàng</a></li>
                    </ul>

                    <ul class="nav__list">
                        <li class="nav__item" onclick="toggleSearchForm()">
                                <i class="fa-solid fa-magnifying-glass"></i>
                        </li>
                        <div id="searchForm">
                            <form method="GET" action="">
                                <input type="text" class = "search"name="search" placeholder="Tìm kiếm sản phẩm">
                                <button type="submit">Tìm kiếm</button>
                            </form>
                        </div>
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
            </nav>
        </div>
        <div class="allpro">
            <h2> Tất cả sản phẩm </h2>
        </div>
    </header>
    <p></p>
    <!-- Nội dung trang -->
    <div class="introduce">
        <div class="int--img">
            <img src="../ảnh/image_item/img_top1.webp" alt="">
            <h3 class="int--font">Bánh kếp</h3>
            <div class="int--font-s"><a href="">Xem ngay</a></div>
        </div>
        <div class="int--img">
            <img src="../ảnh/image_item/img_top2.webp" alt="">
            <h3 class="int--font">Bánh su kem</h3>
            <div class="int--font-s"><a href="">Xem ngay</a></div>
        </div>
        <div class="int--img">
            <img src="../ảnh/image_item/img_top3.webp" alt="">
            <h3 class="int--font">Bánh mì nướng</h3>
            <div class="int--font-s"><a href="">Xem ngay</a></div>
        </div>
        <div class="int--img">
            <img src="../ảnh/image_item/img_top4.webp" alt="">
            <h3 class="int--font">Bánh khác</h3>
            <div class="int--font-s"><a href="">Xem ngay</a></div>
        </div>
    </div>

    <div class="allpro">
        <h2 style="color: black;"> Tất cả sản phẩm </h2>
    </div>

    <div class="img--title">
        <img src="../img/title.png" alt="">
    </div>

    <div class="container">
        <div class="pro--item">
            <div id="dir--pro">
                <div class="dir--pro">
                    <div id="title">DANH MỤC SẢN PHẨM</div>
                    <ul>
                        <li><a href="">Bánh mì</a></li>
                        <li><a href="">Bánh kem </a></li>
                        <li><a href="">Bánh khô</a></li>
                        <li><a href="">Bánh ngọt</li>
                        <li><a href="">Bánh tráng miệng</li>
                        <li><a href="">Bánh đông lạnh </li>
                        <li><a href="">Bánh theo mùa</a></li>
                    </ul>
                </div>
                <div class="san_pham">
                    <h2>Bộ Lọc sản phẩm</h2>
                    <p>Giúp bạn tìm sản phẩm nhanh hơn</p>
                </div>

                <div class="dir--pro">
                    <div id="title"> KHOẢNG GIÁ</div>
                    <ul class="content">
                        <div>
                            <a href=""><input type="checkbox"> 0đ - 50.000đ</a>
                        </div>
                        <div>
                            <a href=""><input type="checkbox"> 50.000đ - 100.000đ</a>
                        </div>
                        <div>
                            <a href=""><input type="checkbox"> 100.000đ - 200.000đ</a>
                        </div>
                        <div>
                            <a href=""><input type="checkbox"> 200.000đ - 500.000đ</a>
                        </div>
                        <div>
                            <a href=""><input type="checkbox"> Trên 500.000đ</a>
                        </div>
                    </ul>
                </div>
                <div class="dir--pro">
                    <div id="title">CÁC LOẠI BÁNH</div>
                    <ul class="content">
                        <div>
                            <a href=""><input type="checkbox"> Bánh mì</a>
                        </div>
                        <div>
                            <a href=""><input type="checkbox"> Bánh kem</a>
                        </div>
                        <div>
                            <a href=""><input type="checkbox"> Bánh miếng</a>
                        </div>
                        <div>
                            <a href=""><input type="checkbox"> Bánh ngọt</a>
                        </div>
                        <div>
                            <a href=""><input type="checkbox"> Bánh mousse</a>
                        </div>
                        <div>
                            <a href=""><input type="checkbox"> Bánh khô</a>
                        </div>
                        <div>
                            <a href=""><input type="checkbox"> Bánh tráng miệng</a>
                        </div>
                    </ul>
                </div>
            </div>
            <ul class="products">
                <?php
                require 'connect.php';
                $search_keyword = isset($_GET['search']) ? $_GET['search'] : '';
                $sql_item = "SELECT * FROM `san_pham` INNER JOIN img_product ON img_product.id_san_pham = san_pham.id_san_pham WHERE ten_san_pham LIKE '%$search_keyword%'";
                $result_item = $conn -> query($sql_item);
                while ($row = $result_item -> fetch_assoc())
                {
                    $ten_san_pham = $row['ten_san_pham'];
                    $img_product = $row['img'];
                    $gia = $row['gia'];
                    $url = $row['url'];
                    $id_product = $row["id_san_pham"];
                    if($id_product<=24)
                    {
                        echo '<li>';
                        echo '<div class="product-item"> 
                                <div class="product-top">';
                        echo "<a href='$url'><img src='../item/img_item/$img_product'></a>";
                        echo '</div>';
                        echo '<div class="product-info">';
                        echo '<h3>' . $ten_san_pham . '</h3>';
                        echo '<div class="pro--cost">';
                        echo '<span class="cost">'.$gia.'đ' .'</span>';
                        echo '</div>';
                        echo '</div>';
                        echo '</li>';
                    }
                }
                ?>
            </ul>
        </div>
    </div>

    <div class="danh_muc_sp">
    <?php
        require 'connect.php';
        $sql_id_pro = "SELECT * FROM `san_pham`";
        $result_item = $conn -> query($sql_id_pro);
        while ($row = $result_item -> fetch_assoc())
        {
            $id_product = $row["id_san_pham"];
        }
        if($id_product<=24)
        {
            echo '<a class="danh_muc" href="item.php">1</a>';
        }
        else{
            echo '<a class="danh_muc" href="item.php">1</a>';
            echo '<a class="danh_muc" href="item2.php">2</a>';
        }
    ?>
    </div>
    <a href="them_sp.php">Them san pham</a>
    <a href="xoa_sp.php">Xoa san pham</a>
    <a href="qly_sp.php">Quản lý san pham</a>
    <!-- </section> -->

    <footer>
        <div class="footer">
            <div id="footer">
                <div class="ft_pay">
                    <div><img src="../ảnh/image_web/logo2.png" width="30%"  alt=""></div>
                    <div>Hãy đến với Dola Bakery và hãy để những món bánh tuyệt vời của chúng tôi làm cho cuộc sống bạn
                        thêm ngọt ngào</div>
                    <div class="yellow">HÌNH THỨC THANH TOÁN</div>
                    <div>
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
