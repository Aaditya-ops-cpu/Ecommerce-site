<?php
$products = [["SNo","items","price(Rs.)","image","URL"],[1,"Milton-bottle",100,'<img src = "images/milton.png">','<a href = "https://www.amazon.in/Milton-Thermosteel-Deluxe-1000-Bottle-Vacuum/dp/B00JDACK3S/ref=asc_df_B00JDACK3S?mcid=1a1c93b7610333bd90e559335d9ffd2f&tag=googleshopdes-21&linkCode=df0&hvadid=710147186060&hvpos=&hvnetw=g&hvrand=6543864677061617603&hvpone=&hvptwo=&hvqmt=&hvdev=c&hvdvcmdl=&hvlocint=&hvlocphy=9061744&hvtargid=pla-309497977602&gad_source=1&th=1">Bottle</a>' ],[2,"Safari Bag",50,'<img src = "images/bag.png">','<a href ="https://www.amazon.in/Safari-Laptop-Backpack-Raincover-college/dp/B097JJ2CK6/ref=asc_df_B097JJ2CK6?mcid=919034fe99cf3303b93393ae4ef480a0&tag=googleshopdes-21&linkCode=df0&hvadid=710030759664&hvpos=&hvnetw=g&hvrand=14230896415216867879&hvpone=&hvptwo=&hvqmt=&hvdev=c&hvdvcmdl=&hvlocint=&hvlocphy=9061744&hvtargid=pla-2194502213409&gad_source=1&th=1">Bag</a>'],
[3,"Nike shoes",75,'<img src = "images/nikeshoes.png">','<a href = "https://www.nike.com/in/t/air-max-plus-shoes-04K813">shoes</a>']];
echo "<div class = 'a3'>";
for($i=0;$i<count($products);$i++){
    echo "<div class = 'a2'>";
    for($j=0;$j<count($products[$i]);$j++){
        echo "<div class = 'a1'>";
        echo $products[$i][$j];
        echo "</div>";
    }
    echo "</div>";
}
echo "</div>";
?>
<style>
    .a2{
        border: solid 1px;
        display:flex;
        justify-content: center;
        margin:8px;
    }
    .a1{
        margin:8px;
    }
</style>