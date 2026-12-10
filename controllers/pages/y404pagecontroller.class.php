<?php

class Y404PageController extends YunkPageController
{

	/* Page specific code */
	public function makePage() {

		header("HTTP/1.1 404 Not Found");
		$this->arguments['404URL'] = 'http://'.$_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
		$this->arguments['title_append'] = '404 - Woops! | '.RFC_CO_NAME;
		$this->template = '/core/front/body404.tpl';

	}

	public function makeJS() {

		// time based hash to protect against caching
		$tempHash = time();

		// here we set any javascript specific to this page - this javascript interacts with our ajax components
		$headJS = "
					$(window).load(function() {
						jQuery.fx.off = true;
					});

					";

		// pack the javascript
		$packer = Yunk::getObject('JavaScriptPacker',array($headJS, 62, true, false));

		$packed = $packer->pack();

		$headJS = $packed;

		$this->arguments['headJS'] = $headJS;

	}

}

?>