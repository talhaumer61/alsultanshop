<?php
function get_PasswordVerify($password = '', $passwordMatching = '' , $saltMatching = '') {
	if (empty($passwordMatching) && empty($saltMatching)) {
		$array = array();
		$array['password'] = $password;
		$salt = dechex(mt_rand(0, 2147483647)) . dechex(mt_rand(0, 2147483647));
		$password = hash('sha256', $password . $salt);
		for ($round = 0; $round < 65536; $round++) {
			$password = hash('sha256', $password . $salt);
		}
		$array['hashPassword'] 		= $password;
		$array['salt'] 				= $salt;
		return $array;
	} else if (!empty($password) && !empty($passwordMatching) && !empty($saltMatching)) {
		
		$password = hash('sha256', $password . $saltMatching);
		for ($round = 0; $round < 65536; $round++) {
			$password = hash('sha256', $password . $saltMatching);
		}
		if ($password == $passwordMatching) {
			return true;
		} else {
			return false;	
		}
	} else {
		return false;
	}
}
function get_dataHashing($str = '', $flag = true) {
    if (!empty($str)) {
    	$e_username 		= $str;
    	$e_key 				= "m^@c$&d#~l";
    	$e_chiper 			= "AES-128-CTR";
    	$e_iv 				= "4327890237234803";
    	$e_option			= 0;
    	return (($flag)?openssl_encrypt($e_username,$e_chiper,$e_key,$e_option,$e_iv):openssl_decrypt($e_username,$e_chiper,$e_key,$e_option,$e_iv));
    } else {
        return false;
    }
}
function get_dataHashingOnlyExp($str = '', $flag = true) {
    if (!empty($str)) {
        $e_key     = "m^@c$&d#~l";
        $e_chiper  = "AES-128-CTR";
        $e_iv      = "4327890237234803";
        $e_option  = 0;

        if ($flag) {
            // Encrypt and then encode to base64
            $encrypted = openssl_encrypt($str, $e_chiper, $e_key, $e_option, $e_iv);
            return str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($encrypted));
        } else {
            // Decode from base64 and then decrypt
            $decoded = base64_decode(str_replace(['-', '_'], ['+', '/'], $str));
            return openssl_decrypt($decoded, $e_chiper, $e_key, $e_option, $e_iv);
        }
    } else {
        return false;
    }
}
function moduleName($flag = true) {
	$fileName = strstr(basename($_SERVER['REQUEST_URI']), '.php', true);
	if (gettype($flag) == 'string') {		
		$flag = str_replace('_',' ',$flag);
		$flag = str_replace('-',' ',$flag);
		$flag = ucwords(strtolower($flag));
		return $flag;
	}
	if ($flag) {
		return strtolower($fileName);
	} else {
		$fileName = str_replace('_',' ',$fileName);
		$fileName = str_replace('-',' ',$fileName);
		return ucwords(strtolower($fileName));
	}
}
function get_Slug($str) {
    $str = htmlentities($str, ENT_NOQUOTES, 'UTF-8');
    $str = preg_replace('`&([a-z]{1,2})(acute|uml|circ|grave|ring|cedil|slash|tilde|caron|lig);`i', '\1', $str);
    $str = html_entity_decode($str, ENT_NOQUOTES, 'UTF-8');
    $str = preg_replace(array('`[^a-z0-9]+`i', '`[-]+`'), '-', $str);
    $str = trim($str, '-');
    $str = strtolower($str);
    return $str;
}
function cleanvars($str){ 
	return is_array($str) ? array_map('cleanvars', $str) : str_replace("\\", "\\\\", htmlspecialchars( stripslashes($str), ENT_QUOTES)); 
}
function get_status($id = '') {
	$liststatus= array (
						  '1' => 'Active' 
						, '2' => 'Inactive'
					   );
	if(!empty($id)){
		$liststatuslabel= array (
									  '1' => '<span class="badge bg-primary text-white">Active</span>' 
									, '2' => '<span class="badge bg-warning text-white">Inactive</span>'
								); 
		return $liststatuslabel[$id];
	}
	return $liststatus;
}
function get_sentstatus($id = '') {
	$liststatus= array (
						  'sent' 		=> 'Sent' 
						, 'not-sent' 	=> 'Not Sent'
					   );
	if(!empty($id)){
		$liststatuslabel= array (
									  'sent' 		=> '<span class="badge bg-success text-white">Sent</span>' 
									, 'not-sent' 	=> '<span class="badge bg-danger text-white">Not Sent</span>'
								); 
		return $liststatuslabel[$id];
	}
	return $liststatus;
}
function get_TimeAgo($datetime) {
    $time = strtotime($datetime);
    $timeDifference = time() - $time;

    $seconds = $timeDifference;
    $minutes = round($timeDifference / 60);
    $hours = round($timeDifference / 3600);
    $days = round($timeDifference / 86400);
    $weeks = round($timeDifference / 604800);
    $months = round($timeDifference / 2629440);
    $years = round($timeDifference / 31553280);

    if ($seconds <= 60) {
        return "Just now";
    } elseif ($minutes <= 60) {
        return $minutes == 1 ? "1 minute ago" : "$minutes Minutes ago";
    } elseif ($hours <= 24) {
        return $hours == 1 ? "1 hour ago" : "$hours Hours ago";
    } elseif ($days <= 7) {
        return $days == 1 ? "Yesterday" : "$days Days ago";
    } elseif ($weeks <= 4.3) {
        return $weeks == 1 ? "1 week ago" : "$weeks Weeks ago";
    } elseif ($months <= 12) {
        return $months == 1 ? "1 month ago" : "$months Months ago";
    } else {
        return $years == 1 ? "1 year ago" : "$years Years ago";
    }
}
function get_FirstToCharOfName($name) {
    $words = explode(' ', $name);
    $initials = '';

    foreach ($words as $word) {
        $initials .= strtoupper($word[0]);
    }

    return $initials;
}
function insertRow($tableName, $insertRecord){
	global $dblms;
	$fields = implode(', ', array_keys($insertRecord));
	$values = "'" . implode("', '",  array_values($insertRecord)) . "'" ;
	$sql = "INSERT INTO $tableName ($fields) VALUES ($values)";
	$dblms->querylms($sql); 
}
function sessionMsg($title = "", $message = "", $status = "") {
	if (!empty($title) && !empty($message)&& !empty($status)){
		$_SESSION['toast']['title']		= ''.$title.'';
		$_SESSION['toast']['message'] 	= ''.$message.'';
		$_SESSION['toast']['status'] 	= ''.$status.'';
		if (!empty($_SESSION['toast']['title']) && !empty($_SESSION['toast']['message'])&& !empty($_SESSION['toast']['status'])){
			return true;
		}else{
			return false;
		}	
	}else{
		return false;
	}
}
function get_SendMail($postDataArray, $controller) {
    $ch = curl_init('https://mcdl.mul.edu.pk/smtp-mailer/'.$controller.'');
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postDataArray));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, false);
    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        $error_msg = curl_error($ch);
        curl_close($ch);
        return 'Error: ' . $error_msg;
    }
    curl_close($ch);
    return $response;
}

// POLICTY TYPE
function get_policies($id = '') {
	$listpolicies = array (
								 '1'	=> [
												 'id'			=> '1'
												,'title'		=> 'Privacy Policy'
												,'sub_title'	=> 'From handpicked sellers'
												,'href'			=> 'privacy-policy'
												,'icon'			=> 'shipping2.png'
											]
								,'2'	=> [
												 'id'			=> '2'
												,'title'		=> 'Shipping Policy'
												,'sub_title'	=> 'From handpicked sellers'
												,'href'			=> 'shipping-policy'
												,'icon'			=> 'shipping1.png'
											]
								,'3'	=> [
												 'id'			=> '3'
												,'title'		=> 'Refund and Exchange Policy'
												,'sub_title'	=> 'From handpicked sellers'
												,'href'			=> 'refund-and-exchange-policy'
												,'icon'			=> 'shipping3.png'
											]
								,'4'	=> [
												 'id'			=> '4'
												,'title'		=> 'Terms of Service'
												,'sub_title'	=> 'From handpicked sellers'
												,'href'			=> 'terms-of-service'
												,'icon'			=> 'shipping4.png'
											]
							);
	if(!empty($id)){
		return $listpolicies[$id];
	}else{
		return $listpolicies;
	}
}
// CHECK FILE EXISTS
function check_file_exists($file_url){
	if(!empty($file_url)){
		// Initialize cURL session
		$ch = curl_init($file_url);
	
		// Set cURL options
		curl_setopt($ch, CURLOPT_NOBODY, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, false);
		curl_setopt($ch, CURLOPT_HEADER, false);
		curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
		curl_setopt($ch, CURLOPT_TIMEOUT, 10);
	
		// Execute cURL session
		curl_exec($ch);
	
		// Check if HTTP status is 200 (OK)
		$http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);
	
		if ($http_status == 200) {
			return true;
		} else {
			return false;
		}
	}else{		
		return false;
	}
}


function get_color($id = '') {
	$listpolicies = array(
		'1' => [
			'id' => '1',
			'title' => 'Red',
			'color_code' => '#FF0000',
			'input_id' => 'color-red1',
		],
		'2' => [
			'id' => '2',
			'title' => 'Green',
			'color_code' => '#00FF00',
			'input_id' => 'color-red2',
		],
		'3' => [
			'id' => '3',
			'title' => 'Blue',
			'color_code' => '#0000FF',
			'input_id' => 'color-red3',
		],
		'4' => [
			'id' => '4',
			'title' => 'DarkRed',
			'color_code' => '#8B0000',
			'input_id' => 'color-red4',
		],
		'5' => [
			'id' => '5',
			'title' => 'Yellow',
			'color_code' => '#FFFF00',
			'input_id' => 'color-red5',
		],
		'6' => [
			'id' => '6',
			'title' => 'Black',
			'color_code' => '#000000',
			'input_id' => 'color-red6',
		],
		'7' => [
			'id' => '7',
			'title' => 'White',
			'color_code' => '#FFFFFF',
			'input_id' => 'color-red7',
		],
		'8' => [
			'id' => '8',
			'title' => 'Maroon',
			'color_code' => '#800000',
			'input_id' => 'color-red8',
		],
		'9' => [
			'id' => '9',
			'title' => 'Grey',
			'color_code' => '#808080',
			'input_id' => 'color-grey9',
		],
		'10' => [
			'id' => '10',
			'title' => 'Light Grey',
			'color_code' => '#D3D3D3',
			'input_id' => 'color-light-grey10',
		],
		'11' => [
			'id' => '11',
			'title' => 'Dark Grey',
			'color_code' => '#A9A9A9',
			'input_id' => 'color-dark-grey11',
		],
		'12' => [
			'id' => '12',
			'title' => 'Off-White',
			'color_code' => '#F8F8FF',
			'input_id' => 'color-off-white12',
		],
		'13' => [
			'id' => '13',
			'title' => 'Ivory',
			'color_code' => '#FFFFF0',
			'input_id' => 'color-ivory13',
		],
		'14' => [
			'id' => '14',
			'title' => 'Beige',
			'color_code' => '#F5F5DC',
			'input_id' => 'color-beige14',
		],
		'15' => [
			'id' => '15',
			'title' => 'Cream',
			'color_code' => '#FFFDD0',
			'input_id' => 'color-cream15',
		],
		'16' => [
			'id' => '16',
			'title' => 'Caramel',
			'color_code' => '#FFD700',
			'input_id' => 'color-caramel16',
		],
		'17' => [
			'id' => '17',
			'title' => 'Brown',
			'color_code' => '#A52A2A',
			'input_id' => 'color-brown17',
		],
		'18' => [
			'id' => '18',
			'title' => 'Chocolate Brown',
			'color_code' => '#3E1C41',
			'input_id' => 'color-chocolate-brown18',
		],
		'19' => [
			'id' => '19',
			'title' => 'Tan',
			'color_code' => '#D2B48C',
			'input_id' => 'color-tan19',
		],
		'20' => [
			'id' => '20',
			'title' => 'Baby Pink',
			'color_code' => '#F4C2C2',
			'input_id' => 'color-baby-pink20',
		],
		'21' => [
			'id' => '21',
			'title' => 'Blush Pink',
			'color_code' => '#F9D5D3',
			'input_id' => 'color-blush-pink21',
		],
		'22' => [
			'id' => '22',
			'title' => 'Peach',
			'color_code' => '#FFDAB9',
			'input_id' => 'color-peach22',
		],
		'23' => [
			'id' => '23',
			'title' => 'Apricot',
			'color_code' => '#FBCEB1',
			'input_id' => 'color-apricot23',
		],
		'24' => [
			'id' => '24',
			'title' => 'Coral',
			'color_code' => '#FF7F50',
			'input_id' => 'color-coral24',
		],
		'25' => [
			'id' => '25',
			'title' => 'Light Lavender',
			'color_code' => '#E6E6FA',
			'input_id' => 'color-light-lavender25',
		],
		'26' => [
			'id' => '26',
			'title' => 'Soft Lilac',
			'color_code' => '#B9AEDC',
			'input_id' => 'color-soft-lilac26',
		],
		'27' => [
			'id' => '27',
			'title' => 'Sky Blue',
			'color_code' => '#87CEEB',
			'input_id' => 'color-sky-blue27',
		],
		'28' => [
			'id' => '28',
			'title' => 'Powder Blue',
			'color_code' => '#B0E0E6',
			'input_id' => 'color-powder-blue28',
		],
		'29' => [
			'id' => '29',
			'title' => 'Mint Green',
			'color_code' => '#98FF98',
			'input_id' => 'color-mint-green29',
		],
		'30' => [
			'id' => '30',
			'title' => 'Pistachio Green',
			'color_code' => '#93C572',
			'input_id' => 'color-pistachio-green30',
		],
		'31' => [
			'id' => '31',
			'title' => 'Light Yellow',
			'color_code' => '#FFFFE0',
			'input_id' => 'color-light-yellow31',
		],
		'32' => [
			'id' => '32',
			'title' => 'Crimson',
			'color_code' => '#DC143C',
			'input_id' => 'color-crimson32',
		],
		'33' => [
			'id' => '33',
			'title' => 'Cherry Red',
			'color_code' => '#D2042D',
			'input_id' => 'color-cherry-red33',
		],
		'34' => [
			'id' => '34',
			'title' => 'Hot Pink',
			'color_code' => '#FF69B4',
			'input_id' => 'color-hot-pink34',
		],
		'35' => [
			'id' => '35',
			'title' => 'Magenta',
			'color_code' => '#FF00FF',
			'input_id' => 'color-magenta35',
		],
		'36' => [
			'id' => '36',
			'title' => 'Fuchsia',
			'color_code' => '#FF00FF',
			'input_id' => 'color-fuchsia36',
		],
		'37' => [
			'id' => '37',
			'title' => 'Orange',
			'color_code' => '#FFA500',
			'input_id' => 'color-orange37',
		],
		'38' => [
			'id' => '38',
			'title' => 'Bright Yellow',
			'color_code' => '#FFFF00',
			'input_id' => 'color-bright-yellow38',
		],
		'39' => [
			'id' => '39',
			'title' => 'Mustard',
			'color_code' => '#FFDB58',
			'input_id' => 'color-mustard39',
		],
		'40' => [
			'id' => '40',
			'title' => 'Lemon Yellow',
			'color_code' => '#FFF700',
			'input_id' => 'color-lemon-yellow40',
		],
		'41' => [
			'id' => '41',
			'title' => 'Emerald Green',
			'color_code' => '#50C878',
			'input_id' => 'color-emerald-green41',
		],
		'42' => [
			'id' => '42',
			'title' => 'Apple Green',
			'color_code' => '#8DB600',
			'input_id' => 'color-apple-green42',
		],
		'43' => [
			'id' => '43',
			'title' => 'Lime Green',
			'color_code' => '#32CD32',
			'input_id' => 'color-lime-green43',
		],
		'44' => [
			'id' => '44',
			'title' => 'Cobalt Blue',
			'color_code' => '#0047AB',
			'input_id' => 'color-cobalt-blue44',
		],
		'45' => [
			'id' => '45',
			'title' => 'Royal Blue',
			'color_code' => '#4169E1',
			'input_id' => 'color-royal-blue45',
		],
		'46' => [
			'id' => '46',
			'title' => 'Sapphire Blue',
			'color_code' => '#0F52BA',
			'input_id' => 'color-sapphire-blue46',
		],
		'47' => [
			'id' => '47',
			'title' => 'Deep Purple',
			'color_code' => '#6A0DAD',
			'input_id' => 'color-deep-purple47',
		],
		'48' => [
			'id' => '48',
			'title' => 'Plum',
			'color_code' => '#8E4585',
			'input_id' => 'color-plum48',
		],
		'49' => [
			'id' => '49',
			'title' => 'Burgundy',
			'color_code' => '#800020',
			'input_id' => 'color-burgundy49',
		],
		'50' => [
			'id' => '50',
			'title' => 'Teal',
			'color_code' => '#008080',
			'input_id' => 'color-teal50',
		],
		'51' => [
			'id' => '51',
			'title' => 'Turquoise',
			'color_code' => '#40E0D0',
			'input_id' => 'color-turquoise51',
		],
		'52' => [
			'id' => '52',
			'title' => 'Gold',
			'color_code' => '#FFD700',
			'input_id' => 'color-gold52',
		],
		'53' => [
			'id' => '53',
			'title' => 'Rose Gold',
			'color_code' => '#B76E79',
			'input_id' => 'color-rose-gold53',
		],
		'54' => [
			'id' => '54',
			'title' => 'Silver',
			'color_code' => '#C0C0C0',
			'input_id' => 'color-silver54',
		],
		'55' => [
			'id' => '55',
			'title' => 'Bronze',
			'color_code' => '#CD7F32',
			'input_id' => 'color-bronze55',
		],
		'56' => [
			'id' => '56',
			'title' => 'Copper',
			'color_code' => '#B87333',
			'input_id' => 'color-copper56',
		],
		'57' => [
			'id' => '57',
			'title' => 'Champagne',
			'color_code' => '#F7E7CE',
			'input_id' => 'color-champagne57',
		],
		'58' => [
			'id' => '58',
			'title' => 'Gunmetal Grey',
			'color_code' => '#2a3439',
			'input_id' => 'color-gunmetal-grey58',
		],
		'59' => [
			'id' => '59',
			'title' => 'Olive Green',
			'color_code' => '#808000',
			'input_id' => 'color-olive-green59',
		],
		'60' => [
			'id' => '60',
			'title' => 'Sea Green',
			'color_code' => '#2E8B57',
			'input_id' => 'color-sea-green60',
		],
		'61' => [
			'id' => '61',
			'title' => 'Moss Green',
			'color_code' => '#8A9A5B',
			'input_id' => 'color-moss-green61',
		],
		'62' => [
			'id' => '62',
			'title' => 'Forest Green',
			'color_code' => '#228B22',
			'input_id' => 'color-forest-green62',
		],
		'63' => [
			'id' => '63',
			'title' => 'Denim Blue',
			'color_code' => '#1560BD',
			'input_id' => 'color-denim-blue63',
		],
		'64' => [
			'id' => '64',
			'title' => 'Periwinkle',
			'color_code' => '#CCCCFF',
			'input_id' => 'color-periwinkle64',
		],
		'65' => [
			'id' => '65',
			'title' => 'Mauve',
			'color_code' => '#E0B0FF',
			'input_id' => 'color-mauve65',
		],
		'66' => [
			'id' => '66',
			'title' => 'Raspberry Pink',
			'color_code' => '#E30B5D',
			'input_id' => 'color-raspberry-pink66',
		],
		'67' => [
			'id' => '67',
			'title' => 'Violet',
			'color_code' => '#8A2BE2',
			'input_id' => 'color-violet67',
		],
		'68' => [
			'id' => '68',
			'title' => 'Lavender Purple',
			'color_code' => '#8E82FE',
			'input_id' => 'color-lavender-purple68',
		],
		'69' => [
			'id' => '69',
			'title' => 'Deep Navy',
			'color_code' => '#000080',
			'input_id' => 'color-deep-navy69',
		],
		'70' => [
			'id' => '70',
			'title' => 'Indigo',
			'color_code' => '#4B0082',
			'input_id' => 'color-indigo70',
		],
		'71' => [
			'id' => '71',
			'title' => 'Charcoal Grey',
			'color_code' => '#36454F',
			'input_id' => 'color-charcoal-grey71',
		],
		'72' => [
			'id' => '72',
			'title' => 'Dusty Rose',
			'color_code' => '#DCAE96',
			'input_id' => 'color-dusty-rose72',
		],
		'73' => [
			'id' => '73',
			'title' => 'Taupe',
			'color_code' => '#483C32',
			'input_id' => 'color-taupe73',
		],
		'74' => [
			'id' => '74',
			'title' => 'Rust',
			'color_code' => '#B7410E',
			'input_id' => 'color-rust74',
		],
	);
	if(!empty($id)){
		return $listpolicies[$id];
	}else{
		return $listpolicies;
	}
}
function get_paymentMethod($id = '') {
	$liststatus= array (	
							 '1'	=>	'Direct Bank Transfer' 
							,'2'	=>	'Cash On Delivery'
					   );

	return $liststatus;
}

function blog(){
	$blog = array(

		'1' => [
				'id' => '1',
				'title' => 'Bi Fold Wallets',
				'href'  => 'what-is-a-bi-fold-wallet',
				'photo' => 'bifold.png'
		],

		'2' => [
				'id' => '1',
				'title' => 'Ladies Purse',
				'href'  => 'what-are-the-different-types-of-ladies-purses',
				'photo' => 'ladies.png'
		],

		'3' => [
				'id' => '3',
				'title' => 'Office Stationery',
				'href'  => 'why-high-quality-office-stationery-matters-for-productivity',
				'photo' => 'office.png'
		],
	);
	return $blog;
}