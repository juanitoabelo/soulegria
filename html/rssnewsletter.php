<?php
header("Content-Type: application/xml; charset=ISO-8859-1");
// get core include files, this includes all classes and configuration needed to run
require_once("../controllers/core/core.class.php");
$_GET['var'] = 'RSSNewsletter/';
// run application
Yunk::run('page');

?>