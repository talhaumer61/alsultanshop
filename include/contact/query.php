<?php
if(isset($_POST['send_mail'])){
    if(!empty($_POST['sender_fullname']) && !empty($_POST['sender_email']) && !empty($_POST['sender_phone']) && !empty($_POST['sender_subject']) && !empty($_POST['sender_msg'])){
        $response = get_SendMail([
            'sender'        => cleanvars($_POST['sender_email']),
            'senderName'    => cleanvars($_POST['sender_fullname']),
            'receiver'      => SMTP_EMAIL,
            'receiverName'  => SITE_NAME,
            'subject'       => cleanvars($_POST['sender_subject']),
            'body'          => '<p><b>Phone:</b> '.cleanvars($_POST['sender_phone']).'</p><p><b>Message:</b> '.cleanvars($_POST['sender_msg']).'</p>',
            'tokken'        => SMTP_TOKEN,
        ], 'send-mail');

        if($response['is_sent'] == true){
            sessionMsg('Success', 'Mail Sent Successfully!', 'success');
            header("Location:".SITE_URL.CONTROLER."", true, 301);
            exit();
        }else {        
            sessionMsg('Error', 'Mail not sent!', 'error');
            header("Location:".SITE_URL.CONTROLER."", true, 301);
            exit();
        }
    } else {
        sessionMsg('Error', 'Something went wrong!', 'error');
        header("Location:".SITE_URL.CONTROLER."", true, 301);
        exit();
    }
}