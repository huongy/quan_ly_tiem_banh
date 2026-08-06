function tim_kiem_khach_hang() {
    const tai_khoan_khach_hang = document.querySelector("#tai_khoan_khach_hang").value // const khi muon dat gia tri co dinh k the thay doi vd neu nhap 2023 thi k the nhay len 2024 
    fetch(`search_khach_hang1.php?tai_khoan_khach_hang=${tai_khoan_khach_hang}`) // fetch phuong thuc chuyen du lieu di 
        .then(response1 => response1.text()) // sau do lay ra nhung du lieu dang van ban (lay ra all echo)
        .then(response2 => { // sau do bien res2 no lay du lieu cua res1
            document.querySelector("#result").innerHTML = response2 //roi thuc hien cai nay 
        });
}
document.addEventListener('DOMContentLoaded', function () {
    document.querySelector('#tai_khoan_khach_hang').onkeyup = tim_kiem_khach_hang
});