<?php
require_once 'breadcrumb.php';
if(!empty(ZONE)){    
    require_once 'blogs/detail.php';
} else {
    require_once 'blogs/list.php';
}