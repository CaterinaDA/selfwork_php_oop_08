<?php

// Trait

trait Calculator{

    public function sum($a, $b) {
        return $a + $b;
    }

    public function sub($a, $b) {
        return $a - $b;
    }

    public function mul($a, $b) {
        return $a * $b;
    }

    public function div($a, $b) {
        return $a / $b;
    }

    public function sqr($a){
        return sqrt($a);
    }
}


class Rettangolo{

    use Calculator;

    public $b;
    public $h;

    public function __construct($base, $altezza){
        $this->b = $base;
        $this->h = $altezza;
    }

    public function getArea(){
        return $this->mul($this->b, $this->h);
    }

    public function getPerimetro(){
        return $this->mul(2, $this->sum($this->b, $this->h));
    }

    public function getDiagonale(){

        $b2 = $this->mul($this->b, $this->b);
        $h2 = $this->mul($this->h, $this->h);

        return $this->sqr($this->sum($b2, $h2));
    }
}

$rettangolo1 = new Rettangolo(10, 5);
echo "Area: " . $rettangolo1->getArea() . "\n"; 
echo "Perimetro " . $rettangolo1->getPerimetro() . "\n";
echo "Diagonale " . $rettangolo1->getDiagonale() . "\n";
