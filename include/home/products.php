<?php



echo'

    <!-- Start product section -->

    <section class="product__section section--padding" id="products-data" style="padding-top: 5rem !important">

    </section>

    <!-- End product section -->

';

?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>

    $(document).ready(function(){

        var defaultPage = 1;

        dataload(defaultPage);

        $(document).on('click', '.page-link', function(e){

            e.preventDefault();

            var page = $(this).attr("id");

            dataload(page);

        });



        function dataload(page){

            $.ajax({

                    url:"<?php echo SITE_URL; ?>include/ajax/pagination_ajax.php",

                    type:"POST",

                    data:{page : page},

                    success: function(response){

                        $('#products-data').html(response);

                    }

            });          

        }  

    });

</script>