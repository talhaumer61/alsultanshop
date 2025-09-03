<?php
    unset($_SESSION['update']);
    header('Location: '.SITE_URL.'cart?order_id=' . $_GET['order_id'] . '&order_no=' . $_GET['order_no']);
