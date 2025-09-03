<?php
$policiesArray = get_policies();
if (!empty($policiesArray)) {
    echo '
    <!-- Start shipping section -->
    <section class="shipping__section2 shipping__style3 section--padding">
        <div class="container">
            <div class="shipping__section2--inner shipping__style3--inner d-flex justify-content-between">';
                foreach ($policiesArray as $values) {
                    echo '
                    <a href="'.SITE_URL.'policies/'.$values['href'].'">
                        <div class="shipping__items2 d-flex align-items-center">
                            <div class="shipping__items2--icon">
                                <img src="'.SITE_URL.'assets/img/other/'.$values['icon'].'" alt="">
                            </div>
                            <div class="shipping__items2--content">
                                <h2 class="shipping__items2--content__title h3">'.$values['title'].'</h2>
                                <p class="shipping__items2--content__desc">'.$values['sub_title'].'</p>
                            </div>
                        </div>
                    </a>
                    ';
                }
                echo'
            </div>
        </div>
    </section>
    <!-- End shipping section -->';
}
?>