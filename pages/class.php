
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
</br>
    <?php

class Fruit {
    public $name;
    public $color;
    
    function set_name($name){
        $this->name = $name;
    }
    function get_name(){
      return $this->name; 
    }

    function set_color($color){
        $this->color = $color;
    }
    function get_color(){
      return $this->color;
}   
};
    $apple = new Fruit();
    $apple->set_name("Apple");
    $apple->set_color("Red");
    echo "Name: " . $apple->get_name();
    echo "<br>";
    echo "Color: " . $apple->get_color();

?>

</body>
</html>