<?php

class PreAppPageController extends YunkPageController
{

	/* Page specific code */
	public function makePage() {

		$lead = new LeadData();

		$leadDetails = $lead->getInfoAll($_REQUEST['LeadID']);

		$this->arguments['title_append'] = 'Pre Application | '.RFC_CO_NAME;
		$this->arguments['meta_desc'] = '';
		$this->arguments['meta_key'] = '';
		$this->arguments['leadID'] = $_REQUEST['LeadID'];
		$this->arguments['leadDetails'] = $leadDetails;

		$this->arguments['PreAppPage'] = PREAPP_PAGE;

		// temporary till we get phone numbers rotating
		$this->arguments['phone'] = RFC_CO_PHONE;

		// set template
		$this->template = 'custom/front/bodypreapp.tpl';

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