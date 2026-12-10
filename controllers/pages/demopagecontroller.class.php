<?php

class DemoPageController extends YunkPageController
{

	// Page specific code
	public function makePage() {

		$this->arguments['title_append'] = 'Demo | '.RFC_CO_NAME;
		$this->arguments['meta_desc'] = 'Nothing here but a demo page for testing code and design layout.';
		$this->arguments['meta_key'] = '';

		$this->arguments['HomePage'] = HOME_PAGE;

		// set template
		$this->template = 'custom/front/bodydemo.tpl';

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