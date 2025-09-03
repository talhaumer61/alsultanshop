<?php
echo'</main>';
require_once 'footer-section.php'; 
echo'
    <script>
        function confirm_modal( delete_url ) {
            swal( {
                title: "Are you sure?",
                text: "Are you sure that you want to delete this information?",
                type: "warning",
                showCancelButton: true,
                showLoaderOnConfirm: true,
                closeOnConfirm: false,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel",
                cancelButtonColor: "#f5f7fa",
                confirmButtonColor: "#ed5e5e"
            }, function () {
                $.ajax( {
                    url: delete_url,
                    type: "POST"
                } )
                .done( function ( data ) {
                    swal( {
                        title: "Deleted",
                        text: "Information has been successfully deleted",
                        type: "success"
                    }, function () {
                        location.reload();
                    } );
                } )
                .error( function ( data ) {
                    swal( "Oops", "We couldn\'t\ connect to the server!", "error" );
                } );
            } );
        }
    </script>    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Scroll top bar -->
    <button id="scroll__top"><svg xmlns="http://www.w3.org/2000/svg" class="ionicon" viewBox="0 0 512 512"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="48" d="M112 244l144-144 144 144M256 120v292"/></svg></button>

    <!-- All Script JS Plugins here  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    
    <script src="'.SITE_URL.'assets/js/vendor/popper.js" defer="defer"></script>
    <script src="'.SITE_URL.'assets/js/vendor/bootstrap.min.js" defer="defer"></script>
    <script src="'.SITE_URL.'assets/js/plugins/swiper-bundle.min.js"></script>
    <script src="'.SITE_URL.'assets/js/plugins/glightbox.min.js"></script>
    <script src="'.SITE_URL.'assets/js/plugins/jquery.exzoom.js"></script>
    <!-- Customscript js -->
    <script src="'.SITE_URL.'assets/js/script.js"></script> 
</body>
</html>';
?>
<script>
    $(document).ready(function(){
        $(document).on('click', '.cart_btn', function(){
           var btn = $(this);

           $('.add__to--cart__text').removeAttr('style');
        
            var productId = $(this).data('id');  // Get the product ID from data-id attribute
            var isInCart = $(this).find('span').text().includes('Remove');  

            if (isInCart) {
                // Change to Add to cart
                $('a[data-id="' + productId + '"] .add__to--cart__text').html('<i class="fas fa-shopping-cart"></i> + Add to cart');
                $('a[data-id="' + productId + '"]').removeAttr('style');
            } else {
                // Change to Remove from cart
                $('a[data-id="' + productId + '"]').css({'background-color': '#f7911e', 'color': 'white', 'border-radius': '5px'});
                $('a[data-id="' + productId + '"] .add__to--cart__text').html('<i class="fas fa-shopping-cart"></i> - Remove');
                $('a[data-id="' + productId + '"] .add__to--cart__text').css({'color': 'white', 'border-radius': '5px'});
            }

            
                var product_id = $(this).closest('.product__items').find('.pdt_id').val();
                var product_qty = $(this).closest('.product__items').find('.pdt_qty').val();


                $.ajax({
                    url:"<?php echo SITE_URL; ?>include/ajax/get_AddInCart.php",
                    type:"POST",
                    data:{
                        product_id : product_id,
                        product_qty: product_qty
                        
                    },
                    
                    success: function(data){
                        
                        var response = JSON.parse(data);
                        var check = response.key;
                        
                        console.log(check);
                        if(check){

                            showToast('Success', 'Item added to your cart!', 'success');
                            // Increment the cart 
                            var countval = parseFloat($('#itemscount1').text());
                            var increment  = count(countval);
                            $('#itemscount1 , #itemscount2').text(increment);

                        }else{

                            showToast('Success', 'Item remove from your cart!', 'danger');                            
                            // Decrement the cart 
                            var countval = parseFloat($('#itemscount1').text());
                            var increment  = decount(countval);
                            $('#itemscount1 , #itemscount2').text(increment);
                        }
                    },
            });   
        });

        
        $(document).on('click', '.addwishlist', function(){

            var $this = $(this);

            var product_id = $this.closest('.product__items').find('.pdt_id').val();
            var heart_icon = $this.closest('.product__items').find('.fa-heart');
        
            $.ajax({
                url:'<?php echo SITE_URL; ?>include/ajax/wishlist_ajax.php',
                type:'POST',
                data:{product_id : product_id},
                success: function(response){
                    var res = JSON.parse(response);
                    var check = res.key;
                    if(check){
                         showToast('Success', 'Item added to your WishList!', 'success');
                        $this.css({
                            'background-color': '#ee2761',
                            'border-radius': '5px'
                        });
                        heart_icon.css('color', 'white');

                        // Increment the wishlist 
                        var countval = parseFloat($('#witemscount1').text());
                        var increment  = count(countval);
                        $('#witemscount1 , #witemscount2').text(increment);

                    }else{
                        showToast('Success', 'Item remove from your WishList!', 'danger');
                        $this.css('background-color', 'white');
                        heart_icon.css('color', '#606060');

                        // decrement the wishlist
                        var countval = parseFloat($('#witemscount1').text());
                        var increment  = decount(countval);
                        $('#witemscount1 , #witemscount2').text(increment); 
                    }
                }
            });
        });

        $(document).on('click', '.showMsg', function(){
            showToast('Success', 'Please Logged In!', 'danger');
        });
        
    });
    
    let c = 0;
        
    function count(countval){
        countval++;
        return countval;
    }

    function decount(countval){
        if(countval > 0){
            countval--;
            return countval;
        }else{
            return 0;
        }
    }

    function showToast(title, message, status) {
        toastr.options = {
            positionClass: 'toast-top-right',
            timeOut: 3000,
            closeButton: true,
            progressBar: true
        };

        if (status === 'danger') {
            toastr.error(message, title);
        } else if (status === 'success') {
            toastr.success(message, title);
        } else {
            console.error('Invalid toast status:', status);
        }
       
    }
    $("#exzoom").exzoom({
        autoPlay: true,
        autoPlayTimeout: 3000
    });

    // suggestion box
    function fetchSuggestions(searchWord) {
        const suggestionBox = document.getElementById('suggestion-box');

        // Clear the suggestion box if the input is empty
        if (searchWord.trim() === '') {
            suggestionBox.style.display = 'none';
            suggestionBox.innerHTML = '';
            return;
        }

        fetch('<?php echo SITE_URL."include/ajax/search_products_ajax.php"; ?>',{
            method: 'POST',
            headers: {
                'Content-Type' : 'application/json'
            },
            body: JSON.stringify({

                searchWord  :  searchWord
    
            })
        })
        .then(response => response.json())
        .then(data => {                
  
            if (data.status === 'success') {
                console.log(Array.isArray(data.products));
                if (data.products) {
                    let suggestions = '';
                    data.products.forEach(product => {
                        suggestions += `<div style="padding: 8px; cursor: pointer;">
                                            <a href="products/${product.pdt_href}" style="text-decoration: none; color: inherit;">
                                                ${product.pdt_title}
                                            </a>
                                        </div>`;
                    });
                    suggestionBox.innerHTML = suggestions;
                    suggestionBox.style.display = 'block';  
                } else {
                    suggestionBox.innerHTML = '<div style="padding: 8px;">No products found</div>';
                    suggestionBox.style.display = 'block';  
                }
            } else {
                suggestionBox.innerHTML = '<div style="padding: 8px;">No results found</div>';
                suggestionBox.style.display = 'block';  
            }
            
        })
    }
    
</script>