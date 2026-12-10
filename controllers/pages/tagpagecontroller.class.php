<?php

class TagPageController extends YunkPageController
{

	/* Page specific code */
	public function makePage() {

		$params = explode('/',Yunk::getGetVar('var'));

		$tag = $params[1];
		$this->arguments['tag'] = $tag;
		$tag = str_ireplace('-', ' ', $tag);
		$tagDisplay = ucwords($tag);

		$initPage = (int)$params[3];

		if ($initPage == 0) {
			$initPage = 1;
		}

		$hasNext = 1;

		$offset = ($initPage * 8) - 8;
		$nextPage = $initPage + 1;
		$prevPage = $initPage - 1;

		$article = Yunk::getModel('SearchArticleData');

		$feedList = $article->getListByTag($tag,8,$offset);

		if (count($feedList) < 8) {
			$hasNext = 0;
		} else {
			$feedListPage = $article->getListByTag($tag,8,($offset+8));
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

		$this->arguments['feedList'] = $feedList;

		// latest feed item in both current and hero feed
		$hero = array();

		$this->arguments['column1'] = $column1;
		$this->arguments['column2'] = $column2;
		$this->arguments['column3'] = $column3;

		//$this->arguments['hero'] = $hero;

		$this->arguments['nextPage'] = $nextPage;
		$this->arguments['prevPage'] = $prevPage;

		$this->arguments['hasNext'] = $hasNext;

		//$this->arguments['feedDetails'] = $feedDetails;

		$this->arguments['tagDisplay'] = $tagDisplay;

		if ($initPage > 1) {
		$this->arguments['title_append'] = 'Posts Tagged '.$tagDisplay.' - page '.$initPage.' | '.RFC_CO_NAME;
		$this->arguments['meta_key'] = $tagDisplay;
		$this->arguments['meta_desc'] = 'Find additional articles published by '.RFC_CO_NAME.' on page '.$initPage.' of this category content feed, that are tagged with keyword '.$tagDisplay.'.';
		} else {
		$this->arguments['title_append'] = 'Posts Tagged '.$tagDisplay.' | '.RFC_CO_NAME;
		$this->arguments['meta_key'] = $tagDisplay;
		$this->arguments['meta_desc'] = 'Find additional articles published by '.RFC_CO_NAME.' in this category content feed, that are tagged with keyword '.$tagDisplay.'.';
		}

    $this->arguments['FeedPage'] = FEED_PAGE;

		$this->template = '/core/front/bodytag.tpl';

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