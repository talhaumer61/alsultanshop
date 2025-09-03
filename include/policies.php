<?php
require_once 'breadcrumb.php';
if(!empty(ZONE)){
    $condition = array ( 
                         'select'       =>  'type, description'
                        ,'where' 	    =>  array( 
                                                     'is_deleted'   => 0
                                                    ,'status'       => 1
                                                    ,'href'         => cleanvars(ZONE)
                                                )
                        ,'return_type'  =>  'single' 
                    );
    $row = $dblms->getRows(POLICIES, $condition);
    if ($row) {
        $policy = get_policies($row['type']);
        echo'
        <section class="contact__section section--padding">
            <div class="container">
                <div class="section__heading text-center mb-40">
                    <h2 class="section__heading--maintitle">Our '.$policy['title'].'</h2>
                </div>
                <div class="main__contact--area position__relative">
                    <p>'.html_entity_decode(html_entity_decode($row['description'])).'</p>
                </div>
            </div>
        </section>';
    } else {        
        header("Location: ".SITE_URL."home");
    }
} else {
    header("Location: ".SITE_URL."home");
}