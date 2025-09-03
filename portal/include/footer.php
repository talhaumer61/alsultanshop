<?php
echo'
</div>
    </main>
    <div class="overlay btn-toggle"></div>
                <div class="modal fade p-2" id="show_modal">
                </div>
    </div>
    <footer class="page-footer">
        <p class="mb-0">'.COPY_RIGHTS_ORG.' <a href="'.COPY_RIGHTS_URL.'" target="_blank">'.COPY_RIGHTS.'</a></p>
    </footer>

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

        function showAjaxModalZoom(url) {
            $.ajax( {
                url: url,
                success: function ( response ) {
                    jQuery( \'#show_modal\' ).html( response );
                    $("#show_modal").modal("show");
                }
            } );
        }
    </script>




    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!--bootstrap js-->
    <script src="'.ADMIN_URL.'assets/js/bootstrap.bundle.min.js"></script>
    <!--plugins-->
    <script src="'.ADMIN_URL.'assets/js/jquery.min.js"></script>
    
    <!--notification js -->
	<script src="'.ADMIN_URL.'assets/plugins/notifications/js/lobibox.min.js"></script>
	<script src="'.ADMIN_URL.'assets/plugins/notifications/js/notifications.min.js"></script>
	<script src="'.ADMIN_URL.'assets/plugins/notifications/js/notification-custom-script.js"></script>
    
    <!--plugins-->
    <script src="'.ADMIN_URL.'assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
    <script src="'.ADMIN_URL.'assets/plugins/metismenu/metisMenu.min.js"></script>
    <script src="'.ADMIN_URL.'assets/plugins/apexchart/apexcharts.min.js"></script>
    <script src="'.ADMIN_URL.'assets/plugins/simplebar/js/simplebar.min.js"></script>
    <script src="'.ADMIN_URL.'assets/plugins/peity/jquery.peity.min.js"></script>
    <script>$(".data-attributes span").peity("donut")</script>
    <script src="'.ADMIN_URL.'assets/js/main.js"></script>
    <script src="'.ADMIN_URL.'assets/js/dashboard1.js"></script>
    <script>new PerfectScrollbar(".user-list")</script>
</body>
</html>';