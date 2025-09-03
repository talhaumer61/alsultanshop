<?php
if(isset($_SESSION['toast'])) {
    if($_SESSION['toast']['status'] == 'success'){
        $icon = 'bi bi-check2-circle';
    } elseif ($_SESSION['toast']['status'] == 'info') {
        $icon = 'bi bi-info-circle';
    } elseif ($_SESSION['toast']['status'] == 'warning') {
        $icon = 'bi bi-exclamation-triangle';
    } elseif ($_SESSION['toast']['status'] == 'error') {
        $icon = 'bi bi-x-circle';
    }
    echo'
    <script>
        $(document).ready(function() {
            Lobibox.notify("'.$_SESSION['toast']['status'].'", {
                pauseDelayOnHover: true,
                size: "mini",
                rounded: true,
                icon: "'.$icon.'",
                delayIndicator: false,
                continueDelayOnInactiveTab: false,
                position: "top right",
                msg: "'.$_SESSION['toast']['title'].'! '.$_SESSION['toast']['message'].'"
            });
        });
    </script>';
    unset($_SESSION['toast']);
}
?>