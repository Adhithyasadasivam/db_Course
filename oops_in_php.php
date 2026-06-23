<?php
class Emp{
    public $ename;
    private $emp_no;
    protected $emp_age;

    function __construct($g){
        echo($g);
    }

public function putname($a){//public work agalaina private use panalam
    $this->emp_age = $a;
    echo $this->emp_age;
    $this->getname();
}
private function getname(){
    echo "welcome";
}
}

class Sal extends Emp{
    public function putsalary(){
        parent::getname();
    }
}
$sl=new Sal();
$sl->putsalary();
$sl->putnmae("Aadhii");//parent method
$sl->ename="putta";
echo $sl->ename;



$emp1 = new Emp("emp"); //object
$emp1->ename="aadhi";
echo $emp1->ename;
$emp1->putname("aadhi");
//$emp1->emp_no="sada";//error
//$emp1->emp_age=23;  //error
/* function __construct($g){
    echo ($g);

} */

/* public function putname($a){
    $this->emp_age = $a;
    echo $this->emp_age;
    $this->getname();
} */

    class  Par{
    public function prin()
    {
        echo "from parent";
    }
    
   
}
class Chil extends Par {
    public function prin()
    {
      
        echo "<br> from child Class";
    }
}
class Chil1 extends Par{
    public function prin()
    {
         echo "<br> from child2 Class";
    }
}


$ch=[new Par(), new Chil1(),new Chil()];

foreach ($ch as $vl){
$vl->prin();
}


class  Par{
    public function prin()
    {
        echo "from parent";
    }
        public function putname()
        {
            echo "parent";
        }     
   
}
class Chil extends Par {
    public function prin()
    {
      
        echo "<br> from child Class";
    }
    public function printname()
    {
       echo "hello";
    }
}
class Chil1 extends Par{
    public function prin()
    {
         echo "<br> from child2 Class";
    }
}


$ch=[new Par(), new Chil1(),new Chil()];
$ch[2]->printname();
$ch[2]->putname();


foreach ($ch as $vl){

$vl->prin();
}

interface Abs{
public function getname(); 
}
interface Abs2{
    public function get_name();
}

class Abs_child implements Abs, Abs2{
    public function getname(){
    echo "hello";
    }
    public function get_name(){
    echo "hello2";
    } 

}
$abs=new Abs_child();
$abs->getname();
$abs->get_name();