<?php

// get core include files, this includes all classes and configuration needed to run
require_once("../controllers/core/core.class.php");

// query database
$results = TblsearcharticlesQuery::create()
			->filterByArticleText('%MasterNet%')
			->setFormatter('PropelArrayFormatter')
			->find();

// loop
foreach ($results as $row) {
	
	$tmpText = $row['ArticleText'];
	$tmpText = str_ireplace('MasterNet', 'Therapy Insider', $tmpText);
	
	TblsearcharticlesQuery::create()
		  ->filterBySearchArticleID($row['SearchArticleID'])
		  ->update(array('ArticleText' => $tmpText));
	
}

echo 'done';

?>