<?php
    class student{
        public  $name;
        private  $cg;

        public function __construct($name, $cg){
            $this->name = $name;
            $this->cg = $cg;
        }

        public function getCG(){
            return $this->cg;
        }

        public function isPassed(){
            if($this->cg >=2.00){
                return true;
            }
            else{
                return false;
            }
        }
    }

    $s1 = new student("David", 1.54);
    echo $s1->name . "<br>";
    echo $s1->getCG(). "<br>";
    $res =  $s1->isPassed();
    $name1 = "asd";
    var_dump($name1);

?>