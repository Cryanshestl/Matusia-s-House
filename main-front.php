
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Menu</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>

<header>
    <h1></h1>
    <h1><img src="img/logo.webp" alt="" style="float:left;width:64px;height:64px;"> 
    Matusia's House</h1>
</header>

<nav>
    <?php 
    include('api/lib.php');
    if(isLoggedIn()) { ?>
        <a href="log.php?action=logout"><b>Log out</b></a>
    <?php } else { ?>
        <a href="log.php"><b>Log in</b></a>
    <?php } ?>
    <?php if(isAdmin()) {?>
        <a href="#">Welcome, admin!</a>
        <a href="#"><b>Add new dish</b></a>
    <?php } ?>
    

    
    
</nav>

<?php 

    

    $current_dish = 1;

    for ($t = 1; $t <= 7; $t++ ) { 
        $dish_type_name = getDishTypeName($t);
        //echo "$t";
        //echo "$dish_type_name"; 
        echo "<h2> $dish_type_name </h2>" ?>
        <div class="menu">
            <?php for ($d = $current_dish; $d <= 56; $d++) { 
                //check if matches the current type
                //otherwise start new type iteration, 
                //but keep the current dish id
                if (getDishType($d) != $t) {
                    $current_dish = 1;
                    //echo "skip";
                    continue;
                }; 
                //echo "$d";
                ?>
                
                <!--Style-->
                    <div class="card">
                <!--Image-->
                    <?php $imgurl = "img/$d.webp" ?>
                    <img src="<?php echo $imgurl ?>" alt=""> 
                <!--Name-->
                    <h3><?php echo getName($d);?></h3>
                <!--Vegan?-->
                    <?php if(isVegan($d)) { ?>
                        <p><b>✅ Vegeterian-friendly</b></p>
                    <?php } else { ?>
                        <p><br></p>
                    <?php } ?>
                <!--Desc-->
                    <?php
                    $desc = getDesc($d);
                    echo "<p> $desc </p>";
                    ?>
                <p></p>
                <!--Price-->
                    <?php $price = getPrice($d); ?>
                    <button><b><?php echo "$price €" ?></b></button>
                </div>
            <?php }  ?>  
        </div>
<?php } ?>

 
<!--
<h2>Main dishes</h2>
<div class="menu">
    
    <div class="card">
        <img src="https://placehold.co/300x200" alt="">
        <h3>Борщ</h3>
        <?php 
        $price = 10;
        echo "$price EUR";
        ?>
        <p></p>
        <button>More info</button>
    </div>

    <div class="card">
        <img src="https://placehold.co/300x200" alt="">
        <h3>Солянка</h3>
        <p>108 ₴</p>
        <button>More info</button>
    </div>

    <div class="card">
        <img src="https://placehold.co/300x200" alt="">
        <h3>Окрошка</h3>
        <p>106 ₴</p>
        <button>Додати</button>
    </div>

    <div class="card">
        <img src="https://placehold.co/300x200" alt="">
        <h3>Зелений борщ</h3>
        <p>100 ₴</p>
        <button>Додати</button>
    </div>

</div>

</body>
</html>