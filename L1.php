<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <?php 
        $colors = array("Red", "Green", "Blue");
        foreach ($colors as $color) {
        echo "<span style='color: $color;'>$color</span><br>";
        }
        $ages = array("Red"=>18, "Green"=>19, "Blue"=>20);
        foreach ($colors as $color) {
            echo "<span style='color: $color;'>$color</span><br>";
        }
        
        ?>

<?php
$course = array(
    'FRONTEND' => array(
        'title' => 'Khóa học lập trình Frontend Online',
        'fee' => 1200000
    ),
    'PHP-MYSQL' => array(
        'title' => 'Khóa học lập trình web PHP-MYSQL',
        'fee' => 1680000
    )
);

foreach($course as $k => $v){
    echo "{$k}<br/>";
    echo "--{$v['title']}<br/>";
    echo "--{$v['fee']}<br/>";
}
?>


</body>
</html>