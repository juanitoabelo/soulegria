<?php

class PreadmitPageController extends YunkPageController
{

	// Page specific code
	public function makePage() {

		$this->arguments['title_append'] = 'Pre-Admit Qualifications | '.RFC_CO_NAME;
		$this->arguments['meta_desc'] = 'This page is about Pre-Admit Qualifications'.RFC_CO_NAME.'.';
		$this->arguments['meta_key'] = '';

		$user = new UserData();
		$article = new SearchArticleData();
		$tstaffList = $user->searchAllActiveStaff();

		$staffList = array();

		foreach ($tstaffList as $myTStaff) {
			$aList = $article->getArticlesByUser($myTStaff['UserID']);
			$myTStaff['articleCount'] = count($aList);
			$staffList[] = $myTStaff;
		}

		$this->arguments['staffList'] = $staffList;
		$this->arguments['FoundationPage'] = FOUNDATION_PAGE;

		// set template
		$this->template = 'custom/front/bodypreadmit.tpl';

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