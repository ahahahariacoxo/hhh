class Car {
  public $color;
  public $model;
  public function __construct($color, $model) {
    $this->color = $color;
    $this->model = $model;
  }
  public function message() {
    return "My car is a " . $this->color . " " . $this->model . "!";
  }
}

$myCar = new Car("red", "Volvo");
var_dump($myCar);
// php code that contains things 

echo strlen("Hello world!") // the lenght of a string = 12

echo str_word_count("Hello world!"); // word count of a string = 2 

echo strpos("Hello world!", "world"); // search the word 'world ' in q sentence output is ;6 the index 

$x = "Hello World!";
echo strtoupper($x); // tglbha majiscule 
echo strtolower($x); // tglbha miniscule 


$x = "Hello World!";
echo str_replace("World", "Dolly", $x); // it replaces WORLD with DOLLY from the strong $x 

$x = "Hello World!";
echo strrev($x);  // reverse string !dlroW olleH

$x = " Hello World! ";
echo trim($x);  // ynahi espace li ea lwl w lakhr



!!!! $x = "Hello World!";
echo substr($x, 6, 5);
 // it takes a slice at index 6 , w yedi 5 positons ====> WORLD


 $x = "Hello World!";
echo substr($x, 6);       // SLICE AT 6 W LI WRAHA KOUL 

$x = "We are the so-called \"Vikings\" from the north.";






HELLOOO : 
class Car {
  public $color;
  public $model;
  public function __construct($color, $model) {
    $this->color = $color;
    $this->model = $model;
  }
  public function message() {
    return "My car is a " . $this->color . " " . $this->model . "!";
  }
}

$myCar = new Car("red", "Volvo");

$myCar = (array) $myCar;
var_dump($myCar);
OUTPUUUUUUUUUUUUUUUUUUUUUUUUUUUUTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTTT :
array(2) {
  ["color"]=>
  string(3) "red"
  ["model"]=>
  string(5) "Volvo"
}




$a = (unset) $a; // MAKE IT NULL




LES MATH EN PHP :
echo(pi());

echo(min(0, 150, 30, 20, -8, -200));
echo(max(0, 150, 30, 20, -8, -200));

echo(abs(-6.7));

echo(sqrt(64));

echo(round(0.60));   // beta9ribbb exemple = 1
echo(round(0.49));        /= 0.5


echo(rand()); random number
echo(rand(10, 100)); bin 10 et 100


constante : define("GREETING", "Welcome to W3Schools.com!");
echo GREETING;               GREETING HIA LCONSTANTE , ET LI WRAHA HIA VALUE 
OR const MYCAR = "Volvo";
echo MYCAR;


define("cars", [
  "Alfa Romeo",
  "BMW",
  "Toyota"
]);
echo cars[0];            CONSTANTS ARE GLOBAL DONC WE USE THEM DAKHL AY FUNCTION ETC ... THEY DONT CHANGE AUSSI

++$x

 THE IF , W LKHMEJ LOKHR :
 -----------------------
if (5 > 3) {
  echo "Have a good day!";
} 

$t = 14;

if ($t < 20) {
  echo "Have a good day!";
}


$t = 14;

if ($t == 14) {
  echo "Have a good day!";
}

<>	Not equal 

!==	Not identical	Returns true if the values or data types are not identical

$a = 200;
$b = 33;
$c = 500;

if ($a > $b && $a < $c ) {
  echo "Both conditions are true";
}

$a = 5;
the OR 
if ($a == 2 || $a == 3 || $a == 4 || $a == 5 || $a == 6 || $a == 7) {
  echo "$a is a number between 2 and 7";
} 

$t = date("H");

if ($t < "20") {
  echo "Have a good day!";
} else {
  echo "Have a good night!";
}



OU BIEN : 
$t = date("H");

if ($t < "10") {
  echo "Have a good morning!";
} elseif ($t < "20") {
  echo "Have a good day!";
} else {
  echo "Have a good night!";
}
 


$a = 5;

if ($a < 10) $b = "Hello";

echo $b 




$a = 13;

$b = $a < 10 ? "Hello" : "Good Bye";   IF A< 10 B= HELLO : ELSE - GOOD BYE

echo $b;
 

THE SWITCH ;
----------
$favcolor = "red";

switch ($favcolor) {
  case "red":
    echo "Your favorite color is red!";
    break;
  case "blue":
    echo "Your favorite color is blue!";
    break;
  case "green":
    echo "Your favorite color is green!";
    break;
  default:
    echo "Your favorite color is neither red, blue, nor green!";
}

LOOPS:
------- while 
$i = 1;
while ($i < 6) {
  echo $i;
  $i++;
autre cas

s $i = 1;
while ($i < 6) {
  if ($i == 3) break;        // stops at 3 , 12
  echo $i; 
  $i++;
}

$i = 0;
while ($i < 6) {
  $i++;
  if ($i == 3) continue;        //12456 ( yosl 3 it skips , continue )
  echo $i;
} 
 
$i = 0;
while ($i < 100) {
  $i+=10;
  echo $i "<br>";
}          // 10 20 30 40 50 60 70 80 90 100



DO WHILE : 
------
$i = 1;

do {
  echo $i;
  $i++;
} while ($i < 6); 
prints $i as long as its less than 6 donc ...  12345


//////////////////////////
$i = 8;

do {
  echo $i;
  $i++;
} while ($i < 6);        //  yexecuti 8 
, once mlgr code is false mais the do while
 yexecuti once at least

$i = 1;

do {
  if ($i == 3) break;
  echo $i;
  $i++;
} while ($i < 6);         //    break at 3 donc 12 is the output


$i = 0;

do {
  $i++;
  if ($i == 3) continue;
  echo $i;
} while ($i < 6);      // kifkif ylga 3 skips it brk not break 12456




for ($x = 0; $x <= 10; $x++) {
  echo "The number is: $x <br>";
}
 

for ($x = 0; $x <= 10; $x++) {
  if ($x == 3) break;
  echo "The number is: $x <br>";
}

for ($x = 0; $x <= 10; $x++) {
  if ($x == 3) continue;
  echo "The number is: $x <br>";
}

for ($x = 0; $x <= 100; $x+=10) {
  echo "The number is: $x <br>";
}


$colors = array("red", "green", "blue", "yellow");

foreach ($colors as $x) {                   $x kima i , so it prints them koul

  echo "$x <br>";
}



$members = array("Peter"=>"35", "Ben"=>"37", "Joe"=>"43");

foreach ($members as $x => $y) {
  echo "$x : $y <br>";                         //    win peter homa $x et li wrah $y , so in the array x=>y 
  print binethm : SOOOOOOOOOOOOOOO THE OUTPUT IS : 
   Peter : 35
Ben : 37
Joe : 43
}


class Car {
  public $color;
  public $model;
  public function __construct($color, $model) {
    $this->color = $color;
    $this->model = $model;
  }
}

$myCar = new Car("red", "Volvo");
                                        /// $X LIKE INDICE 
foreach ($myCar as $x => $y) {
  echo "$x: $y <br>";
}

$colors = array("red", "green", "blue", "yellow");

foreach ($colors as $x) {
  if ($x == "blue") break;                     for each loop :)))))
  echo "$x <br>";
} 



class Car {
  public $color;
  public $model;
  public function __construct($color, $model) {
    $this->color = $color;
    $this->model = $model;                                 // edom les $x
  }
}

$myCar = new Car("red", "Volvo");                             //$y 
                                     
foreach ($myCar as $x => $y) {
  echo "$x: $y <br>";
}
 

$colors = array("red", "green", "blue", "yellow");

foreach ($colors as $x) {
  if ($x == "blue") $x = "pink";
}

var_dump($colors);             finds the data type 
outputs : 
array(4) {
  [0]=>
  string(3) "red"
  [1]=>
  string(5) "green"
  [2]=>
  string(4) "blue"
  [3]=>
  string(6) "yellow"
}

 functions :
 --------
 function familyName($fname, $year) {
  echo "$fname Refsnes. Born in $year <br>"; 
}

familyName("Hege", "1975");
familyName("Stale", "1978");
familyName("Kai Jim", "1983");


function setHeight($minheight ) {
  echo "The height is : $minheight <br>";
}                                                 height is 350 ... etc

setHeight(350);
setHeight(135);
setHeight(80);


function sum($x, $y) {
  $z = $x + $y;
  return $z;
}

echo "5 + 10 = " . sum(5, 10) . "<br>";
echo "7 + 13 = " . sum(7, 13) . "<br>";
echo "2 + 4 = " . sum(2, 4);

function add_five(&$value) {
  $value += 5;
}

$num = 2;
add_five($num);
echo $num;


function add_five(&$value) {
  $value += 5;
}

$num = 2;
add_five($num);            &lazm idk why 
echo $num;
        

/////////

function addNumbers(int $a, int $b) {          lzouz int but fi output int + string 
                                          so whdo ydirhm lzoz int 5+5 but this changes fi PHP7 , we use strict method etc khortii 
  return $a + $b;
}
echo addNumbers(5, "5 days");

KIFEH NDIR STRICT ???? 
---------------------
<?php  declare (strict_types=1) ;
function addNumbers(int $a, int $b) {
  return $a + $b;                            //donc hna erreur khatr whda int w lokhra string and the strict is active
}
echo addNumbers(5, "5 days");

?>



<?php declare(strict_types=1); // strict requirement
function addNumbers(float $a, float $b) : int {
  return (int)($a + $b);
}                                         : to decide type de retour , int or float
echo addNumbers(1.2, 5.2);





whole ass new chapter : ARRAYS    ... $cars = array("Volvo", "BMW", "Toyota");
$myArr = array("Volvo", 15, ["apples", "bananas"], myFunction); it contains as diff types as u want

$cars = array("Volvo", "BMW", "Toyota");
echo count($cars); // number of elemets = 3 



type des elt :
$cars = array("Volvo", "BMW", "Toyota");
var_dump($cars);            .....>>>
 array(3) {
  [0]=>
  string(5) "Volvo"
  [1]=>
  string(3) "BMW"
  [2]=>
  string(6) "Toyota"
}


$cars = array("Volvo", "BMW", "Toyota");
echo $cars[0];                      display elt 0 ; volvo 


w edi display all elements boucle nrmllllll
 $cars = array("Volvo", "BMW", "Toyota");
foreach ($cars as $x) {
  echo "$x <br>";
}


$cars = array("Volvo", "BMW", "Toyota");
$cars[1] = "Ford";
var_dump($cars); // na9dro nbdlo valeur nrml 
// wela beh najoutiw elt jdid : 

array_push($cars, "Ford"); 




so ki ntestiw b var_dump ($cars ) the output is :

array(4) {
  [5]=>
  string(5) "Volvo"
  [7]=>
  string(3) "BMW"
  [14]=>
  string(6) "Toyota"
  [15]=>
  string(4) "Ford"
} 

/////////////////////////////
///
function sumMyNumbers(...$x) {   ...$x input x as much as u like
  $sum = 0 ;                                                          
  $len = count($x);
  for($i = 0; $i < $len; $i++) {
    $sum += $x[$i] ;                //by me   sum is sum starts at 0 ; $x [$i] adds the indices of
    ...$x 
  }
  return $sum ; 
}                       ...x lazm yji akher argumet sinon erreur

$a = sumMyNumbers(5, 2, 6, 2, 7, 7);       >>>. 29
echo $a; 

/////////////////////////////////

function myFamily($lastname, ...$firstname) {
  $txt = "";              //variable empty to add fih new joumal , kima sum= 0 dima ndiroha ki ykon string
    $len = count($firstname);
  for($i = 0; $i < $len; $i++) {
    $txt = $txt."Hi, $firstname[$i] $lastname.<br>";              sma sum = sum + ... (string faregh + string li wrah + ... )
  }
  return $txt;
}

$a = myFamily("Doe", "Jane", "John", "Joey");
echo $a;


$car = array("brand"=>"Ford", "model"=>"Mustang", "year"=>1964);
echo $car["model"];      hedi la9ta ta x>>y ,,, it outputs muystag valeur de model ///

$car["year"] = 2024;         or if we wanna change the valeur .. 


$car = array("brand"=>"Ford", "model"=>"Mustang", "year"=>1964);

foreach ($car as $x => $y) {
  echo "$x: $y <br>";                                    // hedi tprintih; lzozzz x--> y , et medemha f each donc lkoul 
} 

/////// create arrays :
$cars = ["Volvo", "BMW", "Toyota"]; orrrr 
$cars = array("Volvo", "BMW", "Toyota");


.// edom we call them ascociative arrays x=> y  
$myCar = [
  "brand" => "Ford",
  "model" => "Mustang",
  "year" => 1964
];
// or b this facon if udk number of elemets w hab tajoutiw brk 
$cars = [];
$cars[0] = "Volvo";
$cars[1] = "BMW";
$cars[2] = "Toyota"; etcccc ...


//// autre         array inphp y9dr ykoun melange bin int , string etc fih wch nhabo
$myArr = [];
$myArr[0] = "apples";                      // output is :        ki ndiro echo (apples , bananas , fruit => cherries )
$myArr[1] = "bananas";
$myArr["fruit"] = "cherries"; 


$cars = array("Volvo", "BMW", "Toyota");
echo $cars[2];   // access i=2 li howa toyota 

$cars = array("brand" => "Ford", "model" => "Mustang", "year" => 1964);
echo $cars["year"];                      // output is ford 



//////////
function myFunction() {
  echo "I come from a function!";
}

$myArr = array("Volvo", 15, myFunction);

$myArr[2]();                            
 // ki we access indice 2 , li howa myFunction fi myArr 
// 
// , yedina lel function so it printd joumla li dakhl function I come from a function! 


function myFunction() {
  echo "I come from a function!";       // our function 
}

$myArr = array("car" => "Volvo", "age" => 15, "message" => myFunction);       ascociative array 

$myArr["message"]();                //   access lel message => my function so its accessing thr function and it prints the echo


///// how to dsiplay all elemets : in x=>y type array 

$car = array("brand"=>"Ford", "model"=>"Mustang", "year"=>1964);

foreach ($car as $x => $y) {               
  echo "$x: $y <br>"; 
} 
// w hedi displaiy  all elements ta array thats NOT MEN CHAKL X=> Y 

$car = array("brand", "model","Mustang");

foreach ($car as $x) {
  echo "$x <br>";
}


///// 
$cars = array("Volvo", "BMW", "Toyota");
foreach ($cars as &$x) {                       // & mean all the elemets wlaw ford , 
  $x = "Ford";
}
unset($x);                     /// edi lazm en dirait kemelna finished using the function
var_dump($cars);




////////////  add elements 
$fruits = array("Apple", "Banana", "Cherry");
$fruits[] = "Orange"; 
//// autre case : 
$cars = array("brand" => "Ford", "model" => "Mustang");
$cars["color"] = "Red";

////////
$fruits = array("Apple", "Banana", "Cherry");               
array_push($fruits, "Orange", "Kiwi", "Lemon");   ///  array + array elemetds ( adding )