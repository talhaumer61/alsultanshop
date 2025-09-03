<?php
echo'
<section class="breadcrumb__section breadcrumb__bg">
    <div class="container">
        <div class="row row-cols-1">
            <div class="col">
                <div class="breadcrumb__content text-center">
                    <h1 class="breadcrumb__content--title text-white mb-25">'.(ZONE ? moduleName(CONTROLER).' - '.moduleName(ZONE) : moduleName(CONTROLER)).'</h1>
                    <ul class="breadcrumb__content--menu d-flex justify-content-center">
                        <li class="breadcrumb__content--menu__items"><a class="text-white" href="'.SITE_URL.'home">Home</a></li>
                        <li class="breadcrumb__content--menu__items"><span class="text-white">'.moduleName(CONTROLER).'</span></li>
                        '.(ZONE ? '<li class="breadcrumb__content--menu__items"><span class="text-white">'.moduleName(ZONE).'</span></li>' : '').'
                        '.($_GET['href'] ? '<li class="breadcrumb__content--menu__items"><span class="text-white">'.moduleName($_GET['href']).'</span></li>' : '').'
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>';