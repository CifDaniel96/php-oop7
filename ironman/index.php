<?php

require ("laser.php");
require ("razzo.php");
require ("scudo.php");
require ("volo.php");


class IronMan{
    private $attacco;
    private $difesa;
    public static $counter = 0;

    public function __construct(Attacco $_attacco,Difesa $_difesa){
        $this->attacco = $_attacco;
        $this->difesa = $_difesa;
        self::$counter++;
    }

    public function ironmanAtk(){
        $this->attacco->attacco();
    }

    public function ironmanDef(){
        $this->difesa->difesa();
    }
}

$ironman1 = new IronMan(new Laser(), new Scudo());
$ironman1->ironmanAtk();
$ironman1->ironmanDef();

$ironman2 = new IronMan(new Razzo(), new Volo());
$ironman2->ironmanAtk();
$ironman2->ironmanDef();

// var_dump($ironman1);
// var_dump($ironman2);



echo IronMan::$counter;