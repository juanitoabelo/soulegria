<?php

class AuthorPageController extends YunkPageController
{

	/* Page specific code */
	public function makePage() {

		$user = Yunk::getModel('UserData');
		$company = Yunk::getModel('CompanyData');

		$params = explode('/',Yunk::getGetVar('var'));

		$authorParts = explode('-', $params[1]);

		$authorID = 0;

		foreach ($authorParts as $part) {
			$authorID = $part;
		}

		$userDetails = $user->getInfoAll($authorID);

		if (isset($params[2]) && $params[2] == 'Articles') {

			$searchArticle = Yunk::getModel('SearchArticleData');

			$initPage = (int)$params[4];

			if ($initPage == 0) {
				$initPage = 1;
			}

			$hasNext = 1;

			$offset = ($initPage * 9) - 9;
			$nextPage = $initPage + 1;
			$prevPage = $initPage - 1;

			$feedList = $searchArticle->getArticlesByAuthor($authorID,9,$offset);


			if (count($feedList) < 9) {
				$hasNext = 0;
			} else {
				$feedListPage = $searchArticle->getArticlesByAuthor($authorID,9,($offset+9));
				if (!count($feedListPage)) {
					$hasNext = 0;
				}
			}

			// 3 feed items
			$column1 = array();

			// 3 feed items
			$column2 = array();

			// 2 feed items
			$column3 = array();

			// parse content into columns
			foreach ($feedList as $myFeat) {
				if (!isset($column1[0])) {
					$column1[0] = $myFeat;
				} elseif (!isset($column1[1])) {
					$column1[1] = $myFeat;
				} elseif (!isset($column1[2])) {
					$column1[2] = $myFeat;
				} elseif (!isset($column2[0])) {
					$column2[0] = $myFeat;
				} elseif (!isset($column2[1])) {
					$column2[1] = $myFeat;
				} elseif (!isset($column2[2])) {
					$column2[2] = $myFeat;
				} elseif (!isset($column3[0])) {
					$column3[0] = $myFeat;
				} elseif (!isset($column3[1])) {
					$column3[1] = $myFeat;
				} elseif (!isset($column3[2])) {
					$column3[2] = $myFeat;
				}
			}

			$this->arguments['column1'] = $column1;
			$this->arguments['column2'] = $column2;
			$this->arguments['column3'] = $column3;

			$this->arguments['feedList'] = $feedList;

			$this->arguments['nextPage'] = $nextPage;
			$this->arguments['prevPage'] = $prevPage;

			$this->arguments['hasNext'] = $hasNext;

			$userDetails['AuthorBio'] = strip_tags($userDetails['AuthorBio']);

			$this->arguments['authorDetails'] = $userDetails;

			$this->arguments['title_append'] = 'Posts by '.$userDetails['FirstName'].' '.$userDetails['LastName'].' | '.RFC_CO_NAME;

			$this->arguments['meta_key'] = $userDetails['FirstName'].' '.$userDetails['LastName'].', articles';
			$this->arguments['meta_desc'] = 'Enjoy this '.RFC_CO_NAME.' article content feed, featuring engaging posts by author '.$userDetails['FirstName'].' '.$userDetails['LastName'].'.';

			$this->arguments['FeedPage'] = FEED_PAGE;

			$this->template = 'core/front/bodyauthorfeed.tpl';

		} else {

			$searchArticle = Yunk::getModel('SearchArticleData');

			$authorList = $searchArticle->getArticlesByAuthor($authorID,4,0);

			$this->arguments['authorList'] = $authorList;
			$this->arguments['authorDetails'] = $userDetails;
			$this->arguments['title_append'] = $userDetails['FirstName'].' '.$userDetails['LastName'].' | '.RFC_CO_NAME;
			$this->arguments['meta_desc'] = RFC_CO_NAME.' author '.$userDetails['FirstName'].' '.$userDetails['LastName'];

      $this->arguments['AuthorPage'] = AUTHOR_PAGE;

			$this->template = 'core/front/bodyauthor.tpl';
		}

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