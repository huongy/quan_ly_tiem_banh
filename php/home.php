<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRODUCS</title>
    <link rel="stylesheet" href="../css/all_pro.css">
    <link rel="stylesheet" href="../css/pro_detail.css">
    <link rel="stylesheet" href="../css/danh_gia_san_pham.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.4.2/css/all.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Borel&family=Croissant+One&family=Dancing+Script&family=Inconsolata:wght@300;500&family=Lato:wght@300&family=Martian+Mono:wght@300&family=Mooli&family=Pacifico&family=Playball&family=Roboto+Condensed&family=Roboto+Mono:ital@1&family=Roboto:ital@1&display=swap"
        rel="stylesheet">
       
         <?php 
            require 'connect.php';
            session_start();
        ?> 
        <style>
            .nav__list ul.item-c2 {
                position: absolute;
                list-style: none;
                border: 1px solid #fff;
                border-radius: 5px;
                width: 13%;
                height: auto;
                margin-top: 10px;
                margin-left: -4%;
                padding: 0px;
                background-color: #fff;
                display: none;
                padding: 0;
            }
            .nav__list ul.item-c2 li a {
                color: #333;

            }
            .nav__list li:hover ul.item-c2 {
                display: block;
                color: #cd9b32;
                /* khi nhay chuot thanh menu hien ra*/
            }
            .nav__list ul.item-c2 a {
                padding: 20px 10px;
            }

            .item-c2 li {
                margin-top: 10px;
            }

            .nav__list li ul.item-c2 a:hover {
                color: #cd9b32;
            }

            .introduce {
                margin-top: 30px;
                display: flex;
                justify-content: space-evenly;
                flex-wrap: wrap;
            }

            .int--img {
                position: relative;
                width: 320;
                height: 400;
                overflow: hidden;
                /*khi di chuot vao anh khong bi tran ra ngoai */
            }

            .int--img img {
                display: block;
                /* de khi di chuot anh khong bi so le */
                transition: all 0.9s ease-in-out;
                /* lam cham qtrinh phong to */
            }

            .int--img img:hover {
                transform: scale(1.1);
                /* khi nháy chuột vào ảnh sẽ zoom lên */
                opacity: 0.8;
            }

            .int--img h3 {
                position: absolute;
                text-align: center;
                padding: 7px 10px;
                font-weight: 800;
                font-size: 30px;
                margin-top: -15px;
                top: 85%;
                height: 18.7%;
                width: 100%;
                font-family: "Playball", cursive;
                font-style: normal;
                background: rgba(225, 225, 225, 0.68);
            }

            .int--font-s {
                position: absolute;
                top: 93%;
                left: 40%;
                font-family: "Playball", cursive;
                font-style: normal;
            }

            .int--font-s a {
                text-decoration: none;
                color: black;
            }

            .int--font-s a:hover {
                color: #cd9b32;
            }

            #title_rv{
                color: #fff;
                font-family: "Playball", cursive;
                font-size: 30px;
                margin-left: 45%;
            }

            #title_rv a h2:hover{
                color:#cd9b32;
            }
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
                        <img src="../img/logo2.png" width="30%"  alt="">
                    </div>
                    <ul class="nav__list">
                        <li class="nav__item"><a href="trang_chu.php">Trang chủ</a></li>
                        <li class="nav__item"><a href="">Giới thiệu</a></li>
                        <li class="nav__item"><a href="home.php">Sản phẩm</a>
                            <ul class="item--c2">
                                <div>
                                    <li><a id="item--c2-center" href="banh_kem.php">Bánh kem</a></li>
                                    <li><a href="banh_sinh_nhat.php">Bánh sinh nhật</a></li>
                                    <li><a href="banh_su_kien.php">Bánh sự kiện</a></li>
                                    <li><a href="banh_cho_tre_em.php">Bánh cho trẻ em</a></li>
                                </div>
                                <div>

                                    <li><a id="item--c2-center" href="banh_mi.php">Bánh mì</a></li>
                                    <li><a href="banh_mi_kep.php">Bánh mì kẹp</a></li>
                                    <li><a href="banh_can_lop.php">Bánh cán lớp</a></li>
                                    <li><a href="banh_goi.php">Bánh gối</a></li>
                                    <li><a href="banh_mi_ngot.php">Bánh mì ngọt</a></li>

                                </div>
                                <div>
                                    <li><a id="item--c2-center" href="banh_ngot.php">Bánh ngọt</a></li>
                                    <li><a href="banh_bong_lan.php">Bánh bông lan</a></li>
                                    <li><a href="banh_chiffon.php">Bánh Chiffon</a></li>
                                    <li><a href="banh_cuon.php">Bánh cuộn</a></li>
                                    <li><a href="banh_su_kem.php">Bánh su kem</a></li>

                                </div>
                                <div>
                                    <li><a id="item--c2-center" href="banh_trang_mieng.php">Bánh tráng miệng</a></li>
                                    <li><a href="banh_mieng.php">Bánh miếng</a></li>
                                    <li><a href="banh_mousse.php">Bánh mousse</a></li>
                                    <li><a href="tiramisu.php">Tiramisu/ Caramen</a></li>
                                    <li><a href="sua_chua.php">Sữa chua</a></li>
                                    <li><a href="pana.php">Panna cotta & Pudding</a></li>
                                </div>
                            </ul>
                        </li>
                        <li class="nav__item"><a href="">Tin tức</a></li>
                        <li class="nav__item"><a href="">Liên hệ</a></li>
                        <li class="nav__item"><a href="">Hệ thống cửa hàng</a></li>
                    </ul>

                    <ul class="nav__list">
                        <li class="nav__item"><a href=""><i class="fa-solid fa-magnifying-glass"></i></a></li>
                        <li class="nav__item"><a href=""><i class="fa-solid fa-user"></i></a>
                            <ul class="item-c2">
                            <?php
                                    if(isset($_SESSION['tai_khoan_khach_hang'])){
                                        echo '<li><a href="update_khach_hang.php">Sửa Thông Tin Cá Nhân</a></li>
                                            <li><a href="logout.php">Đăng Xuất</a></li>';
                                    }
                                
                                    if (isset($_SESSION['tai_khoan_nhan_vien'])) 
                                    {
                                    // Lấy id_nhiem_vu của nhân viên từ cơ sở dữ liệu
                                        $tai_khoan_nhan_vien = $_SESSION['tai_khoan_nhan_vien'];
                                        $sql = "SELECT id_nhiem_vu FROM `nhan_vien` WHERE tai_khoan_nhan_vien = '$tai_khoan_nhan_vien'";
                                        $result = $conn->query($sql);
                                        if ($result->num_rows > 0) 
                                        {
                                            $row = $result->fetch_assoc();
                                            $_SESSION['id_nhiem_vu'] = $row['id_nhiem_vu'];
                                        }
                                    } 

                                    if (isset($_SESSION['tai_khoan_nhan_vien']) && $_SESSION['id_nhiem_vu'] == 1)
                                    {
                                        echo '<li><a href="phan_nhiem_vu.php">Phân Nhiệm Vụ</a></li>';
                                        echo '<li><a href="delete_nhan_vien.php">Xóa nhân viên</a></li>';
                                        echo '<li><a href="insert_nhiem_vu.php">Thêm nhiệm vụ</a></li>';
                                        echo '<li><a href="update_nhiem_vu1.php">Sửa nhiệm vụ</a></li>';
                                        echo '<li><a href="delete_nhiem_vu.php">Xóa nhiệm vụ</a></li>';
                                        echo '<li><a href="delete_khach_hang.php">Xóa khách hàng</a></li>';
                                    }

                                    if (isset($_SESSION['tai_khoan_nhan_vien'])&& $_SESSION['id_nhiem_vu'] == 1)
                                    {
                                        echo '
                                        <li><a href="don_hang_xac_nhan.php">Duyệt đơn hàng</a></li>
                                        <li><a href="delete_don_hang.php">Xóa đơn hàng</a></li>
                                        <li><a href="search_khach_hang.php">Tìm kiếm khách hàng</a></li>
                                        <li><a href="them_sp.php">Thêm sản phẩm</a></li>
                                        <li><a href="xoa_sp.php">Xóa sản phẩm</a></li>
                                        <li><a href="sua_sp.php">Sửa sản phẩm</a></li>
                                        <li><a href="logout.php">Đăng Xuất</a></li>';
                                    }
                                
                                    // nếu khi đăng xuất thì sẽ trở về trang chủ với 2 chức năng
                                    if(!isset($_SESSION['tai_khoan_khach_hang']) && !isset($_SESSION['tai_khoan_nhan_vien'])){
                                        echo '<li><a href="login.php">Đăng Nhập</a></li>
                                            <li><a href="sign_up.html">Đăng Kí</a></li>';
                                    }   
                                ?>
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

<!-- <section> -->
    <div class="introduce">
        <div class="int--img">
            <img src="../img/img_top_1.jpg" alt="">
            <h3 class="int--font">Bánh kếp</h3>
            <div class="int--font-s"><a href="">Xem ngay</a></div>
        </div>
        <div class="int--img">
            <img src="../img/img_top_2.jpg" alt="">
            <h3 class="int--font">Bánh su kem</h3>
            <div class="int--font-s"><a href="">Xem ngay</a></div>
        </div>
        <div class="int--img">
            <img src="../img/img_top_3.jpg" alt="">
            <h3 class="int--font">Bánh mì nướng</h3>
            <div class="int--font-s"><a href="">Xem ngay</a></div>
        </div>
        <div class="int--img">
            <img src="../img/img_top_4.jpg" alt="">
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
                    <div id="title">MỨC GIÁ SẢN PHẨM</div>
                    <ul class="content">
                        <div>
                            <a href=""><input type="checkbox"> Từ 10.000đ - 50.000đ</a>
                        </div>
                        <div>
                            <a href=""><input type="checkbox"> Từ 50.000đ - 100.000đ</a>
                        </div>
                        <div>
                            <a href=""><input type="checkbox"> Từ 100.000đ - 200.</a>
                        </div>
                        <div>
                            <a href=""><input type="checkbox"> Từ 200.000đ - 300.000đ</a>
                        </div>
                        <div>
                            <a href=""><input type="checkbox"> Từ 300.000đ - 500.000đ</a>
                        </div>
                        <div>
                            <a href=""><input type="checkbox"> Từ 500.000đ - 1 triệu</a>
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
                <?php
                    $san_pham = $conn->query("SELECT * FROM `san_pham`");
                    if ($san_pham->num_rows > 0) 
                    {
                        $so_luong = 0;
                        while($row = $san_pham->fetch_assoc())
                        {
                            $id_sp = $row['id_san_pham'];
                            $ten_sp = $row['ten_san_pham'];
                            $gia = number_format($row["gia"], 0, '', '.');
                            $image = $row['image'];
                            if ($so_luong == 24){
                                break;
                            }
                            $so_luong += 1;

                            echo '
                            <li>
                            <div class="product-item">
                                <div class="produt-top">
                                    <form id="display">
                                        <img src="'. $image .'" class="anh_sp" id='. $id_sp .' value="chuyen huong""/>
                                    </form>
                                </div>
                                <div class="product-info">
                                    <h3>'. $ten_sp .'</a></h3>
                                    <div class="pro--cost">
                                        <span class="cost">'. $gia .'</span>
        
                                    </div>
                                </div>
                            </div>
                        </li>
                            ';

                        }
                        $_SESSION['position'] = $so_luong;
                    } 
                    else 
                    {
                        echo "Không tìm thấy sản phẩm";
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
        <a class="danh_muc" href="">1</a>
        <a class="danh_muc" href="home1.php">2</a>
    </div>
    <div>
        <div class="danh_gia_sp">
            <div class="title_rv">
                <h2> Khách hàng nói gì</h2>
            </div>
            <div class="img_danh_gia">
                <img src="../img/title.png" alt="">
            </div>
    <!-- Danh gia san pham -->
        <?php
            require 'connect.php';
            $sql = "SELECT `name`, `rating`, `comment`, `created_at` FROM reviews ORDER BY created_at DESC";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                $so_luong1 = 0;
                while($row = $result->fetch_assoc()) {
                    if ($so_luong1 == 2){
                        break;
                    }
                    $so_luong1 += 1;
                    echo '    
                        <div class="danh_gia">
                            <div id="danh_gia">
                                <div>
                                    <h2>'. $row["name"] .' </h2>
                                </div>
                                <div class="rating"> '. str_repeat("★", $row["rating"]) . str_repeat("☆", 5 - $row["rating"]) . '</div>
                                <div class="comment">' . $row["comment"] . '</div>

                            </div>
                        </div>';
                }
            } else {
                echo "Chưa có đánh giá nào.";
            }

            $conn->close();
        ?>
         <div id="title_rv" style="margin-top:20px">
               <a style="text-decoration: none; color:#fff" href="../php/danh_gia_sp.php"><h2> Đánh Giá</h2></a>
            </div>
        </div> 
        
    </div>
    
    </section>
    <footer>
        <div class="footer">
            <div id="footer">
                <div class="ft_pay">
                    <div><img src="../img/logo.png" width="30%"  alt=""></div>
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
                    <div>

                    </div>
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
                    <div>

                    </div>
                </div>
            </div>
        </div>
    </footer>
    <script type="text/javascript">
        document.addEventListener("click", function(e){  
            if (e.target.classList.toString() == "anh_sp") {
                const id_sp = e.target.id
                fetch(`lay_thong_tin_sp.php?id_sp=${ id_sp }`)
                .then(response => {
                    location.assign("../php/pro_detail.php");
                })
            }
        })
    </script>
    
    <script src="../js/pro_detail.js"></script>

</body>

</html>

