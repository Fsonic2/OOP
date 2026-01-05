
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="/home">Home</a> |
    <a href="/class">Class</a> |
    <a href="/about">About</a>

    <br/>
        <!-- variable declaration and object creation -->
    <?php
    class  Fruit{
        public $name;
        public $color;
        
        function set_name($name){
            $this->name = $name;
        }
        function get_name(){
          return $this->name; 
        } 
    }

    $apple = new Fruit();
    $banana = new  Fruit();
    $apple->set_name("Apple");
    $banana->set_name("Banana");

    echo $apple->get_name();
    echo "<br>";
    echo $banana->get_name();
?>
</body>
</html>