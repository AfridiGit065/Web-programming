<!DOCTYPE html>
<html lang="en">
<head></head>
<body>
    <h1>Hello world</h1>

    <?php
        $name = "David";
        $age = 47;
        echo "Hello ". $name. "<br>";
        echo "His age is " . $age."<br>";
        echo "<span style ='color:red'>This a red paragraph</span>";

        if($age<50){
            echo "Checked";
        }
        
    ?>

    <?php
         echo "<table border='1'>";
         $rows = 3;
         for($i=0; $i<$rows; $i++){
            echo "<tr>
                    <td>$i</td>
                    <td>Cell</td>
                </tr>";
         }

         echo "</table>";
    ?>

    <?php
        $arr = ['Joseph', 'Kim', 'Henry'];
        // echo "$arr[0]";
        for($i=0; $i<count($arr); $i++){
            echo "$arr[$i] <br>";
        }

        foreach($arr as $val){
            echo "$val <br>";
        }
        echo "". count($arr);


    ?>
</body>
</html>