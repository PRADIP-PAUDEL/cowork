<?php
function getTotalPrice($price, $qty) {
    echo $price * $qty; // ❌ logic + output mixed
}

getTotalPrice(100, 2);
