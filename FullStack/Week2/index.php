<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
    <?php
    	$category = ["Laptops", "Phone", "accessories", "Audio"];
    	echo"<ol>";
        foreach ($category as $category) {
        	echo "<li>$category</li>";
        }
        echo"</ol>";

         $product = [
            "name" => "Wireless Mouse",
            "price" => 850,
            "stock" => 12
        ];


        echo "<h1 style='color:red'>Sample Product</h1>";


        echo "<h2>".$product["name"]."</h2>";
        echo "<h2>".$product["price"]."</h2>";
        echo "<h2>".$product["stock"]."</h2>";
    ?>
    <?  $product = [
            "name" => "Keyboard Mouse",
            "price" => 1150,
            "stock" => 16
        ]; ?>


    <h1 style="color:blue">Sample Product</h1>
    <h2><?=$product["name"]?></h2>
    <h2><?=$product["price"]?></h2>
    <h2><?=$product["stock"]?></h2>

<?
$products = [
    ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>15],
    ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>28],
    ["id"=>103, "name"=>"Wireless Keyboard", "category"=>"Accessories", "price"=>1150, "stock"=>12],
    ["id"=>104, "name"=>"Type-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],    
    ["id"=>105, "name"=>"Headphone", "category"=>"Accessories", "price"=>950, "stock"=>17]
];


foreach ($products as $product):
?>
	<h2><?=$product["name"]?></h2>
    <h2><?=$product["category"]?></h2>
    <h2><?=$product["price"]?></h2>
    <h2><?=$product["stock"]?></h2>

<?
 endforeach;
?>
</body>
</html>