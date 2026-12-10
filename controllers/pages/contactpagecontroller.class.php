<?php

class ContactPageController extends YunkPageController
{

	// Page specific code
	public function makePage() {

		$this->arguments['title_append'] = 'Contact Us | '.RFC_CO_NAME;
		$this->arguments['meta_desc'] = 'Contact '.RFC_CO_NAME.' today with any of your questions, feedback or concerns. If you prefer talking to a representative, call us at '.RFC_CO_PHONE.'.';
		$this->arguments['meta_key'] = PAGE_CONTACT_KEYWORDS;

		$this->arguments['ContactPage'] = CONTACT_PAGE;

		// set template
		$this->template = 'custom/front/bodycontact.tpl';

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