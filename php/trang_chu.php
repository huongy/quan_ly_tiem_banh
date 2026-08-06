<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.4.2/css/all.css"> 
    <link rel="stylesheet" href="../css/trang_chu.css"> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"> </script>
    <script src="../js/trang_chu.js"> </script>
    <title> SPLENDID </title>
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

                                    if (isset($_SESSION['tai_khoan_nhan_vien']))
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
            <h2> Trang chủ </h2>
        </div>
    </header>
    
    <div class="container">
        <div class="policy">   
            <img id="chinh_sach" src="//bizweb.dktcdn.net/100/492/035/themes/919334/assets/chinhsach_1.png?1710378256448" alt="Miễn phí vận chuyển">
            <section> <h5>Miễn phí vận chuyển</h5> Áp dụng cho tất cả đơn hàng từ 300 nghìn  </section>
        </div> 

        <div class="policy">                 
            <img id="chinh_sach" src="//bizweb.dktcdn.net/100/492/035/themes/919334/assets/chinhsach_2.png?1710378256448" alt="Đổi trả dễ dàng">
            <section> <h5>Đổi trả dễ dàng</h5> Đổi ngay trong ngày nếu bánh không đúng yêu cầu </section>
        </div>

        <div class="policy">                 
            <img id="chinh_sach" src="//bizweb.dktcdn.net/100/492/035/themes/919334/assets/chinhsach_3.png?1710378256448" alt="Hỗ trợ nhanh chóng">
            <section> <h5>Hỗ trợ nhanh chóng</h5> Gọi Hotline: 19006750 để được hỗ trợ ngay </section>
        </div>                  
    </div>

    <div class="khung" >          
        <h1 style="margin-top: 5px; text-align: center;"> <b>Bánh đang giảm giá </b></h1> <p></p>
        <img style="height: 20px; width: 200px; margin-left: 470px;" src="//bizweb.dktcdn.net/100/492/035/themes/919334/assets/title.png?1710378256448"> <p></p>

        <div id="clockdiv">
            <div style="width: 80px;">
                <span class="hours"></span>
                <div class="smalltext">Hours</div>
            </div>

            <div style="width: 80px; margin-left: 15px;">
                <span class="minutes"></span>
                <div class="smalltext">Minutes</div>
            </div>

            <div style="width: 80px; margin-left: 15px;">
                <span class="seconds"></span>
                <div class="smalltext">Seconds</div>
            </div>  
        </div> 

        <div class="product1">
            <img id="image_product" width="220" height="220" href="/" src="//bizweb.dktcdn.net/thumb/large/100/492/035/products/26-52b2528f0cb542bbbcb7810df8e62.jpg?v=1692095091097">
            <div class="product-information" style="margin-left: 40px;">
                <h6><a href="/">Bánh Sừng Bò Mini</a></h6>
                <div class="price-box" style="margin-left: 5px;"> 36.000₫ <p class="compare-price">40.000₫</p> </div>
                <div class="tag">
                    <span class="sale">-10% </span>    
                </div>     
            </div> 
        </div>

        <div class="product2">
            <img  id="image_product" width="220" height="220" href="/" src="https://bizweb.dktcdn.net/thumb/large/100/492/035/products/2-862efa1275f7462c9e2680575e45da.jpg?v=1692094997170">
            <div class="product-information" style="margin-left: 20px;">
                <h6><a  href="/">Bánh Mì Nướng Caramen</a></h6>
                <div class="price-box" style="margin-left: 25px;"> 15.000₫ <p class="compare-price">20.000₫</p> </div>
                <div class="tag">
                    <span class="sale">-25% </span>    
                </div>
            </div> 
        </div>    

        <div class="product3">
            <img  id="image_product" width="220" height="220" href="/" src="https://bizweb.dktcdn.net/thumb/large/100/492/035/products/54-472bcbe688e046dea6add446c0fe1.jpg?v=1692094268307">
            <div class="product-information" style="margin-left: 50px;">
                <h6 class="product-name"><a href="/">Mousse Chanh Leo</a></h6>
                <div class="price-box" style="margin-left: 5px;"> 31.000₫ <p class="compare-price">39.000₫</p> </div>
                <div class="tag">
                    <span class="sale">-21% </span>    
                </div>
            </div> 
        </div>   
    
        <div class="product4">
            <img  id="image_product" width="220" height="220" href="/" src="https://bizweb.dktcdn.net/thumb/large/100/492/035/products/27-5c9d407149054a0caab958d17fc7a.jpg?v=1692094146947">
            <div class="product-information" style="margin-left: 58px;">
                <h6 class="product-name"><a href="/">Bánh Opera 90g</a></h6>
                <div class="price-box" > 36.000₫ <p class="compare-price">40.000₫</p> </div>
                <div class="tag">
                    <span class="sale">-10% </span>    
                </div>
            </div> 
        </div>    
    </div>

    <div class="slide">
        <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
              <div class="carousel-item active">
                <img style="border-radius: 15px;    overflow: hidden;
                " src="../img/donut.jpg" class="d-block w-100" >
              </div>
              <div class="carousel-item">
                <img style="border-radius: 15px;    overflow: hidden;
                " src="../img/gift.jpg" class="d-block w-100">
              </div>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div> 

    <h1 style="text-align: center; margin-top: 60px;"><a style="text-decoration: none;color: rgb(35, 35, 35);" href="/"> <b>Sản phẩm </b></h1> </a><p></p>
    <img style="height: 20px; width: 200px; margin-left: 740px;" src="//bizweb.dktcdn.net/100/492/035/themes/919334/assets/title.png?1710378256448"> <p></p>
    <div class="container_product">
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
            <div>
      <ul class="products">
        <li>
            <div class="product-item">
                <div class="product-top">
                    <a href="">
                        <img src="https://bizweb.dktcdn.net/thumb/large/100/492/035/products/9-1cc15e71b97d405bbef69f4c166c44.jpg?v=1692094932597" alt="">
                    </a>
                </div>
                <div class="product-info">
                    <h4><a href="pro_detail_sungbo.html">Bánh Mì Bơ Tỏi</a></h4>
                    <div class="pro--cost">
                        <span class="cost">15.000đ</span>
                    </div>
                </div>
            </div>
        </li>
        <li>
            <div class="product-item">
                <div class="product-top">
                    <a href="">
                        <img src="https://bizweb.dktcdn.net/thumb/large/100/492/035/products/3-fdd1265100174cc3a112fde516b520.jpg?v=1692095046793" alt="">
                    </a>
                </div>
                <div class="product-info">
                    <h4><a href="">Bánh Mì Phô Mai</a></h4>
                    <div class="pro--cost">
                        <span class="cost">15.000đ</span>

                    </div>
                </div>
            </div>
        </li>
        <li>
            <div class="product-item">
                <div class="product-top">
                    <a href="">
                        <img src="https://bizweb.dktcdn.net/thumb/large/100/492/035/products/2-862efa1275f7462c9e2680575e45da.jpg?v=1692094997170" alt="">
                    </a>
                    <h6><b>- 10%</b></h6>
                </div>
                <div class="product-info">
                    <h4><a href="">Bánh Mì Caramen</a></h4>
                    <div class="pro--cost">
                        <span class="cost">15.000đ</span>
                        <strike style="margin-left: 10px;">20.000đ</strike>
                    </div>
                </div>
            </div>
        </li>
        <li>
            <div class="product-item">
                <div class="product-top">
                    <a href="">
                        <img src="https://bizweb.dktcdn.net/thumb/large/100/492/035/products/sen-sua-dua-ac9cc58a8ba545aaa03c.jpg?v=1692092922617" alt="">
                    </a>
                    <span class="new">New </span>
                </div>
                <div class="product-info">
                    <h4><a href="">Bánh Sen Sữa Dừa</a></h4>
                    <div class="pro--cost">
                        <span class="cost">10.000đ</span>
                    </div>
                </div>
            </div>
        </li>     
        <li>
            <div class="product-item">
                <div class="product-top">
                    <a href="">
                        <img src="https://bizweb.dktcdn.net/thumb/large/100/492/035/products/thiet-ke-khong-ten-22-a231cf82.jpg?v=1692092861340" alt="">
                    </a>
                </div>
                <div class="product-info">
                    <h4><a href="">Bánh Mì Kem Bơ</a></h4>
                    <div class="pro--cost">
                        <span class="cost">25.000đ</span>
                    </div>
                </div>
            </div>
        </li>
        <li>
            <div class="product-item">
                <div class="product-top">
                    <a href="">
                        <img src="https://bizweb.dktcdn.net/thumb/large/100/492/035/products/thiet-ke-khong-ten-18-5dc8fb8e.jpg?v=1692092726203" alt="">
                    </a>
                </div>
                <div class="product-info">
                    <h4><a href="">Bánh Mì Xúc Xích</a></h4>
                    <div class="pro--cost">
                        <span class="cost">15.000đ</span>
                    </div>
                </div>
            </div>
        </li>
    </ul>
    <div class="more">
        <a href="">Xem thêm</a>
    </div>
</div>
            </div>
      </div>
    </div>   

    <div class="introduce">
        <div class="int--img">
            <img src="https://bizweb.dktcdn.net/100/492/035/themes/919334/assets/danhmuc_1.jpg?1710378256448" alt="">
            <h3 class="int--font">Bánh kếp</h3>
            <div class="int--font-s"><a href="">Xem ngay</a></div>
        </div>

        <div class="int--img">
            <img src="https://bizweb.dktcdn.net/100/492/035/themes/919334/assets/danhmuc_2.jpg?1710378256448" alt="">
            <h3 class="int--font">Bánh su kem</h3>
            <div class="int--font-s"><a href="">Xem ngay</a></div>
        </div>

        <div class="int--img">
            <img src="https://bizweb.dktcdn.net/100/492/035/themes/919334/assets/danhmuc_3.jpg?1710378256448" alt="">
            <h3 class="int--font">Bánh mì nướng</h3>
            <div class="int--font-s"><a href="">Xem ngay</a></div>
        </div>

        <div class="int--img">
            <img src="https://bizweb.dktcdn.net/100/492/035/themes/919334/assets/danhmuc_4.jpg?1710378256448" alt="">
            <h3 class="int--font">Bánh khác</h3>
            <div class="int--font-s"><a href="">Xem ngay</a></div>
        </div>
    </div>
    

    <div class="article">
        <h1 style="text-align: center; margin-top: 60px;"><a style="text-decoration: none;color: rgb(35, 35, 35);" href="/"> <b>Tin tức mới nhất </b></h1> </a><p></p>
        <img style="height: 20px; width: 200px; margin-left: 740px;" src="//bizweb.dktcdn.net/100/492/035/themes/919334/assets/title.png?1710378256448"> <p></p>
        <div class="container_section">
            <div class="article_left">
                <img src="https://bizweb.dktcdn.net/100/492/035/articles/243062617-6096832187058353-42980.png?v=1692242235353" width="320px" height="200px" alt=""><p></p>
                <h4> <a href="nhap_bai_viet1.html" title="Donut chỉ từ 8k tại Dola"> Donut chỉ từ 8k tại Dola</a></h4><p>
                <b>Nhắc đến bánh Donut, dân sành thưởng <br> thức hẳn không còn xa lạ gì với món ăn <br> vặt rất phổ biến ở các nước phương Tây <br> này. Dù có nguồn...</b> <a
                href="#">Đọc thêm</a> </p>
            </div>
  
            <div class="article_bw">
                <img src="https://bizweb.dktcdn.net/100/492/035/articles/banner-trang-chu-1rs-64a539e43a5.png?v=1692242153870" width="320px" height="200px" alt=""><p></p>
                <h4> <a href="nhap_bai_viet2.html" title="Croisant ngàn lớp - đa dạng cách thưởng thức">Croisant ngàn lớp - đa dạng...</a></h4> <p>
                <b> Những chiếc bánh sừng bò với hương bơ <br> thơm béo đặc trưng lại còn đưa miệng <br> với độ giòn xốp, dai dai từ "ngàn" lớp <br> bánh. Nổi bật với hình...</b> <a href="#">Đọc thêm</a> </p>
            </div>
  
            <div class="article_right">
                <img src="https://bizweb.dktcdn.net/100/492/035/articles/244507007-6116411681767070-43207.png?v=1692242112913" width="320px" height="200px" alt=""><p></p>
                <h4><a href="nhap_bai_viet3.html" title="Bánh Tart thơm ngậy không thể bỏ lỡ">Bánh Tart thơm ngậy không..</a> </h4> <p>
                <b>Tart trứng là loại bánh đường phố nổi tiếng <br> ở Hong Kong được rất nhiều người yêu <br> thích. Không những thế, trong bảng xếp <br> hạng 50 loại món ăn ngon... </b><a href="#">Đọc thêm</a> </p>
            </div>
        </div>
    </div>

    <footer>
        <div class="footer">
            <div id="footer">
                <div class="ft_pay">
                    <div><img src="../img/logo.png" width="35%"  alt=""></div>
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
                    <div class="sale_policy">Chính sách thành viên</div>
                    <div class="sale_policy">Chính sách thanh toán</div>
                    <div class="sale_policy">Hướng dẫn mua hàng</div>
                    <div class="sale_policy">Quà tặng tri ân</div>
                    <div class="sale_policy">Bảo mật thông tin cá nhân</div>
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
</html>