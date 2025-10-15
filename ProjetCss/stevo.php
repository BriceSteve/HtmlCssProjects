<?php
/*class Point
{
    private $x;
    private $y;
    const b = "salut";


    public function __construct($x, $y)
    {
        $this->x = $x;
        $this->y = $y;
    }

    public function affichage()
    {
        echo ($this->x . "\n" . $this->y);
    }
}

$pig = new Point(12, 78);
$pig->affichage();
$e = Point::b;
echo $e;
 */
// define class for use
/*
class Shape
{
    public $sides = 0;

    public function __construct($sides)
    {
        $this->sides = $sides;
    }
    public function description()
    {
        return "A shape with $this->sides sides";
    }
}

class Square extends Shape
{
    public $sideLength = 0;

    public function __construct($sideLength)
    {
        parent::__construct(4);
        $this->sideLength = $sideLength;
    }

    public function perimeter()
    {
        return ($this->sides * $this->sideLength);
    }
    public function area()
    {
        return ($this->sideLength * $this->sideLength);
    }
}
$mySquare = new Square(4);
print $mySquare->description(); */
function afficherTab($tab)
{
    foreach ($tab as $item) {
        echo " $item \n";
    }
}

$tab = [1, 2, 3, 4, 5, 6, 67];
$tabTrue = array_filter($tab, fn($x) => $x % 2 === 0);
afficherTab($tabTrue);
$fulli = array_merge($tab, $tabTrue);
echo "salut";
afficherTab($fulli);
array_splice($tab, 0, 4);
echo "Bon";
afficherTab($tab);

/*
function verse(&$tab)
{
    $temp = 0;
    $length = count($tab) - 1 ;
    for ($i = 0; $i < $length; $i++) {
        $temp = $tab[$i];
        $tab[$i] = $tab[$length - $i];
        $tab[$length - $i] = $temp;
    }
}
  */  /*
function verse(&$tab) {
    $temp = 0;
    $length = count($tab);  // Dernier indice du tableau
    for ($i = 0; $i < $length/2; $i++) {  // La condition doit être $i < $length, pas $i !== $length
        // Échanger les éléments aux indices $i et $length - $i
        $temp = $tab[$i];
        $tab[$i] = $tab[$length - $i];
        $tab[$length - $i] = $temp;
    }
    print("\n\n\n");
    afficherTab($tab);
}


$tabi = [1, 2, 3, 4, 5, 6];
verse($tabi); /*
print("\n" . "\n"); 
print_r($tabi); */
$a = 67;
$b = ++$a;
echo "a === $a \n";
echo "b === $b";

function division(int $a, int $b): int
{
    if ($b == 0) {
        throw new ValueError("division par zero");
    }
    return  $a / $b;
}

try {
    echo division(10, 0);
} catch (ValueError $e) {
    echo "\nErreur capturée : " . $e->getMessage();
}