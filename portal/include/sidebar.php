<?php
echo'
<aside class="sidebar-wrapper" data-simplebar="true">
  <div class="sidebar-header">
    <div class="logo-icon">
      <img src="'.ADMIN_URL.'assets/images/logo-icon.png" class="logo-img" alt="">
    </div>
    <div class="sidebar-close">
      <span class="material-icons-outlined">close</span>
    </div>
  </div>
  <div class="sidebar-nav">
    <!--navigation-->
    <ul class="metismenu" id="sidenav">
      <li>
        <a href="index.php">  
          <div class="menu-title">Dashboard</div>
        </a>
      </li>
      <li>
        <a href="javascript:;" class="has-arrow">
          <div class="parent-icon"><i class="material-icons-outlined">shopping_bag</i>
          </div>
          <div class="menu-title">eCommerce</div>
        </a>
        <ul>
          <li><a href="category.php"><i class="material-icons-outlined">arrow_right</i>Category</a>
          </li>
          <li><a href="sub_category.php"><i class="material-icons-outlined">arrow_right</i>Sub Category</a>
          </li>
          <li><a href="product.php"><i class="material-icons-outlined">arrow_right</i>Product</a>
          </li>
          <li><a href="order.php"><i class="material-icons-outlined">arrow_right</i>Order</a>
          </li>
        </ul>     
      </li>      
      <li>
        <a href="blogs.php">
          <div class="parent-icon"><i class="material-icons-outlined">description</i>
          </div>
          <div class="menu-title">Blogs</div>
        </a>
      </li> 
      <li>
        <a href="slider.php">
          <div class="parent-icon"><i class="material-icons-outlined">description</i>
          </div>
          <div class="menu-title">Slider</div>
        </a>
      </li> 
      <li>
        <a href="review.php">
          <div class="parent-icon"><i class="material-icons-outlined">description</i>
          </div>
          <div class="menu-title">Reviews</div>
        </a>
      </li>
      <li>
        <a href="newsletter.php">
          <div class="parent-icon"><i class="material-icons-outlined">description</i>
          </div>
          <div class="menu-title">Newsletter</div>
        </a>
      </li>
      <li>
        <a href="policies.php">
          <div class="parent-icon"><i class="material-icons-outlined">description</i>
          </div>
          <div class="menu-title">Policies</div>
        </a>
      </li>
    </ul>
    <!--end navigation-->
  </div>
</aside>';