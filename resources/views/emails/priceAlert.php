<!DOCTYPE html>
<html>
<head>
    <title>【YAHOORAKU】価格再設定のお知らせ</title>
</head>
<body>
    <p>YAHOORAKUからのお知らせ</p>
    <br/>
    <p>【{{$details['product_name']}}】が目標価格より安くなりました。</p>
    <p><a href="{{$details['yahoo_shop_url']}}" target="_blank">Yahoo Shopping</a></p>
    <p><a href="{{$details['rakuten_shop_url']}}" target="_blank">Rakuten Shopping</a></p>
    <br/>
    <p>登録時価格 :「{{$details['register_price']}}円」 </p>
    <p>目標価格 : 「{{$details['target_price']}}円」</p>
    <p>現在価格 : 「{{$details['yahoo_price']}}円 (Yahoo)」</p>
    <p>現在価格 : 「{{$details['rakuten_price']}}円 (Rakuten)」</p>
    <img src="{{ 'https://graph.keepa.com/pricehistory.png?asin=' . $details['asin'] . '&domain=co.jp&salesrank=1' }}" alt="価格履歴グラフ" style="width: 400px;" />
    <br/>
    -------------------------------------------------------------<br/>
    <br/>
    今後ともYahooRakuをよろしくお願いします。<br/>
    ご利用いただくなかでお困りごとがございましたらお気軽にご連絡ください。<br/>
    https://gies0315.com/contact/<br/>
    <br/>
</body>
</html>