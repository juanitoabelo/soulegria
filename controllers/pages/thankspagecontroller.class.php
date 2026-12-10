<?php

class ThanksPageController extends YunkPageController
{

	// Page specific code
	public function makePage() {

		$lead = new LeadData();

		$leadDetails = $lead->getInfoAll($_REQUEST['LeadID']);

		$this->arguments['title_append'] = 'Thank you for contacting us | '.RFC_CO_NAME;
		$this->arguments['meta_desc'] = 'Thank you for contacting '.RFC_CO_NAME.'.';
		$this->arguments['meta_key'] = '';

		$this->arguments['leadID'] = $_REQUEST['LeadID'];
		$this->arguments['leadDetails'] = $leadDetails;

		$this->arguments['PreAppPage'] = PREAPP_PAGE;

		// set template
		$this->template = 'custom/front/bodythanks.tpl';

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