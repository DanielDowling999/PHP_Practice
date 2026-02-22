<?php

class ShoppingCart{
    public $items =[];
    public function addItem(string $name, float $price, int $qty): void{
        
        $this->items[] = [
            "name" => $name,
            "price" => $price,
            "qty" => $qty,
        ];
    }
    public function getTotal(){
        $total = 0;
        foreach($this->items as $item) {
            $total += $item["price"]*$item["qty"];
        }
        return $total;
    }
    public function getItemCount(){
        $total = 0;
        foreach($this->items as $item){
            $total+=$item["qty"];
        }
        return $total;
    }

}
$myCart = new ShoppingCart();
$myCart->addItem("Cookie", 2.5, 3);
$myCart->addItem("Borger", 12, 12);
$myCart->addItem("Air Fryer", 150, 1);
$myCart->addItem("Cheese", 9.25, 24);
print_r($myCart->items);
echo($myCart->getTotal());
echo "\n";
print_r($myCart->getItemCount());
echo "\n";

?>