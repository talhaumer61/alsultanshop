<?php
if(isset($_SESSION['toast'])) {
    echo'
    <script>
        $(document).ready(function() {
            toastr.options = {
                positionClass: "toast-top-right",
                timeOut: 2000,
                closeButton: true,
                progressBar: true
            };          
            toastr.'.$_SESSION['toast']['status'].'("'.$_SESSION['toast']['message'].'", "'.$_SESSION['toast']['title'].'");
        });
    </script>';
    unset($_SESSION['toast']);
}
?>