<?php
/*
template_add_start
*/
include "../inc/isLogin.php";
include "../inc/config.php";

require_once("../inc/SCDatabaseOperation.php");
require('component/header.php');
?>
  
<div>
    <ul class="breadcrumb">
        <li>
            <a href="<?php echo $path; ?>index.php">Home</a>
        </li>
        <li>
            <a href="#">Dashboard</a>
        </li>
    </ul>
</div> 

