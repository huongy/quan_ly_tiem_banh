<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/all_pro.css">
    <link rel="stylesheet" href="../css/pro_detail.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.4.2/css/all.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Borel&family=Croissant+One&family=Dancing+Script&family=Inconsolata:wght@300;500&family=Lato:wght@300&family=Martian+Mono:wght@300&family=Mooli&family=Pacifico&family=Playball&family=Roboto+Condensed&family=Roboto+Mono:ital@1&family=Roboto:ital@1&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="../css/gio_hang.css">
    <title>Giỏ hàng</title>
</head>
<?php session_start();
    if(!isset($_SESSION['tai_khoan_khach_hang'])){
        die('Bạn chưa đăng nhập! Vui lòng <a class="login" href="login.php">đăng nhập</a> để truy cập vào Website');
    } 
?>
<style>
    .login{
            color: red;
            font-size: 19px;
            border: 1px solid pink;
            background-color: rgb(251, 206, 213);
            border-radius: 5px;
            padding: 5px 10px;
        }
        .xoa_sp{
        margin-left: -30%;
        margin-top: 27%;
        color: red;
        font-weight: bold;
        width: 20%;
        height: 20%;
        border: none;
        background-color: rgb(251, 206, 213);
        }
</style>

<body>
 <div class="header">
            <nav>
                <div class="nav">
                    <div class="nav__img">
                        <img src="" alt="">
                    </div>
                    <ul class="nav__list">
                        <li class="nav__item"><a href="">Trang chủ</a></li>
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
    <p></p>
    <div class="cart">
        <div id="cart_inf">
            <div class="cart_cnt1">Thông tin sản phẩm</div>

            <div class="cart_cnt">
                <div class="cart-left">
                    Đơn giá
                </div>
                <div class="cart-left">
                    Số lượng</div>
                <div class="cart-left">
                    Thành tiền</div>
            </div>
        </div>
    </div>
        <?php 
            require('connect.php');
            $tong_toan_bo = 0;
            $tai_khoan_khach_hang = $_SESSION['tai_khoan_khach_hang'];
            $sql = "SELECT * FROM `san_pham_gio_hang` WHERE tai_khoan_khach_hang='$tai_khoan_khach_hang'";
            $gio_hang = $conn->query($sql);
            if ($gio_hang->num_rows > 0) {
                while($row = $gio_hang->fetch_assoc()) {
                    $id_sp = $row['id_san_pham'];

                    $sql1="SELECT * FROM `san_pham` WHERE id_san_pham='$id_sp'";
                    $san_pham = $conn->query($sql1);
                    $row1 = $san_pham->fetch_assoc();
                    $ten_sp = $row1['ten_san_pham'];
                    $gia = $row1['gia'];
                    $image = $row1['image'];
                    
                    $tong_tien = $gia*$row['so_luong'];
                    $total = number_format($tong_tien, 0, '', '.');
                    $tong_toan_bo += $tong_tien;
                    echo'
                    <div id="cart_inf2">
                        <div id="cart_img_name">
                            <div id="cart_img">
                                <img src=" ' .$image. '" width="100px" alt="">
                            </div>
                            <div id="cart_name">
                                ' .$ten_sp. '
                            </div>
                            <button class="xoa_sp" data-id=" ' . $id_sp .' " id="xoa_sp">XÓA</button>
                        </div>

                        

                        <div class="cart_left_cnt">
                            <div class="cart_price">
                            ' .$gia. '
                            </div>
                            <div id="cart_left_cnt">
                                <div class="buy-amount">
                                    <button class="minus-btn" onclick="handleMinus()"><i class="fa-solid fa-minus icon"></i></button>
                                    <input type="text" name="amount" id="amount" value="1">
                                    <button class="plus-btn" onclick="handlePlus()"><i class="fa-solid fa-plus icon"></i></button>
                                </div>
                            </div>
                            <div id="cart_left_cnt">
                               ' .$tong_tien. '
                            </div>
                        </div>
                    </div>';
                   
                }
            } else {
                echo "Chưa có đánh giá nào.";
            }   
    ?>
    <?php 
    echo'
        <div class="tong_tien">
            <b>Tổng tiền:' . $tong_toan_bo .' </b>
        </div>'
    ?>

        <form action="">
            <div class="pay">
                <button class="thanh_toan" onclick="handleButtonClick(event)" id="thanh_toan">Thanh Toán </button>
            </div>
        </form>';
        <p></p>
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
 
</body>
<!-- Số lượng -->
<script>
    let amountElement = document.getElementById('amount')
    let amount = amountElement.value
    let render = (amount) => {
        amountElement.value = amount
    }
    // Xử lý Plus(handlePlus)
    let handlePlus = () => {
        amount++
        render(amount) // cap nhat lai giao dien ben ngoai
    }

    // Xử lý Minus(handleMinus)
    let handleMinus = () => {
        if (amount > 1)
            amount--
        render(amount) // cap nhat lai giao dien ben ngoai
    }

    amountElement.addEventListener('input', () => {
        amount = amountElement.value
        amount = parseInt(amount) //chuyen text thanh so nguyen
        amount = (isNaN(amount) || amount == 0) ? 1 : amount // khi nhap chu or 0 thi se chuyen thanh 1
        render(amount)
    }) //Skien khi ho nhap so luong
</script>

<script type="text/javascript">
        function handleButtonClick(event) {
            event.preventDefault(); // Ngăn chặn việc gửi form mặc định
            // Thực hiện các thao tác kiểm tra, xử lý dữ liệu tại đây nếu cần
            window.location.href = '../php/don_hang.php'; // Chuyển hướng trang
        }
</script>

<script>
      document.querySelectorAll('.xoa_sp').forEach(button => {
            button.addEventListener('click', () => {
                const productId = button.getAttribute('data-id');

                fetch('xoa_gio_hang.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: `id=${productId}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        button.closest('#cart_inf2').remove();
                    } else {
                        alert('Xóa sản phẩm thất bại!');
                    }
                });
            });
        });
</script>




</html>