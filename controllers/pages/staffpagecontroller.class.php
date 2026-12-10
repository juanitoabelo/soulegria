<?php

class StaffPageController extends YunkPageController
{

	// Page specific code
	public function makePage() {

		$this->arguments['title_append'] = 'Staff - Meet Our Team | '.RFC_CO_NAME;
		$this->arguments['meta_desc'] = 'Meet the '.RFC_CO_NAME.' team. Here you will find the company contributors who make it all happen!';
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

		// var_dump($staffList);

		$this->arguments['staffList'] = $staffList;

		$this->arguments['StaffPage'] = STAFF_PAGE;

		// set template
		$this->template = 'custom/front/bodystaff.tpl';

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