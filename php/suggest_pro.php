<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gợi ý sản phẩm</title>
    <style>
        .suggestion-container {
            position: fixed;
            bottom: 20px;
            left: 20px;
            width: 250px;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: transform 0.3s ease-in-out;
        }

        .suggestion-container img {
            max-width: 30%;
            height: auto;
            border-radius: 10px;
        }

        .suggestion-container h3 {
            margin: 10px 0 5px;
            font-size: 20px;
            color: #333;
        }

        .suggestion-container p {
            margin: 5px 0;
            color: #555;
        }

        .suggestion-container .price {
            margin: 10px 0;
            font-size: 18px;
            font-weight: bold;
            color: #e74c3c;
        }

        .close-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: transparent;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: #999;
        }

        .close-btn:hover {
            color: #333;
        }

        .suggestion-container.hidden {
            transform: translateX(-120%);
        }
    </style>
</head>
<body>
   <a href="pro_detail_sungbo.php"><div class="suggestion-container" id="suggestion-container">
        <button class="close-btn" id="close-btn">&times;</button>
        <?php include 'local_products.php'; ?>

    </div></a> 
    <script src="../js/suggest_pro.js"></script>
</body>
</html>

