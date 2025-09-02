<!DOCTYPE html>
<html>
<head>
    <title>ヤフラクからのお知らせ</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            width: 90%;
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #696cff;
            font-size: 24px;
            margin-bottom: 20px;
            text-align: center;
        }
        p {
            margin: 10px 0;
        }
        a {
            color: #696cff;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .price-info {
            background: #f9f9f9;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .price-info p {
            margin: 5px 0;
        }
        .image-container {
            text-align: center;
            margin: 20px 0;
        }
        .image-container img {
            max-width: 100%;
            height: auto;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .footer {
            text-align: center;
            font-size: 14px;
            color: #777;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>ヤフラクからのお知らせ</h1>
        <div class="price-info">
            <p><strong>商品名:</strong> {{$details['product_name']}}</p>
            <p><strong>登録時価格:</strong> 「{{ number_format($details['register_price'], 0, '', '')}}円」</p>
            <p><strong>目標価格:</strong> 「{{ number_format($details['target_price'], 0, '', '')}}円」</p>
        </div>
        <p><a href="{{$details['yahoo_shop_url']}}" target="_blank">Yahoo!ショッピング : {{ number_format($details['yahoo_price'], 0, '', '')}}円</a></p>
        <p><a href="{{$details['rakuten_shop_url']}}" target="_blank">楽天市場 : {{ number_format($details['rakuten_price'], 0, '', '')}}円</a></p>
        <p><a href="https://yahooraku.xyz/product-list?keyword={{$details['jan']}}" target="_blank">再度通知をオンにする</a></p>
        <div class="image-container">
            <img src="{{ 'https://graph.keepa.com/pricehistory.png?asin=' . $details['asin'] . '&domain=co.jp&salesrank=1&bb=1&&amazon=1' }}" alt="価格履歴グラフ" />
        </div>
        <p class="text-center">ヤフラクをご利用いただきありがとうございます。</p>
    </div>
    <div class="footer">
        <p>© 2024 ヤフラク. All rights reserved.</p>
    </div>
</body>
</html>
