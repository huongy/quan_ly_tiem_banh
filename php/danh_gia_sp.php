<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đánh giá khách hàng</title>
    <link rel="stylesheet" href="../css/reviews.css">
</head>
<body>
    <div class="container">
        <h1>Đánh giá của khách hàng</h1>
        <form id="reviewForm" method="post" action="submit_review.php">
            <label for="name">Tên:</label>
            <input type="text" id="name" name="name" required>

            <label for="rating">Đánh giá:</label>
            <select id="rating" name="rating" required>
                <option value="5">5 Sao</option>
                <option value="4">4 Sao</option>
                <option value="3">3 Sao</option>
                <option value="2">2 Sao</option>
                <option value="1">1 Sao</option>
            </select>

            <label for="comment">Nhận xét:</label>
            <textarea id="comment" name="comment" required></textarea>

            <button type="submit">Gửi đánh giá</button>
        </form>
    </div>

    <script src="../js/reviews.js"></script>
</body>
</html>