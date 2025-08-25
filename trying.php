<?php
function weatherimg($degree){
    if($degree <20){
        return"$degree  &#176;C <br/><img src='4.png' style='width:30px;height:30px;'>";
    }
    elseif($degree >=20 && $degree < 30){
        return"$degree  &#176;C <br/><img src='3.png' style='width:30px;height:30px;'>";
    }else if($degree >=30 && $degree < 40){
        return"$degree  &#176;C <br/><img src='2.png' style='width:30px;height:30px;'>";
    }
    else if($degree >=40 ){
        return"$degree  &#176;C <br/><img src='1.png' style='width:30px;height:30px;'>";
    }

   
}
$weather = array(
    array("<img src='11.jpg'>","ADEN",weatherimg(45), weatherimg(33), weatherimg(29),weatherimg(19),
    weatherimg(35),weatherimg(22),weatherimg(40),weatherimg(27),weatherimg(30),weatherimg(15),
    weatherimg(45),weatherimg(33),weatherimg(22), weatherimg(16)),

    array("<img src='2.jpg'>","SANA'A",weatherimg(35),weatherimg(22), weatherimg(35),weatherimg(20),
    weatherimg(36),weatherimg(30),weatherimg(40),weatherimg(27),weatherimg(23),weatherimg(15),
    weatherimg(45),weatherimg(33),weatherimg(40), weatherimg(23)),


    array("<img src='3.jpg'>","HADRAMOUT",weatherimg(40), weatherimg(23), weatherimg(35),weatherimg(19),
    weatherimg(45),weatherimg(33),weatherimg(40),weatherimg(27),weatherimg(23),weatherimg(15),
    weatherimg(45),weatherimg(33),weatherimg(40), weatherimg(23)),


    array("<img src='5.jpg'>","YAFA",weatherimg(40), weatherimg(23), weatherimg(35),weatherimg(19),
    weatherimg(45),weatherimg(33),weatherimg(40),weatherimg(27),weatherimg(23),weatherimg(15),
    weatherimg(45),weatherimg(33),weatherimg(40), weatherimg(23)),


    array("<img src='6.jpg'>","IBB",weatherimg(40), weatherimg(23), weatherimg(35),weatherimg(19),
    weatherimg(45),weatherimg(33),weatherimg(40),weatherimg(27),weatherimg(23),weatherimg(15),
    weatherimg(45),weatherimg(33),weatherimg(40), weatherimg(23)),


    array("<img src='7.jpg'>","MAREB",weatherimg(40), weatherimg(23), weatherimg(35),weatherimg(19),
      weatherimg(45),weatherimg(33),weatherimg(40),weatherimg(27),weatherimg(23),weatherimg(15),
      weatherimg(45),weatherimg(33),weatherimg(40), weatherimg(23))
    
);
$day = array("PICTURE","CITY","STURDAY","SUNDAY","MONDAY","TUESDAY","WEDNESDAY" ,"THUESDAY","FRIDAY");
?>
<head>
    <style>
        img{
            width: 80px;
        }
        table{
            background-color: #ffffff2d;
            color: #fff;
                        text-align: center;
        }
        table td{
            width:100px ;
            height: 80px;
            border:1px dotted #ffffff7d ;
        }
        table td:hover{
            transform: scale(1.2);
            background: linear-gradient(to left top, #eeccff 0%, #ffff66 100%);
            color: black;
        }
    </style>
</head>
<body style=" background: linear-gradient(to top, #ffcc55 20%, #ff99a5 97%);">
    <table >
        <tr><td colspan="16"> WEEK WEATHER</td></tr>
        <tr>
        <?php
        for( $i = 0; $i < count($day); $i++ ){
            if ( $i <=1){
                echo "<td rowspan='2'>".$day[$i]."</td>";
            }else{
                echo "<td colspan='2'>".$day[$i]."</td>";
            }
        }
        
        ?>
        <tr>
            
            <?php
            for( $i = 0; $i < 7;   4< $i++ ){
                echo "<td > MAX</td>";
                echo "<td > MIN</td>";
            }
            ?>
        </tr>
        </tr>
        <?php
        for( $i = 0; $i < count($weather); $i++ ){
            echo"<tr>";
            for( $j = 0; $j < count($weather[$i]); $j++ ){

                echo "<td> ". $weather[$i][$j]."</td>";
            }
            echo"</tr>";
        }
?>
    </table>
</body>