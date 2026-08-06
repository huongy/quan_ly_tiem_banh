document.addEventListener('click', function(e) {
    const image = document.querySelector('#img_detail');
    const ten_san_pham = document.querySelector('#detail_name');
    const loai_banh = document.querySelector('#type_stt');
    const tinh_trang = document.querySelector('#type_stt2');
    const gia = document.querySelector('#cost_detail');
    const so_luong = document.querySelector('#buy_amount');
    const them_gio_hang = document.querySelector('#submit');

    if (e.target === them_gio_hang) {
        fetch(`pro_detail.php?image=${encodeURIComponent(image.src)}&ten_san_pham=${encodeURIComponent(ten_san_pham.textContent)}
        &loai_banh=${encodeURIComponent(loai_banh.textContent)}&tinh_trang=${encodeURIComponent(tinh_trang.textContent)}
        &gia=${encodeURIComponent(gia.textContent)}&so_luong=${encodeURIComponent(so_luong.value)}&them_gio_hang=true`)
        .then(response => response.text())
        .then(response => alert(response));
    }
});