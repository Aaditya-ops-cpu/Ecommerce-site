<?php
// Define our products array
$products = [
    [
        'name' => 'Wireless Headphones',
        'image' => 'images/headphones1.png',
        'cost' => 89.99,
        'description' => 'Premium wireless headphones with noise cancellation and 30-hour battery life.',
        'link' => 'https://www.google.com/aclk?sa=l&ai=DChsSEwj8l7LtsMiNAxU6VQ8CHe1HGVcYACICCAEQARoCdGI&co=1&sig=AOD64_0jUT-dD5u5KgvlHjISySBK8jsbHQ&ctype=5&q=&adurl='
    ],
    [
        'name' => 'Smart Watch',
        'image' => 'images/smartwatch.png',
        'cost' => 199.99,
        'description' => 'Fitness tracking, heart rate monitoring, and smartphone notifications on your wrist.',
        'link' => 'https://www.google.com/url?sa=t&source=web&rct=j&opi=89978449&url=https%3A%2F%2Fwww.flipkart.com%2Fzwero-t500-smart-watch-calling-function-smartwatch%2Fp%2Fitmc451de1393f2c%3Fpid%3DSMWG7S5GH8PCRMTZ%26cmpid%3Dproduct.share.pp'
    ],
    [
        'name' => 'Portable Charger',
        'image' => 'images/shopping.png',
        'cost' => 29.99,
        'description' => '10000mAh portable charger with fast charging for all your devices.',
        'link' => 'https://www.google.com/aclk?sa=l&ai=DChsSEwis9KTursiNAxWMaA8CHRulDGYYACICCAEQBxoCdGI&co=1&gclid=EAIaIQobChMIrPSk7q7IjQMVjGgPAh0bpQxmEAQYBCABEgJw7vD_BwE&sig=AOD64_2fyhG1AJpAiPZjm8YVrgtHTDneoA&ctype=5&q=&ved=2ahUKEwjEvaHursiNAxVFVPUHHTSXNL4Q9aACKAB6BAgIECk&adurl='
    ],
    [
        'name' => 'Bluetooth Speaker',
        'image' => 'images/bluetoothspeaker.png',
        'cost' => 59.99,
        'description' => 'Waterproof portable speaker with 12 hours of playtime and rich sound.',
        'link' => 'https://www.googleadservices.com/pagead/aclk?sa=L&ai=DChcSEwil_q68r8iNAxVaLYMDHaj3MTgYABAGGgJzZg&co=1&ohost=www.google.com&cid=CAASJuRo-c3F6g6S90B2wejk6osujLe6K6UYlv3jdDLaDerVFwBC1PrM&sig=AOD64_2fQMvS-h0BRzWtV233TFz4629IDw&ctype=5&q=&ved=2ahUKEwjrh6u8r8iNAxWDyzgGHSeKLkwQ9aACKAB6BAgIEDY&adurl='
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .products-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }
        .product-card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            padding: 15px;
            width: 300px;
        }
        .product-image {
            width: 100%;
            height: fit-content;
            object-fit: cover;
            border-radius: 5px;
        }
        .product-cost {
            font-weight: bold;
            color: #e63946;
            font-size: 1.2em;
            margin: 10px 0;
        }
        .product-description {
            color: #555;
            line-height: 1.4;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <h1>Products</h1>
    
    <div class="products-container">
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image">
                <div class="product-cost">$<?php echo number_format($product['cost'], 2); ?></div>
                <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                <div class="product-link"><a href = "<?php echo htmlspecialchars($product['link']); ?>">LINK</a></div>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>