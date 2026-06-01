<?php
echo "<br>";
$x = 19;
    if($x > 0){
            echo "Число положительное";
        }
    else{
            echo "Число отрицательное";
        }

echo "<br>";
$x = "Здравствуйте, Ильнар Ринатович";
$y = strlen($x);
echo "Длина строки:" .$y;



echo "<br>";
$x = "рпорп";
$y = $x[strlen($x)-2].$x[strlen($x)-1];
echo $y;



echo "<br>";
    $z = 66;
    if($z % 2 == 0)
        {
            echo "chet";
        }
    else
        {
            echo "ne";
        }



echo "<br>";
$x = "dpprp";
$z = "fpgpf";
if($x[0] == $z[0])
    {
        echo "da";
    }
else
    {
        echo "ne";
    }

// 1.3 

echo "<br>";
$x = "rrppr";
if(strlen($x) > 1)
    {
        $y = $x[strlen($x)-2];
        echo $y;
    }
else
    {
        echo "> 1";
    }



echo "<br>";
    $x = 30;
    $z = 5;
    if ($x % $z == 0) 
    {
        echo 'Числа делятся без остатка';
    }
    else
    {
        echo 'Числа делятся с остатком';
    }
// 2.3

echo "<br>";
$x = "eoproeo";
$z = "lrlrprp";
if($x[-1] == $z[0])
    {
        echo "da";
    }
else
    {
        echo "ne";
    }





$x = '12,34,56';
$y = explode(',' , $x);
$a = array_sum($y);
echo "Сумма чисел: " .$a;



echo "<br>";
$x = '2025-12-31';
$y = explode('-' , $x);
$b = [
    'year' => $y[0],
    'month' => $y[1],
    'day' => $y[2],
];
print_r($b);

//2.5
echo '<br>';
$x = '023m0df0dfg0';
$y = [];
    for($i = 0; $i < strlen($x); $i++){
        if ($x[$i] == 0){
            $y[] = $i;
        }
    }
    print_r($y);



echo '<br>';
$x = 'abcdefg';
$y = '';
for($i = 0; $i < strlen($x); $i++)
    {
        if (($i + 1) % 3 !== 0){
            $y .= $x[$i];
        }
    }
echo $y;


echo '<br>';
$x = [1, 2, 3, 4, 5, 6];
$sumchot = 0;
$sumnochot = 0;
for($i = 0; $i < count($x); $i++){
    if($i % 2 ==0){
        $sumchot += $x[$i];
    }
    else{
        $sumnochot += $x[$i];
    }
}
$res = $sumchot / $sumnochot;
echo $res;


echo '<br>';
$x = [1, 2, 3, 4, 5, 6];
$sumch = 0;
$sumn = 0;
foreach($x as $i =>$v){
    if($i % 2 == 0){
        $sumch += $v;
    }
    else{
        $sumn += $v;
    }
}
$res = $sumch / $sumn;
echo $res;


//1.8
echo '<br>';
$array = Array(10);
for ($i = 0; $i < 10; $i++) {
    $array[$i] = $i + 1;
}
print_r($array);

echo '<br>';
$array = Array(50);
for ($i = 0; $i < 50; $i++) {
    $array[$i] = 2 * ($i + 1);
}
print_r($array);

echo '<br>';
$array = [1.456, 2.125, 3.32, 4.1, 5.34];
for ($i = 0; $i < count($array); $i++) {
    $array[$i] = round($array[$i], 1); 
}
print_r($array);

// 1.9
echo '<br>';
$array = [
    'https://ip-api.com/',
    'http://ip-api.com/',
];
$result = [];
for ($i = 0; $i < count($array); $i++) {
    if (strpos($array[$i], 'http://') === 0) {
        array_push($result, $array[$i]);
    }
}
print_r($result);

echo '<br>';
$array = [
    'C:/OSPanel/domains/fr/index.html',
    'C:/OSPanel/domains/fr/index.php',
];
$result = [];
for ($i = 0; $i < count($array); $i++) {
    if (substr($array[$i], -5) === '.html') {
        array_push($result, $array[$i]);
    }
}
print_r($result);

echo '<br>';
$array = [1, 2, 3, 4, 5];
for ($i = 0; $i < count($array); $i++) {
    $array[$i] = $array[$i] * 1.1;
}
print_r($array);

// 1.10
echo '<br>';
$array = Array(100);
for ($i = 0; $i < 100; $i++) {
    $array[$i] = rand(1, 100);
}
print_r($array);

echo '<br>';
$x = 12345;
$y = "$x";
for ($i = strlen($y) - 1; $i >= 0; $i--) {
    echo $y[$i];
}

echo '<br>';
$array = [1, 2, 3, 4, 5, 6];
for ($i = 0; $i < count($array) / 2; $i++) {
    print_r([$array[2 * $i], $array[2 * $i + 1]]);
}

echo '<br>';
$arr1 = [1, 2, 3];
$arr2 = [4, 5, 6];
$arr = array_merge($arr1, $arr2);
print_r($arr);

// 2.4
echo '<br>';
$a = 'a123';
for ($i = 0; $i < strlen($a); $i++) {
    if (ctype_digit($a[$i])) {
        echo $i;
        break;
    }
}

echo '<br>';
$obj = [
    'name' => 'Alice',
    'age' => 30,
    'city' => 'Moscow'
];

$keysArray = array_keys($obj);   
$valuesArray = array_values($obj);

$obj = [
    'name' => 'Artem',
    'age' => 17,
    'city' => 'Ufa'
];
$keysArray = array_keys($obj);    
$valuesArray = array_values($obj); 
echo "Ключи:";
print_r($keysArray);
echo "Значения:";
print_r($valuesArray);
echo "Ключи:";
print_r($keysArray);
echo "Значения:";
print_r($valuesArray);

echo '<br>';
$x = 123456;
$y = strval($x);
$z = 0;
for ($i = 0; $i < strlen($y); $i++) {
    if ((int)$y[$i] % 2 == 0) {
        $z++;
    }
}
echo $z;

echo '<br>';
$x = 'abcde';
$y = '';
for ($i = 0; $i < strlen($x); $i++) {
    if ($i % 2 == 0) {
        $y .= strtoupper($x[$i]);
    } else {
        $y .= $x[$i];
    }
}
?>