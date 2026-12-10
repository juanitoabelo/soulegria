<?php

// get core include files, this includes all classes and configuration needed to run
require_once("../controllers/core/core.class.php");

$_GET['var'] = 'Y404/';
$_REQUEST['var'] = 'Y404/';

// run application
Yunk::run('page');

?>