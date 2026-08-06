<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiet san pham</title>
 <link rel="stylesheet" href="../css/all_pro.css">
    <link rel="stylesheet" href="../css/pro_detail.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.4.2/css/all.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Borel&family=Croissant+One&family=Dancing+Script&family=Inconsolata:wght@300;500&family=Lato:wght@300&family=Martian+Mono:wght@300&family=Mooli&family=Pacifico&family=Playball&family=Roboto+Condensed&family=Roboto+Mono:ital@1&family=Roboto:ital@1&display=swap"
        rel="stylesheet">
        <style>
            .container_detail{
                display: flex;
                margin-top: 30px;
                margin-left: 2%;
                flex-wrap: wrap;
            }
            @media (max-width:899px) {

                #submit{
                    border: none;
                    background-color: #cd9b32;
                    color: #fff;
                    font-size: 17px;
                    width: 79.3%;
                    padding: 10px;
                    margin-left: 50px;
                    margin-top:-19px;
                    transition: all 0.7s ease-in-out;
                }
                #submit:hover{
                    opacity: 0.8;
                }
            }
            @media (min-width:999px) {
                #submit{
                    border: none;
                    background-color: #cd9b32;
                    color: #fff;
                    font-size: 17px;
                    width: 79.3%;
                    padding: 10px;
                    margin-left: 55px;
                    margin-top:-19px;
                    transition: all 0.7s ease-in-out;
                }
                #submit:hover{
                    opacity: 0.8;
                }

            }
        </style>
</head>
<body>
<header>
    <?php session_start(); 
    ?>
        <div class="header">
            <nav>
                <div class="nav">
                    <div class="nav__img">
                        <img src="" alt="">
                    </div>
                    <ul class="nav__list">
                        <li class="nav__item"><a href="trang_chu.html">Trang chủ</a></li>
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
                                    require 'connect.php';
                                    if(isset($_SESSION['tai_khoan_khach_hang'])){
                                        echo '<li><a href="update_khach_hang.php">Sửa Thông Tin Cá Nhân</a></li>
                                            <li><a href="update_lh_kh.php">Sửa Lịch Hẹn</a></li>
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
                                        echo '<li><a href="insert_dich_vu.php">Thêm dịch vụ</a></li>';
                                        echo '<li><a href="update_dich_vu.php">Sửa dịch vụ</a></li>';
                                        echo '<li><a href="delete_dich_vu.php">Xóa dịch vụ</a></li>';
                                        echo '<li><a href="search_dich_vu.php">Tìm kiếm dịch vụ</a></li>';
                                        echo '<li><a href="delete_khach_hang1.php">Xóa khách hàng</a></li>';
                                    }

                                    if (isset($_SESSION['tai_khoan_nhan_vien']))
                                    {
                                        echo '<li><a href="update_nhan_vien.php">Sửa Thông Tin</a></li>
                                        <li><a href="lich_hen.php">Duyệt lịch hẹn</a></li>
                                        <li><a href="delete_dat_lich.php">Xóa lịch hẹn</a></li>
                                        <li><a href="search_dat_lich.php">Tìm kiếm lịch hẹn</a></li>
                                        <li><a href="search_khach_hang.php">Tìm kiếm khách hàng</a></li>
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
    </header>
    
    <div class="container_detail">
        <?php
            require "connect.php";
            $image_ss = $_SESSION["image_ss"];
            $ten_sp_ss = $_SESSION["ten_sp_ss"];
            $loai_banh_ss = $_SESSION["loai_banh_ss"];
            $tinh_trang_ss = $_SESSION["tinh_trang_ss"];
            $gia_ss = $_SESSION["gia_ss"];
            $id_sp_ss = $_SESSION["id_sp_ss"];
            echo '
            <div class="container_detail">
            <div class="img_detail" id="img_detail">
                <img src="'. $image_ss .'" id='. $id_sp_ss .'>
                <input type="hidden" id="san_pham_id" value="'.$id_sp_ss.'">
            </div>

            <div class="detail_inf" id="detail_name">
                <div class="banh">' . $ten_sp_ss . '</div>

                <div id="detail_small">
                    <div id="type_stt"> Loại: <span>'. $loai_banh_ss .'</span></div>
                    <div id="type_stt2"> Tình trạng: <span>'. $tinh_trang_ss .'</span></div>
                </div>

                <div class="pro--cost_detail">
                    <span class="cost_detail" id="cost_detail">'. $gia_ss .'</span>
                </div>

                <div id="quantity">
                    <span>Số lượng</span>
                    <div id="buy-amount">
                        <button id="minus_btn"><i class="fa-solid fa-minus icon"></i></button>
                        <input type="text" name="amount" id="amount" value="1">
                        <button id="plus_btn"><i class="fa-solid fa-plus icon"></i></button>
                    </div>
                </div>


                <form action="">
                    <div class="cart_shopping">
                        <i class="fa-solid fa-cart-shopping icon_cart"></i>
                        <p id="submit">Thêm vào giỏ</p>
                    </div>
                </form>
            ';
        ?>
        <div id="promotion">
                    <div class="promo">
                        <i class="fa-solid fa-gift icon_gift"></i>
                        <span>Khuyến mãi đặc biệt !!!</span>
                    </div>
                    <div class="content_promo">
                        <div>
                            <i class="fa-solid fa-check icon_check"></i><span>Áp dụng Phiếu quà tặng/ Mã giảm giá theo
                                ngành
                                hàng.</span>
                        </div>

                        <div>
                            <i class="fa-solid fa-check icon_check"></i><span>Giảm giá 10% khi mua từ 5 sản phẩm trở
                                lên.</span>
                        </div>

                        <div>
                            <i class="fa-solid fa-gift icon_gift"></i><span>Tặng 100.000₫ mua hàng tại website thành
                                viên Dola
                                Fashion
                                Accessories, áp dụng khi mua Online</span>
                        </div>
                    </div>
                </div>
            </div>

            <div id="content_inf">
                <div class="inf_small">
                    <div><i class="fa-solid fa-box icon_inf"></i></div>
                    <div id="cnt_inf">
                        <div class="text">
                            <h3>Đổi trả dễ dàng</h3>
                        </div>
                        <div class="text_inf">Đổi ngay trong ngày nếu như bánh không đúng yêu cầu
                        </div>
                    </div>
                </div>
                <div class="inf_small">
                    <div><i class="fa-solid fa-box icon_inf"></i></div>
                    <div id="cnt_inf">
                        <div class="text">
                            <h3>Miễn phí vận chuyển</h3>
                        </div>
                        <div class="text_inf">Áp dụng freeship cho tất cả đơn hàng từ 300 nghìn
                        </div>
                    </div>
                </div>
            </div>

            <div id="content_inf">
                <div class="inf_small">
                    <div><i class="fa-solid fa-headset icon_inf"></i></div>
                    <div id="cnt_inf">
                        <div class="text">
                            <h3>Hỗ trợ nhanh chóng</h3>
                        </div>
                        <div class="text_inf">Gọi Hotline: 19006750 để được chúng tôi hỗ trợ

                        </div>
                    </div>
                </div>
                <div class="inf_small">
                    <div><i class="fa-solid fa-money-check-dollar icon_inf"></i></div>
                    <div id="cnt_inf">
                        <div class="text">
                            <h3>Thanh toán đa dạng</h3>
                        </div>
                        <div class="text_inf">Thanh toán ngay sau khi quý khách đã nhận được hàng.
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="all_pro">
            <div class="allpro">
                <h3> Mô tả sản phẩm </h3>
            </div>
            <div class="describe">
                Thành phần: Bột mỳ, bơ, đường, sữa tươi, sữa bột, trứng gà, vừng trắng, muối, chất tạo xốp (E500ii), men.
                <p>Hạn sử dụng: 8 ngày kể từ ngày sản xuất</p>
            </div>

            <div class="allpro">
                <h3> Hướng dẫn mua hàng </h3>
            </div>
            <div class="manual">
                Bước 1: Truy cập website và lựa chọn sản phẩm cần mua

                <p>Bước 2: Click và sản phẩm muốn mua, màn hình hiển thị ra pop up với các lựa chọn sau

                <p>Nếu bạn muốn tiếp tục mua hàng: Bấm vào phần tiếp tục mua hàng để lựa chọn thêm sản phẩm vào giỏ hàng

                <p>Nếu bạn muốn xem giỏ hàng để cập nhật sản phẩm: Bấm vào xem giỏ hàng

                <p>Nếu bạn muốn đặt hàng và thanh toán cho sản phẩm này vui lòng bấm vào: Đặt hàng và thanh toán

                <p>Bước 3: Lựa chọn thông tin tài khoản thanh toán

                <p>Nếu bạn đã có tài khoản vui lòng nhập thông tin tên đăng nhập là email và mật khẩu vào mục đã có tài
                    khoản trên hệ thống

                <p>Nếu bạn chưa có tài khoản và muốn đăng ký tài khoản vui lòng điền các thông tin cá nhân để tiếp tục đăng
                    ký tài khoản. Khi có tài khoản bạn sẽ dễ dàng theo dõi được đơn hàng của mình

                <p>Nếu bạn muốn mua hàng mà không cần tài khoản vui lòng nhấp chuột vào mục đặt hàng không cần tài khoản

                <p>Bước 4: Điền các thông tin của bạn để nhận đơn hàng, lựa chọn hình thức thanh toán và vận chuyển cho đơn
                    hàng của mình

                <p>Bước 5: Xem lại thông tin đặt hàng, điền chú thích và gửi đơn hàng

                <p>Sau khi nhận được đơn hàng bạn gửi chúng tôi sẽ liên hệ bằng cách gọi điện lại để xác nhận lại đơn hàng
                    và địa chỉ của bạn.

                <p>Trân trọng cảm ơn.
            </div>
            <div class="allpro">
                <h2 style="color: black;"> Sản phẩm liên quan </h2>
            </div>

            <div class="img--title">
                <img src="../img/title.png" alt="">
            </div>
            <ul class="products">
                <li>
                    <div class="product-item">
                        <div class="product-top">
                            <a href="">
                                <img src="../img/banh 4_5.jpg" alt="">
                            </a>
                            <h4>-20%</h4>
                        </div>
                        <div class="product-info">
                            <h3><a href="">Bánh Gato Socola</a></h3>
                            <div class="pro--cost">
                                <span class="cost">40.000đ</span>
                                <strike>50.000đ</strike>
                            </div>
                        </div>
                    </div>
                </li>
                </li>
                <li>
                    <div class="product-item">
                        <div class="product-top">
                            <a href="">
                                <img src="../img/banh 3_6.jpg" alt="">
                            </a>
                        </div>
                        <div class="product-info">
                            <h3><a href="">Bánh Cuộn Trà Xanh 110g</a></h3>
                            <div class="pro--cost">
                                <span class="cost">35.000đ</span>
                            </div>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="product-item">
                        <div class="product-top">
                            <a href="">
                                <img src="../img/banh 3_3_2.jpg" alt="">
                            </a>
                        </div>
                        <div class="product-info">
                            <h3><a href="">Bánh Kem Dreamy</a></h3>
                            <div class="pro--cost">
                                <span class="cost">380.000đ</span>
                            </div>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="product-item">
                        <div class="product-top">
                            <a href="">
                                <img src="../img/banh 1_5.webp" alt="">
                            </a>
                            <span class="new">New</span>
                        </div>
                        <div class="product-info">
                            <h3><a href="">Bánh Su Kem Vali</a></h3>
                            <div class="pro--cost">
                                <span class="cost">29.000đ</span>
                            </div>
                        </div>
                    </div>
                </li>
            </ul>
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

    <!-- Số lượng -->
    <script>
        document.addEventListener("click", function(e) {  
        var so_luong_str = document.getElementById('amount').value;
        var so_luong = parseInt(so_luong_str, 10);

        if (e.target.id === "plus_btn") {
            so_luong = so_luong + 1;
            document.getElementById('amount').value = so_luong;
        }
        if (e.target.id === "minus_btn") {
            so_luong = so_luong - 1;
            document.getElementById('amount').value = so_luong;
        }
    });

    </script>

     <script type="text/javascript">
        document.addEventListener("click", function(e){  
            var so_luong = document.getElementById('amount').value;
            if (e.target.id == "submit") {
                const id_sp = document.getElementById('san_pham_id').value
                fetch(`them_gio_hang.php?id_sp=${ id_sp }&so_luong=${ so_luong }`)
                .then(response => {
                    location.assign("../php/gio_hang.php");
                })
            }
        })
    </script>
</body>
</html>

