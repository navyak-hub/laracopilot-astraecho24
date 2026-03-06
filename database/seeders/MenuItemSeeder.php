<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MenuItem;

class MenuItemSeeder extends Seeder
{
    public function run()
    {
        $items = [
            // Breakfast
            ['name'=>'Masala Dosa','description'=>'Crispy dosa with spiced potato filling, served with sambar and chutney','price'=>40,'category'=>'breakfast','is_veg'=>true,'preparation_time'=>8,'calories'=>290],
            ['name'=>'Plain Paratha','description'=>'Soft whole wheat paratha served with pickle and curd','price'=>25,'category'=>'breakfast','is_veg'=>true,'preparation_time'=>6,'calories'=>220],
            ['name'=>'Poha','description'=>'Flattened rice with onions, peanuts and spices','price'=>20,'category'=>'breakfast','is_veg'=>true,'preparation_time'=>5,'calories'=>180],
            ['name'=>'Idli Sambar (3 pcs)','description'=>'Steamed rice cakes served with hot sambar and coconut chutney','price'=>30,'category'=>'breakfast','is_veg'=>true,'preparation_time'=>5,'calories'=>210],
            ['name'=>'Bread Omelette','description'=>'Fluffy egg omelette with toasted bread slices','price'=>35,'category'=>'breakfast','is_veg'=>false,'preparation_time'=>7,'calories'=>320],
            // Lunch
            ['name'=>'Veg Thali','description'=>'Complete meal with 2 sabzi, dal, rice, roti, salad and papad','price'=>80,'category'=>'lunch','is_veg'=>true,'preparation_time'=>10,'calories'=>650],
            ['name'=>'Chicken Biryani','description'=>'Aromatic basmati rice with tender chicken pieces and whole spices','price'=>110,'category'=>'lunch','is_veg'=>false,'preparation_time'=>15,'calories'=>580],
            ['name'=>'Rajma Chawal','description'=>'Kidney beans curry with steamed basmati rice','price'=>60,'category'=>'lunch','is_veg'=>true,'preparation_time'=>10,'calories'=>480],
            ['name'=>'Paneer Butter Masala + Roti','description'=>'Rich creamy paneer gravy served with 2 butter rotis','price'=>90,'category'=>'lunch','is_veg'=>true,'preparation_time'=>12,'calories'=>520],
            ['name'=>'Egg Fried Rice','description'=>'Wok-tossed fried rice with eggs and vegetables','price'=>70,'category'=>'lunch','is_veg'=>false,'preparation_time'=>10,'calories'=>430],
            ['name'=>'Dal Fry + Rice','description'=>'Tempered lentil curry with steamed rice','price'=>55,'category'=>'lunch','is_veg'=>true,'preparation_time'=>8,'calories'=>400],
            // Snacks
            ['name'=>'Samosa (2 pcs)','description'=>'Crispy pastry filled with spiced potatoes and peas','price'=>15,'category'=>'snacks','is_veg'=>true,'preparation_time'=>3,'calories'=>160],
            ['name'=>'Veg Sandwich','description'=>'Toasted sandwich with fresh vegetables and green chutney','price'=>30,'category'=>'snacks','is_veg'=>true,'preparation_time'=>5,'calories'=>240],
            ['name'=>'French Fries','description'=>'Golden crispy fries seasoned with chaat masala','price'=>40,'category'=>'snacks','is_veg'=>true,'preparation_time'=>8,'calories'=>300],
            ['name'=>'Pav Bhaji','description'=>'Spiced mixed vegetable mash served with buttered pav','price'=>45,'category'=>'snacks','is_veg'=>true,'preparation_time'=>8,'calories'=>380],
            ['name'=>'Chicken Roll','description'=>'Crispy chicken wrapped in soft paratha with onions and sauces','price'=>60,'category'=>'snacks','is_veg'=>false,'preparation_time'=>10,'calories'=>420],
            // Beverages
            ['name'=>'Masala Chai','description'=>'Freshly brewed spiced Indian tea with milk','price'=>10,'category'=>'beverages','is_veg'=>true,'preparation_time'=>3,'calories'=>60],
            ['name'=>'Cold Coffee','description'=>'Chilled blended coffee with ice cream and milk','price'=>45,'category'=>'beverages','is_veg'=>true,'preparation_time'=>5,'calories'=>180],
            ['name'=>'Fresh Lime Soda','description'=>'Refreshing lime juice with soda and mint','price'=>25,'category'=>'beverages','is_veg'=>true,'preparation_time'=>3,'calories'=>40],
            ['name'=>'Mango Lassi','description'=>'Creamy mango blended yogurt drink','price'=>35,'category'=>'beverages','is_veg'=>true,'preparation_time'=>4,'calories'=>220],
            ['name'=>'Buttermilk','description'=>'Chilled spiced buttermilk with curry leaves','price'=>15,'category'=>'beverages','is_veg'=>true,'preparation_time'=>2,'calories'=>50],
        ];

        foreach ($items as $item) {
            MenuItem::create(array_merge($item, ['is_available' => true]));
        }
    }
}