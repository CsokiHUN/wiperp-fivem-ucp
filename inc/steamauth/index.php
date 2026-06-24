<?php

require($_SERVER['DOCUMENT_ROOT'] . '/inc/steamauth/steamauth.php');


if(isset($_SESSION['steamid'])){
    $id = $_SESSION['steamid'];
    
    // TODO: FiveM steamid!
    // echo dechex($id);
} else {
    // loginbutton();
    header("Location: index.php");
}
?>