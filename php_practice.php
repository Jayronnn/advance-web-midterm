<!--            
hello world!
<h1>
hellow world

</h1>
<hr>
<style>
    h1 {
        color: blue;
    }
</style>

<script>
    
    alert("hellow word!")

</script>
-->
<?php
    // echo"hello world"

    // comment
    #
    /*  */

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!-- <h1>this is my first php page</h1> -->
    <?php
    // echo"hello world ";
    
    // variable scope

    //echo"hello world ";
    //   $a = 5;
    //   var_dump("john");
    //  var_dump($a);
    //  var_dump(3.1231);
    //  var_dump(true);
    //  var_dump([1, 3,]);
    //  var_dump(null);
    //  var_dump(2<1);

    // variable scope

  

    // $a = 5;
    // function test()
    // {
    //     static $a = 6;
    //     echo $a; 
    //     echo "<br>";    
    //     $a ++;
    // }

    //  test();
    //  test();
    //  test();     
    //  test();
    //  test();
    // // echo $a;

    // ECHO AND PRINT

    // echo("hello"),"<br>", ("Lorem ipsum dolor sit amet consectetur adipisicing elit. Temporibus necessitatibus officiis dicta repellat et quam eveniet voluptas. Rerum, qui. Aspernatur reprehenderit beatae veniam molestiae corrupti similique ducimus dicta esse accusantium!");
    // echo"<br>";
    // echo"hello";
    // echo"<br>";
    // print("hello! <br>");
    //     print"hello! <br>";

    //     echo print("hi!");  


    //DATA TYPES 

    // $a = "jayron";
    // $b = 5;
    // $c = 4.24;
    // $d = (true);
    // $e = [1,2,3,4,"3"];
    // $f = new stdclass();
    // $g = null;
    // $h = fopen("php_practice.php", "r");
    // var_dump($a);
    // echo"<br>";
    // var_dump($b);
    // echo"<br>";
    // var_dump($c);
    // echo"<br>";
    // var_dump($d);
    // echo"<br>";
    // var_dump($e);
    // echo"<br>";
    // var_dump($f);
    // echo"<br>";
    // var_dump($g);
    // echo"<br>";
    // var_dump($h);
    // echo"<br>";
    

    //STRING
    // $a = 1242398;
    // $name = "<h1 style=\ "col
    // // or: blue"$a\"jayron mallari"
    // echo $name;

    //     $name = "wazowski yeye ";
    //     echo strlen($name),"<br>";
    //       echo str_word_count($name),"<br>";
    //     echo strpos($name, "yeye"),"<br>";    
    //     echo strtoupper($name),"<br>";
    //     echo str_replace("mike","wawa",$name),"<br>";
    //     echo strrev($name),"<br>";
    //     echo trim($name),"<br>";
    //     echo print_r (explode("w", $name),"<br>");

//SLICING
        // //  $x = "hello";
        // //  $y = "world";
         
        //  echo $x ." ". $y ."<br>";
        // echo "$x $y". "<br>";
        
        // echo substr($x,1, 4)."<br>";
        // echo substr($x,1,4)."<br>";
        // echo substr($x,-5,4) ."<br>";




        // $x = "JOHN\"POGI\"DOE";
        // echo $x;

//         $a = -1;
//         $b = 1.0;
//         $c = "5";
//         echo PHP_INT_MAX."<br>";
//         echo PHP_INT_MIN ."<br>";
//           echo PHP_INT_SIZE ."<br>";
//         echo is_INT($a);

//   echo PHP_FLOAT_MAX."<br>";
//         echo PHP_FLOAT_MIN ."<br>";
//           echo PHP_FLOAT_DIG ."<br>";
//              echo PHP_FLOAT_EPSILON ."<br>";

//         echo is_float($b),"<br>";

//         echo is_numeric($a),"<br>";
//         echo is_numeric($b),"<br>";
//         echo is_numeric($c),"<br>";


    $a = "jayron";
    $b = 5;
    $c = 4.24;
    $d = (true);
    $e = [1,2,3,4,"3"];
    $f = new stdclass();
    $g = null;
    $h = fopen("php_practice.php", "r");

// //string casting 
//      $a = (String)$a;
//      $b =  (String)$b;
//      $c = (String) $c;
//      $d = (String) $d;
//      $e =  $e;
//      $f =  $f;
//      $g = (String) $g;
//      $h = (String) $h;



    //  //INT casting 
    //  $a = (int) $a;
    //  $b = (int)  $b;
    //  $c = (int)  $c;
    //  $d = (int)  $d;
    //  $e = (int)  $e;
    //  $f =   $f;
    //  $g = (int)  $g;
    //  $h = (int)  $h;


    //       //boolean casting 
    //  $a = (boolean) $a;
    //  $b = (boolean)  $b;
    //  $c = (boolean)  $c;
    //  $d = (boolean)  $d;
    //  $e = (boolean)  $e;
    //  $f = (boolean)  $f;
    //  $g = (boolean)  $g;
    // //  $h = (boolean)  $h;



    //   float casting 
    //  $a = (float) $a;
    //  $b = (float)  $b;
    //  $c = (float)  $c;
    //  $d = (float)  $d;
    //  $e = (float)  $e;
    //  $f = $f;
    //  $g = (float)  $g;
    //  $h = (float)  $h;
    

    

    //  // null casting 
     $a = (unset) $a;
     $b = (unset)  $b;
     $c = (unset)  $c;
     $d = (unset)  $d;
     $e = (unset)  $e;
     $f =  (unset)  $f;
     $g = (unset)  $g;
     $h = (unset)  $h;


    
       var_dump($a);
    echo"<br>";
    var_dump($b);
    echo"<br>";
    var_dump($c);
    echo"<br>";
    var_dump($d);
    echo"<br>";
    var_dump($e);
    echo"<br>";
    var_dump($f);
    echo"<br>";
    var_dump($g);
    echo"<br>";
    var_dump($h);
    echo"<br>";
    ?>

</body>
</html>


