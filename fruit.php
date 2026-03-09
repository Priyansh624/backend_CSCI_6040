<?php
class Fruit {
  public $name;
  public $color;
  public $weight;

  public function set_name($n) {
    $this->name = $n;
  }

  protected function set_color($color) {  
    $this->color = $color;
  }

  private function set_weight($weight) {
    $this->weight = $weight;
  }

  public function set_weight_wrapper($weight) {
    $this->set_weight($weight);
  }
}

class Mango extends Fruit {
  public function set_all($name, $color, $weight) {
    $this->set_name($name);
    $this->set_color($color);        
    $this->set_weight_wrapper($weight); 
  }
}

$mango = new Mango();
$mango->set_all("Mango", "Yellow", 300);

echo "ok";
?>
