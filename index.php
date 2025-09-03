<?php
include "dbsetting/vars_config.php";
include "dbsetting/classdbconection.php";
include "functions/functions.php";
include "functions/login_func.php";
$dblms = new dblms();

$indexMenu = [
     'home'             =>  'home'
    ,'about'            =>  'about'
    ,'contact'          =>  'contact'
    ,'blogs'            =>  'blogs'
    ,'categories'       =>  'categories'
    ,'sub-categories'   =>  'sub_categories'
    ,'products'         =>  'products'
    ,'wishlist'         =>  'wishlist'
    ,'checkout'         =>  'checkout'
    ,'cart'             =>  'cart'
    ,'login'            =>  'login'
    ,'signup'           =>  'signup'
    ,'orderitems'       =>  'orderitems'
    ,'my-account'       =>  'my_account'
    ,'profile'          =>  'profile'
    ,'edit_profile'     =>  'edit_profile'
    ,'password'         =>  'password'
    ,'policies'         =>  'policies'
    ,'forgot-password'  =>  'forgot_password'
    ,'reset-password'   =>  'reset_password'
    ,'what-is-a-bi-fold-wallet'   =>  'what-is-a-bi-fold-wallet'
    ,'what-are-the-different-types-of-ladies-purses'     =>  'what-are-the-different-types-of-ladies-purses'
    ,'why-high-quality-office-stationery-matters-for-productivity' =>  'why-high-quality-office-stationery-matters-for-productivity'
];

$page_meta = [
    'home' => [
        'title' => 'Alsultan Shop Pakistan – Premium Wallets, Ladies’ Suits & Accessories',
        'desc' => 'Shop stylish leather wallets, elegant ladies’ suits, and quality accessories at Alsultan Shop Pakistan. Explore timeless designs, top craftsmanship, and fast Pakistan-wide delivery.'
    ],
    'about' => [
        'title' => 'About Us – Premium Fashion & Accessories | Alsultan Shop Pakistan',
        'desc' => 'Learn more about Alsultan Shop Pakistan – your trusted source for premium wallets, ladies’ suits, and stylish accessories. We focus on quality, craftsmanship, and delivering timeless fashion with care.'
    ],
    'contact' => [
        'title' => 'Contact Us – Get in Touch with Alsultan Shop Pakistan Today',
        'desc' => 'Have questions or need support? Contact Alsultan Shop for assistance with orders, products, or general inquiries. Fast replies and helpful customer care.'
    ],
    'blog' => [
        'title' => 'Blog | Alsultan Shop Pakistan',
        'desc' => 'Read our latest articles on fashion trends, product guides, and lifestyle tips. Stay up-to-date with our news and stories.'
    ],
    'categories' => [
        'title' => 'Browse All Product Categories | Alsultan Online Store',
        'desc' => 'Explore a wide range of product categories including wallets, suits, and accessories. Find everything you need in one place with fast Pakistan-wide delivery.'
    ],
    'sub-categories' => [
        'title' => 'Sub-Categories | Alsultan Shop Pakistan',
        'desc' => 'Browse specific sub-categories to find exactly what you\'re looking for. Filter your search by product type, brand, and more.'
    ],
    'products' => [
        'title' => 'Shop All Products Online – Al Sultan Shop Pakistan',
        'desc' => 'Explore a wide range of products at Al Sultan Shop. From wallets to wearables and stationery, find premium quality at the best prices across categories.'
    ],
    'wishlist' => [
        'title' => 'My Wishlist | Alsultan Shop Pakistan',
        'desc' => 'Save your favorite products to your personal wishlist. Keep track of items you love for later.'
    ],
    'checkout' => [
        'title' => 'Secure Online Checkout – Fast & Easy | Alsultan Pakistan',
        'desc' => 'Complete your purchase securely through Alsultan fast and user-friendly checkout. Enjoy smooth transactions and encrypted payment options across the Pakistan.'
    ],
    'cart' => [
        'title' => 'View Your Shopping Cart | Alsultan Online Store Pakistan',
        'desc' => 'Check your selected items and make changes to your order before checking out. Alsultan ensures a quick, clear, and easy shopping experience for all.'
    ],
    'login' => [
        'title' => 'Login to Your Account | Alsultan Online Shop Pakistan',
        'desc' => 'Access your Alsultan account to track orders, manage personal details, and view past purchases. Quick login with secure, private access every time.'
    ],
    'signup' => [
        'title' => 'Create Account – Join Alsultan Shop Pakistan Today',
        'desc' => 'Sign up for an account to enjoy faster checkout, order tracking, and exclusive offers. Join the Alsultan family and shop with ease.'
    ],
    'orderitems' => [
        'title' => 'Order Details | Alsultan Shop Pakistan',
        'desc' => 'View the details of your recent order, including items purchased, payment information, and shipping status.'
    ],
    'my-account' => [
        'title' => 'My Account | Alsultan Shop Pakistan',
        'desc' => 'Manage your personal details, order history, and saved addresses from your account dashboard.'
    ],
    'profile' => [
        'title' => 'My Profile | Alsultan Shop Pakistan',
        'desc' => 'Update your profile information and manage your contact details.'
    ],
    'edit_profile' => [
        'title' => 'Edit Profile | Alsultan Shop Pakistan',
        'desc' => 'Update your personal information to ensure accurate and smooth order processing.'
    ],
    'password' => [
        'title' => 'Change Password | Alsultan Shop Pakistan',
        'desc' => 'Update your account password to maintain security. Choose a strong, unique password.'
    ],
    'policies' => [
        'shipping-policy' => [
            'title' => 'Shipping Policy – Delivery Details | Alsultan Shop Pakistan',
            'desc' => 'Learn about our shipping process, delivery times, and policies. Alsultan Shop Pakistan ensures safe, fast, and reliable shipping across the Pakistan. Shop with confidence.'
        ],
        'terms-of-service' => [
            'title' => 'Terms of Service | Alsultan Online Store Pakistan',
            'desc' => 'Read Alsultan Shop’s official terms of service. Understand your rights, responsibilities, returns, and policies before purchasing from our online store.'
        ],
        'privacy-policy' => [
            'title' => 'Privacy Policy | Alsultan Pakistan – Your Info Is Safe',
            'desc' => 'Read Alsultan’s detailed privacy policy to understand how your personal data is collected, used, and protected with complete transparency and care.'
        ],
        'refund-and-exchange-policy' => [
            'title' => 'Refund & Exchange Policy | Easy Returns – Alsultan Pakistan',
            'desc' => 'Review Alsultan’s refund and exchange policy to understand how we handle returns, replacements, and customer satisfaction. Transparent and customer-focused service.'
        ]
    ],
    'forgot-password' => [
        'title' => 'Reset Your Password – Al Sultan Online Store Pakistan',
        'desc' => 'Forgot your password? Reset quickly and securely with Al Sultan Shop. Regain access to your Al Sultan Pakistan account and continue shopping your favorites.'
    ],
    'reset-password' => [
        'title' => 'Reset Password | Al Sultan Online Store Pakistan',
        'desc' => 'Create a new password for your account using the provided link or code.'
    ],
    'what-is-a-bi-fold-wallet' => [
        'title' => 'What is a Bi-Fold Wallet? | Al Sultan Online Store Pakistan',
        'desc' => 'Learn about the classic bi-fold wallet design, its features, and why it is a popular choice for carrying essentials.'
    ],
    'what-are-the-different-types-of-ladies-purses' => [
        'title' => 'Types of Ladies Purses | Al Sultan Online Store Pakistan',
        'desc' => 'Discover the different styles and types of ladies\' purses, from clutches and totes to satchels and hobos.'
    ],
    'why-high-quality-office-stationery-matters-for-productivity' => [
        'title' => 'Quality Office Stationery and Productivity | Al Sultan Online Store Pakistan',
        'desc' => 'Explore how high-quality office stationery can improve your focus, organization, and overall productivity.'
    ],
];


if(CONTROLER == 'products' && !empty(ZONE)){
    $condition = array ( 
                     'select'       =>  'meta_title, meta_desc'                                        
                    ,'where' 	    =>  array( 
                                                 'is_deleted'     => 0
                                                ,'pdt_status'     => 1
                                                ,'pdt_href'       => ZONE
                                            )
                    ,'return_type'  =>  'single' 
                   );
    $METADATA = $dblms->getRows(PRODUCT, $condition);
}

if(CONTROLER == 'blogs' && !empty(ZONE)){
    $condition = array ( 
                     'select'       =>  'meta_title, meta_desc'                                        
                    ,'where' 	    =>  array( 
                                                 'is_deleted'     => 0
                                                ,'blog_status'     => 1
                                                ,'blog_href'       => ZONE
                                            )
                    ,'return_type'  =>  'single' 
                   );
    $METADATA = $dblms->getRows(BLOGS, $condition);
}

if (array_key_exists(CONTROLER, $indexMenu)) {
    include 'include/header.php';    
    include 'include/'.$indexMenu[CONTROLER].'.php';
    include 'include/footer.php';
} else if (CONTROLER == 'logout') {
    logout();
} else if (CONTROLER == 'admin' || CONTROLER == 'portal') {
    header("Location: ".ADMIN_URL."index.php");
} else {
    header("Location: ".SITE_URL."home");
}