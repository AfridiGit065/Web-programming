<?php
        $quantity = $_POST['quantity'];
        $hd = $_POST['r'];
        $address = $_POST['address'];
        $tip = $_POST['tip'];
        $base = $quantity * 12.5;
        if($quantity >=1 && $quantity <=9){
            $base = $base * 0.90 ;
        }
        else if($quantity >=10 && $quantity <=19){
            $base = $base * 0.85 ;
        }
        else if($quantity >=20){
            $base = $base * 0.80 ;
        }
        if($hd == "yes"){
            $base  = $base + 40;
        }
        if($address == "dhk"){
            $base = $base * 1.20;
        }
        else{
            $base = $base * 1.15;
        }
        $base = $base + $tip; 
        echo "Your total bill is: " . $base;

    
?>