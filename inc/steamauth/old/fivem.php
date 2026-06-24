<?php

require($_SERVER['DOCUMENT_ROOT'] . '/inc/steamauth/steamauth.php');
var_dump($_SESSION);
var_dump($_POST);

if(isset($_SESSION['steamid'])){
    $id = $_SESSION['steamid'];
    
    // TODO: FiveM steamid!
    echo dechex($id);
} else {
    loginbutton();
}

?>