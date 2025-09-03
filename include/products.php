<?php
require_once 'breadcrumb.php';
if(!empty(ZONE)){    
    require_once 'products/detail.php';
    require_once 'home/products_2.php';
    require_once 'home/shipping.php';
} else {
    echo'
    <section class="shop__section section--padding">
        <div class="container-fluid">
            <div class="row">';
                require_once 'products/list.php';
                require_once 'products/filterbar.php';
                echo'
            </div>
        </div>
    </section>';
}