<?php

if(isset($_POST['email_add'])){//News letter
   $query = $dblms->querylms('SELECT email FROM  '.NEWSLETTER.' WHERE email = "'.$_POST['email'].'"');
    if(mysqli_num_rows($query) > 0){
        sessionMsg("error","Already Subcribed!","error");
        header("Location: " . $_SERVER['PHP_SELF']);
    }else{
        $array = array(

            'email'        => cleanvars($_POST['email'])
            ,'date_added'  => date('Y-m-d G:i:s')
        );
        $dblms->insert(NEWSLETTER, $array);
        sessionMsg("success","Subcribed Successfully!","success");
        header("Location: " . $_SERVER['PHP_SELF']);
    }
}


$sqlSubCat = $dblms->querylms('SELECT subcat_title, subcat_href 
                            FROM '.SUBCATEGORY.'
                            WHERE subcat_status = 1
                            AND is_deleted      = 0
                            ORDER BY RAND() LIMIT 6
                        ');

$sqlPro = $dblms->querylms('SELECT p.pdt_id, p.pdt_title, p.pdt_href, ph.photo 
                            FROM '.PRODUCT.' p
                            LEFT JOIN '.PHOTO.' ph ON ph.id_pdt = p.pdt_id AND ph.photo_status = 1 AND ph.is_deleted = 0
                            WHERE p.pdt_status  = 1
                            AND p.is_deleted    = 0
                            GROUP BY p.pdt_id
                            ORDER BY RAND()
                            LIMIT 6
                    ');
echo'
<footer class="footer__section bg__black">
    <div class="container-fluid">
        <div class="main__footer d-flex justify-content-between">
            <div class="footer__widget footer__widget--width">
                <h2 class="footer__widget--title text-ofwhite h3">About Us 
                    <button class="footer__widget--button" aria-label="footer widget button">
                        <svg class="footer__widget--title__arrowdown--icon" xmlns="http://www.w3.org/2000/svg" width="12.355" height="8.394" viewBox="0 0 10.355 6.394">
                            <path  d="M15.138,8.59l-3.961,3.952L7.217,8.59,6,9.807l5.178,5.178,5.178-5.178Z" transform="translate(-6 -8.59)" fill="currentColor"></path>
                        </svg>
                    </button>
                </h2>
                <div class="footer__widget--inner">
                    <p class="footer__widget--desc text-ofwhite mb-20">Alsultan Essentials offers high-quality leather products <br> and stationery for all your personal and professional needs</p>
                    <div class="footer__social">
                        <h3 class="social__title text-ofwhite h4 mb-15">Follow Us</h3>
                        <ul class="social__shear d-flex">
                            <li class="social__shear--list">
                                <a class="social__shear--list__icon" target="_blank" href="'.SITE_WHATSAPP.'">
                                    <span class="fab fa-whatsapp"></span>
                                </a>
                            </li>
                            <li class="social__shear--list">
                                <a class="social__shear--list__icon" target="_blank" href="'.SITE_FACEBOOK.'">
                                    <span class="fab fa-facebook-f"></span>
                                </a>
                            </li>
                            <li class="social__shear--list">
                                <a class="social__shear--list__icon" target="_blank" href="'.SITE_TWITTER.'">
                                    <span class="fab fa-twitter"></span>
                                </a>
                            </li>
                            <li class="social__shear--list">
                                <a class="social__shear--list__icon" target="_blank" href="'.SITE_INSTAGRAM.'">                                
                                    <span class="fab fa-instagram"></span>
                                </a>
                            </li>
                            <li class="social__shear--list">
                                <a class="social__shear--list__icon" target="_blank" href="'.SITE_YOUTUBE.'">
                                    <span class="fab fa-youtube"></span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="footer__widget--menu__wrapper d-flex footer__widget--width">
                <div class="footer__widget">
                    <h2 class="footer__widget--title text-ofwhite h3">Quick Links
                        <button class="footer__widget--button" aria-label="footer widget button">
                            <svg class="footer__widget--title__arrowdown--icon" xmlns="http://www.w3.org/2000/svg" width="12.355" height="8.394" viewBox="0 0 10.355 6.394">
                                <path  d="M15.138,8.59l-3.961,3.952L7.217,8.59,6,9.807l5.178,5.178,5.178-5.178Z" transform="translate(-6 -8.59)" fill="currentColor"></path>
                            </svg>
                        </button>
                    </h2>
                    <ul class="footer__widget--menu footer__widget--inner">
                        <li class="footer__widget--menu__list"><a class="footer__widget--menu__text" href="'.SITE_URL.'about">About Us</a></li>
                        <li class="footer__widget--menu__list"><a class="footer__widget--menu__text" href="'.SITE_URL.'blog">Blog</a></li>
                        <li class="footer__widget--menu__list"><a class="footer__widget--menu__text" href="'.SITE_URL.'contact">Contact Us</a></li>
                        <li class="footer__widget--menu__list"><a class="footer__widget--menu__text" href="'.SITE_URL.'categories">Shop</a></li>
                        <li class="footer__widget--menu__list"><a class="footer__widget--menu__text" href="'.SITE_URL.'cart">Cart</a></li>';
                        if(isset($_SESSION['login'])){
                            echo'
                            <li class="footer__widget--menu__list"><a class="footer__widget--menu__text" href="'.SITE_URL.'my-account">My Account</a></li>
                            <li class="footer__widget--menu__list"><a class="footer__widget--menu__text" href="'.SITE_URL.'wishlist">Wishlist</a></li>';
                        } else {                            
                            echo'
                            <li class="footer__widget--menu__list"><a class="footer__widget--menu__text" href="'.SITE_URL.'login">Login</a></li>
                            <li class="footer__widget--menu__list"><a class="footer__widget--menu__text" href="'.SITE_URL.'signup">Signup</a></li>';
                        }
                        echo'
                    </ul>
                </div>
                <div class="footer__widget">
                    <h2 class="footer__widget--title text-ofwhite h3">Policies & Terms
                        <button class="footer__widget--button" aria-label="footer widget button">
                            <svg class="footer__widget--title__arrowdown--icon" xmlns="http://www.w3.org/2000/svg" width="12.355" height="8.394" viewBox="0 0 10.355 6.394">
                                <path  d="M15.138,8.59l-3.961,3.952L7.217,8.59,6,9.807l5.178,5.178,5.178-5.178Z" transform="translate(-6 -8.59)" fill="currentColor"></path>
                            </svg>
                        </button>
                    </h2>
                    <ul class="footer__widget--menu footer__widget--inner">'; 
                        $policiesArray = get_policies();
                        if (!empty($policiesArray)) {
                            foreach ($policiesArray as $values) {
                                echo'<li class="footer__widget--menu__list"><a class="footer__widget--menu__text" href="'.SITE_URL.'policies/'.$values['href'].'">'.$values['title'].'</a></li>';
                            }
                        }
                        echo'
                    </ul>
                </div>
            </div>
            <div class="footer__widget footer__widget--width">
                <h2 class="footer__widget--title text-ofwhite h3">Top Searches 
                    <button class="footer__widget--button" aria-label="footer widget button">
                        <svg class="footer__widget--title__arrowdown--icon" xmlns="http://www.w3.org/2000/svg" width="12.355" height="8.394" viewBox="0 0 10.355 6.394">
                            <path  d="M15.138,8.59l-3.961,3.952L7.217,8.59,6,9.807l5.178,5.178,5.178-5.178Z" transform="translate(-6 -8.59)" fill="currentColor"></path>
                        </svg>
                    </button>
                </h2>
                <div class="footer__instagram footer__widget--inner">
                    <div class="footer__instagram--list d-flex">';
                        $i=0;
                        while($valPro = mysqli_fetch_array($sqlPro)){
                            $i++;
                            $pdt_photo  = ADMIN_URL.'uploads/images/default_product.png';
                            $file_url   = ADMIN_URL.'uploads/images/products/'.$valPro['photo'];
                            if(!empty($valPro['photo']) && check_file_exists($file_url)){
                                $pdt_photo = $file_url;
                            }
                            echo'
                            <div class="instagram__thumbnail">
                                <a class="instagram__thumbnail--img" target="_blank" href="'.SITE_URL.'products/'.$valPro['pdt_href'].'">
                                    <img src="'.$pdt_photo.'">
                                </a>
                            </div>';
                            if($i%3 == 0){
                                echo'</div><div class="footer__instagram--list d-flex">';
                            }
                        }
                        echo'
                    </div>
                </div>
            </div>
            <div class="footer__widget footer__widget--width">
                <h2 class="footer__widget--title text-ofwhite h3">Newsletter 
                    <button class="footer__widget--button" aria-label="footer widget button">
                        <svg class="footer__widget--title__arrowdown--icon" xmlns="http://www.w3.org/2000/svg" width="12.355" height="8.394" viewBox="0 0 10.355 6.394">
                            <path  d="M15.138,8.59l-3.961,3.952L7.217,8.59,6,9.807l5.178,5.178,5.178-5.178Z" transform="translate(-6 -8.59)" fill="currentColor"></path>
                        </svg>
                    </button>
                </h2>
                <div class="footer__widget--inner">
                    <p class="footer__widget--desc text-ofwhite m-0">Fill their seed open meat. Sea you <br> great Saw image stl</p> 
                    <div class="newsletter__subscribe">
                        <form class="newsletter__subscribe--form" method="post">
                            <label>
                                <input class="newsletter__subscribe--input" placeholder="Email Address" type="email" name="email">
                            </label>
                            <button class="newsletter__subscribe--button"  name="email_add">Subscribe</button>
                        </form>   
                    </div> 
                </div> 
            </div>
        </div>
        <div class="footer__bottom text-center justify-content-between align-items-center">
            <p class="copyright__content text-ofwhite m-0">All rights reserved: <a href="'.COPY_RIGHTS_URL.'">'.COPY_RIGHTS.'</a></p>
        </div>
    </div>
</footer>
';



