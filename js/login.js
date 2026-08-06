document.addEventListener('DOMContentLoaded', function (){ // duyệt hết các thẻ trong HTML 
    var submit = document.querySelector('#dang_nhap') 
    submit.onclick = function () {
        const ten_tai_khoan = document.querySelector('#ten_tai_khoan').value
        const mat_khau = document.querySelector('#mat_khau').value
        fetch(`check_login.php?ten_tai_khoan=${ten_tai_khoan}&mat_khau=${mat_khau}`)
            .then(response => response.text())
            .then(response => alert(response)) //chứa chuỗi văn bản kết quả
    }
})

