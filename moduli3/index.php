<?php
$numri1 = 1;
if ($numri1 > 0){
    echo ("Numri eshte me i madh se 0")."<hr>";

}
else{ 
    echo ("numri eshte me i vogel se 0")."<hr>";
}

$age = 19;
if($age>17){
    echo("je i rritur")."<hr>";
}
else{
    echo("je minor")."<hr>";
}

$a = 10;
$b = 5;
if ($a == $b){
    echo ("a eshte barabarte me b")."<hr>";
}elseif($a > $b){
    echo ("a eshte me e madhe se b")."<hr>";
}else{
    echo ("a eshte me e vogel se b")."<hr>";
}

switch($age){
    case ($age >= 0 && $age < 18):
        echo("je femije")."<hr>";
        break;
    case ($age >= 18 && $age < 25):
        echo("je adoleshent")."<hr>";
        break;
    case ($age >= 25) && ($age < 65):
        echo("je i rritur")."<hr>";
        break;
        case ($age >= 65):
            echo("je plak")."<hr>";
            break;
    default:
        echo("moshe e pavlefshme")."<hr>";
        break;
}

$number = 1;
while ($number <= 10){
    echo ("Numri eshte: $number")."<hr>";
    $number++;
}


$z = 1;
do {
    echo ("Numri eshte: $z")."<hr>";
    $z++;
} while ($z <= 10);
?>