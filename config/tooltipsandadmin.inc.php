<?php

// **Little Need To Edit/Modify This File During Install/Development.** This is the content for the TOOLTIPS found in the admin forms. //

//////////////// ADMIN PAGES AND TOOLTIPS \\\\\\\\\\\\\\\\

/* ====================================
										 **TABLE OF CONTENTS**
	/////////////////////////// * \\\\\\\\\\\\\\\\\\\\\\\\\\
	Tooltip Types Admin .............................. Line 51
	Button Types Admin .............................. Line 65
	User Pages Admin .................................. Line 178
	Article/Feeditem Pages Admin .............. Line 184
	Section/Feed Pages Admin .................... Line 244
	Pages/Foundation Pages Admin ........... Line 279
	Topic/Group Pages Admin ..................... Line 330
	Topic/Subtopic Pages Admin ................. Line 378
	Listing/Landing Pages Admin ................ Line 444
	Geocategory Pages Admin ..................... Line 462
	Image Pages Admin ................................ Line 614
	Region Pages Admin ............................... Line 684
	System Tools Admin ............................... Line 718
	Word Counter Embed Code ................... Line 738
	\\\\\\\\\\\\\\\\\\\\\\\\\\ * ///////////////////////////
==================================== */

// ======== creative commons stock images ======== //
define('FREE_STOCK_IMAGES','
    <div class="row">
      <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 fntsz13">
        <p class="mgb15"><span class="emph">&ast;Free stock images</span> (Creative Commons license) can be found from the list below. Each site specializes in different image types, so explore your options and pick a few favorites for the images you\'d like to use in your published pages.</p>
        <ul class="li-none col-xs-12 col-sm-12 col-md-4 col-lg-4">
          <li><i class="faMod fa-caret-right" aria-hidden="true"></i> <a class="clr-primary vertalignm" href="https://unsplash.com/" title="Unsplash • Back home" rel="nofollow" target="_blank">Unsplash</a></li>
          <li><i class="faMod fa-caret-right" aria-hidden="true"></i> <a class="clr-primary vertalignm" href="https://pixabay.com/" title="Free Images - Pixabay" rel="nofollow" target="_blank">Pixabay</a></li>
          <li><i class="faMod fa-caret-right" aria-hidden="true"></i> <a class="clr-primary vertalignm" href="https://www.pexels.com/" title="Free stock photos · Pexels" rel="nofollow" target="_blank">Pexels</a></li>
        </ul>
        <ul class="li-none col-xs-12 col-sm-12 col-md-4 col-lg-4">
          <li><i class="faMod fa-caret-right" aria-hidden="true"></i> <a class="clr-primary vertalignm" href="http://www.lifeofpix.com/" title="Free high resolution photography - Life of Pix" rel="nofollow" target="_blank">Life of Pix</a></li>
          <li><i class="faMod fa-caret-right" aria-hidden="true"></i> <a class="clr-primary vertalignm" href="https://foodiesfeed.com/" title="FoodiesFeed - Free Food Pictures" rel="nofollow" target="_blank">FoodiesFeed</a></li>
          <li><i class="faMod fa-caret-right" aria-hidden="true"></i> <a class="clr-primary vertalignm" href="https://stocksnap.io/" title="StockSnap.io - Beautiful Free Stock Photos" rel="nofollow" target="_blank">StockSnap</a></li>
        </ul>
        <ul class="li-none col-xs-12 col-sm-12 col-md-4 col-lg-4">
          <li><i class="faMod fa-caret-right" aria-hidden="true"></i> <a class="clr-primary vertalignm" href="http://kaboompics.com/" title="Kaboompics - Free High Quality Photos" rel="nofollow" target="_blank">Kaboompics</a></li>
          <li><i class="faMod fa-caret-right" aria-hidden="true"></i> <a class="clr-primary vertalignm" href="http://realisticshots.com/" title="Realistic Shots" rel="nofollow" target="_blank">Realistic Shots</a></li>
          <li><i class="faMod fa-caret-right" aria-hidden="true"></i> <a class="clr-primary vertalignm" href="http://startupstockphotos.com/" title="Startup Stock Photos | Free Tech Stock Photos" rel="nofollow" target="_blank">Startup Stock Photos</a></li>
        </ul>
      </div>
    </div>
'); // {$FreeStockImages}

// ======== tooltip types ======== //
define('TIP_TXT_SIMPLE1','<span data-title="');
define('TIP_TXT_SIMPLE2','" data-location="right" data-opacity="1" data-backcolor="#cecece" data-textcolor="#333" data-textalign="left" data-margin="3" data-padding="6" data-width="600" data-shadow="1" data-delay="1" data-trigger="click" class="faTxt fa-info-circle"');
define('TIP_TXT_HELPFULTIP1','<span data-templatename="helpfulTip" data-title="');
define('TIP_TXT_HELPFULTIP2','" data-location="right" data-opacity="1" data-textalign="left" data-margin="3" data-padding="4" data-width="700" data-shadow="1" data-delay="1" data-trigger="click" class="faTxt fa-info-circle "');
define('TIP_TXT_HELPFULWARN1','<span data-templatename="helpfulWarn" data-title="');
define('TIP_TXT_HELPFULWARN2','" data-location="right" data-opacity="1" data-textalign="left" data-margin="3" data-padding="4" data-width="700" data-shadow="1" data-delay="1" data-trigger="click" class="faWrn fa-exclamation-circle"');
define('TIP_TXT_STICKYNOTE1','<span data-templatename="stickyNote" data-title="');
define('TIP_TXT_STICKYNOTE2','" data-location="right" data-opacity="1" data-textalign="left" data-margin="3" data-padding="4" data-width="700" data-shadow="1" data-delay="1" data-trigger="click" class="faNote fa-sticky-note-o"');
define('TIP_VID_AUTO_EN','?amp;autoplay=1\' scrolling=\'no\' frameborder=\'0\' width=\'700\' height=\'395\' autoplay=\'true\' allowfullscreen=\'true\'></iframe>" data-location="right" data-backcolor="#333" data-width="700" data-opacity="1" data-textalign="left" data-margin="3" data-padding="6" data-shadow="1" data-trigger="click" class="video-wrapper faVid fa-video-camera"');
define('TIP_VID_AUTO_DIS',' scrolling=\'no\' frameborder=\'0\' width=\'700\' height=\'395\' autoplay=\'false\' allowfullscreen=\'true\'></iframe>" data-location="right" data-backcolor="#333" data-width="700" data-opacity="1" data-textalign="left" data-margin="3" data-padding="6" data-shadow="1" data-trigger="click" class="video-wrapper faVid fa-video-camera"');

//////////////// GENERAL ADMIN TOOLTIPS/BUTTONS \\\\\\\\\\\\\\\\

// ======== button types ======== //
define('TIP_ADMIN_UPLOAD_IMAGE', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Optimizing Your Featured Image</h4>
  <p class=\'\'>Upload your main featured image for your page here. Before you commit to an image, we strongly recommend a) cropping your <span class=\'emph\'>image dimensions to landscape orientation</span> with the width <span class=\'emph\'>at least 800px</span>; and b) optimizing the <span class=\'emph\'>image file size</span> to <span class=\'emph\'>less than 150KB</span> prior to uploading.</p>
  <p class=\'\'>For additional help for simple image cropping/editing, see <a class=\'clr-primary emph\' href=\'https://www.picmonkey.com/\' title=\'PicMonkey\'s Photo Editor | Free Online Image Editing\' rel=\'nofollow\' target=\'_blank\'>PicMonkey\'s free image editing tools</a> (PicMonkey also offers a <a class=\'clr-primary emph\' href=\'https://chrome.google.com/webstore/detail/picmonkey-extension/dhipmoghimfdldnocmopeoanjmoolofl\' title=\'PicMonkey Extension - Chrome Web Store\' rel=\'nofollow\' target=\'_blank\'>Chrome browser extension</a>). For compressing/reducing your image file size, you can use an easy, free tool called <a class=\'clr-primary emph\' href=\'https://tinyjpg.com/\' title=\'TinyJPG – Compress JPEG images intelligently\' rel=\'nofollow\' target=\'_blank\'>TinyJPG</a> (works for png files as well). With TinyJPG, you can optimize your image file size in two simple steps: 1) drag/drop your image, and 2) download the finished result.</p>
  <p class=\'\'>Keep in mind, you can always import and edit additional images for your articles/pages via the <span class=\'emph\'>Insert/edit image</span> button <img class=\'tinymceImg\' src=\'/img/tinymce-button.png\' alt=\'TinyMCE Insert-edit image button\' title=\'TinyMCE Insert-edit image button\' /> right from your text editor.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="uploadImage"></span><script type="text/javascript">$("#uploadImage").LiteTooltip();</script>
'); // {$TipAdminUploadImage} *Do Not Move*
define('TIP_ADMIN_UPLOAD_IMAGE_TWO', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Optimizing Your Featured Image</h4>
  <p class=\'\'>Upload your main featured image for your page here. Before you commit to an image, we strongly recommend a) cropping your <span class=\'emph\'>image dimensions to landscape orientation</span> with the width <span class=\'emph\'>at least 800px</span>; and b) optimizing the <span class=\'emph\'>image file size</span> to <span class=\'emph\'>less than 150KB</span> prior to uploading.</p>
  <p class=\'\'>For additional help for simple image cropping/editing, see <a class=\'clr-primary emph\' href=\'https://www.picmonkey.com/\' title=\'PicMonkey\'s Photo Editor | Free Online Image Editing\' rel=\'nofollow\' target=\'_blank\'>PicMonkey\'s free image editing tools</a> (PicMonkey also offers a <a class=\'clr-primary emph\' href=\'https://chrome.google.com/webstore/detail/picmonkey-extension/dhipmoghimfdldnocmopeoanjmoolofl\' title=\'PicMonkey Extension - Chrome Web Store\' rel=\'nofollow\' target=\'_blank\'>Chrome browser extension</a>). For compressing/reducing your image file size, you can use an easy, free tool called <a class=\'clr-primary emph\' href=\'https://tinyjpg.com/\' title=\'TinyJPG – Compress JPEG images intelligently\' rel=\'nofollow\' target=\'_blank\'>TinyJPG</a> (works for png files as well). With TinyJPG, you can optimize your image file size in two simple steps: 1) drag/drop your image, and 2) download the finished result.</p>
  <p class=\'\'>Keep in mind, you can always import and edit additional images for your articles/pages via the <span class=\'emph\'>Insert/edit image</span> button <img class=\'tinymceImg\' src=\'/img/tinymce-button.png\' alt=\'TinyMCE Insert-edit image button\' title=\'TinyMCE Insert-edit image button\' /> right from your text editor.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="uploadImage2"></span><script type="text/javascript">$("#uploadImage2").LiteTooltip();</script>
'); // *Do Not Move*
define('TIP_ADMIN_UPLOAD_IMAGE_THREE', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Optimizing Your Featured Image</h4>
  <p class=\'\'>Upload your main featured image for your page here. Before you commit to an image, we strongly recommend a) cropping your <span class=\'emph\'>image dimensions to landscape orientation</span> with the width <span class=\'emph\'>at least 800px</span>; and b) optimizing the <span class=\'emph\'>image file size</span> to <span class=\'emph\'>less than 150KB</span> prior to uploading.</p>
  <p class=\'\'>For additional help for simple image cropping/editing, see <a class=\'clr-primary emph\' href=\'https://www.picmonkey.com/\' title=\'PicMonkey\'s Photo Editor | Free Online Image Editing\' rel=\'nofollow\' target=\'_blank\'>PicMonkey\'s free image editing tools</a> (PicMonkey also offers a <a class=\'clr-primary emph\' href=\'https://chrome.google.com/webstore/detail/picmonkey-extension/dhipmoghimfdldnocmopeoanjmoolofl\' title=\'PicMonkey Extension - Chrome Web Store\' rel=\'nofollow\' target=\'_blank\'>Chrome browser extension</a>). For compressing/reducing your image file size, you can use an easy, free tool called <a class=\'clr-primary emph\' href=\'https://tinyjpg.com/\' title=\'TinyJPG – Compress JPEG images intelligently\' rel=\'nofollow\' target=\'_blank\'>TinyJPG</a> (works for png files as well). With TinyJPG, you can optimize your image file size in two simple steps: 1) drag/drop your image, and 2) download the finished result.</p>
  <p class=\'\'>Keep in mind, you can always import and edit additional images for your articles/pages via the <span class=\'emph\'>Insert/edit image</span> button <img class=\'tinymceImg\' src=\'/img/tinymce-button.png\' alt=\'TinyMCE Insert-edit image button\' title=\'TinyMCE Insert-edit image button\' /> right from your text editor.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="uploadImage3"></span><script type="text/javascript">$("#uploadImage3").LiteTooltip();</script>
'); // *Do Not Move*
define('TIP_LINK_SEOTIPS','<i class="seoTips">Help with SEO (search engine optimization) <a href="/FeedItem/Rules-For-SEO-The-Quick-And-Simple-List/" title="Help with SEO (search engine optimization)" target="_blank" class="faHlp fa-question-circle" id="seoTip"></a></i><script type="text/javascript">$("#seoTip").LiteTooltip();</script>'); // {$TipLinkSEOTips}

define('FEATURED_IMAGE_UPLOAD_BUTTON','
			<div>
        <input type="button" id="upload-btn" class="btn btn-default clearfix" value="UPLOAD FEATURED IMAGE" />
        <span class="pdl8 vertalignm"><i>Must be .jpg, .png, or .gif (200KB max file size).</i></span>'.TIP_ADMIN_UPLOAD_IMAGE.'
        <div id="errormsg" class="clearfix redtext"></div>
        <div id="pic-progress-wrap" class="progress-wrap mgt10 mgb10"></div>
        <div id="picbox" class="clear pdt0 pdb10"></div>
      </div>
'); // {$FeaturedImageUploadButton}
define('FEATURED_IMAGE_UPLOAD_GEO_PARENT','
			<div>
        <input type="button" id="upload-btn" class="btn btn-default clearfix" value="UPLOAD IMAGE FOR PARENT PAGE" />
        <span class="pdl8 vertalignm"><i>Must be .jpg, .png, or .gif (200KB max file size).</i></span>'.TIP_ADMIN_UPLOAD_IMAGE.'
        <div id="errormsg" class="clearfix redtext"></div>
        <div id="pic-progress-wrap" class="progress-wrap mgt10 mgb10"></div>
        <div id="picbox" class="clear pdt0 pdb10"></div>
      </div>
'); // {$FeaturedImageUploadGeoP}
define('FEATURED_IMAGE_UPLOAD_GEO_STATE','
			<div>
        <input type="button" id="upload-btn2" class="btn btn-default clearfix" value="UPLOAD IMAGE FOR STATE PAGE" />
        <span class="pdl8 vertalignm"><i>Must be .jpg, .png, or .gif (200KB max file size).</i></span>'.TIP_ADMIN_UPLOAD_IMAGE_TWO.'
        <div id="errormsg2" class="clearfix redtext"></div>
        <div id="pic-progress-wrap2" class="progress-wrap mgt10 mgb10"></div>
        <div id="picbox2" class="clear pdt0 pdb10"></div>
      </div>
'); // {$FeaturedImageUploadGeoS}
define('FEATURED_IMAGE_UPLOAD_GEO_CITY','
			<div>
        <input type="button" id="upload-btn3" class="btn btn-default clearfix" value="UPLOAD IMAGE FOR CITY PAGE" />
        <span class="pdl8 vertalignm"><i>Must be .jpg, .png, or .gif (200KB max file size).</i></span>'.TIP_ADMIN_UPLOAD_IMAGE_THREE.'
        <div id="errormsg3" class="clearfix redtext"></div>
        <div id="pic-progress-wrap3" class="progress-wrap mgt10 mgb10"></div>
        <div id="picbox3" class="clear pdt0 pdb10"></div>
      </div>
'); // {$FeaturedImageUploadGeoC}

define('FEATURED_IMAGE_PREVIEW_LABEL','
<label for="ImagePreview" class="disp-b mgb10">Image Preview <i class="fntsz14">(After you <span class="bg-default clr-wht fntsz10 vertalignm" style="font-style:normal;padding:3px 5px 2px">UPLOAD FEATURED IMAGE</span> - click <span class="bg-warning clr-wht fntsz10 vertalignm" style="font-style:normal;border-color:#eea236;padding:3px 5px 2px">UPDATE IMAGE</span> to save and view your featured image)</i></label>
'); // {$FeatImagePreviewLabel}
define('GEOCAT_IMAGE_PREVIEW_LABEL','
<label for="ImagePreview" class="disp-b mgb10">Image Preview <i class="fntsz14">(After you <span class="bg-default clr-wht fntsz10 vertalignm" style="font-style:normal;padding:3px 5px 2px">UPLOAD FEATURED IMAGE</span> - click <span class="bg-warning clr-wht fntsz10 vertalignm" style="font-style:normal;border-color:#eea236;padding:3px 5px 2px">UPDATE IMAGE</span> to save and view your featured image)</i></label>
'); // {$GeocatImagePreviewLabel}
define('PROFILE_IMAGE_PREVIEW_LABEL','
<label for="ImagePreview" class="disp-b mgb10">Image Preview <i class="fntsz14">(After you <span class="bg-default clr-wht fntsz10 vertalignm" style="font-style:normal;padding:3px 5px 2px">UPLOAD PROFILE IMAGE</span> - click <span class="bg-warning clr-wht fntsz10 vertalignm" style="font-style:normal;border-color:#eea236;padding:3px 5px 2px">UPDATE IMAGE</span> to save and view your profile image)</i></label>
'); // {$ProfImagePreviewLabel}
define('IMAGE_PREVIEW_LABEL','
<label for="ImagePreview" class="disp-b mgb8">Image Preview</label>
'); // {$ImagePreviewLabel}

define('BUTTON_VIEW_CLASSES','btn btn-default mgt10 form-inline pull-left'); // {$ButtonViewClasses}
define('BUTTON_ADD_CLASSES','btn btn-default mgt5 mgb5'); // {$ButtonAddClasses}
define('BUTTON_SAVE_CLASSES','btn btn-warning mgt10 pull-left'); // {$ButtonSaveClasses}

define('BUTTON_VIEWO','
<button class="btn btn-default mgt10 form-inline pull-left" type="submit" name="view">
'); // {$ButtonViewO}
define('BUTTON_SAVE_UPDATEO','
<button class="btn btn-warning mgt10 pull-left" type="submit" name="save" value="Save">
'); // {$ButtonSaveUpdateO}
define('BUTTON_SAVE_UPDATE_GEO','
<button class="btn btn-warning mgt10 pull-left" form="EditForm" type="submit" name="save" value="Save">
'); // {$ButtonSaveUpdateGeo}
define('BUTTON_SAVE_UPDATE_INTRO','
<button class="btn btn-warning mgt10 pull-left" form="AddContentForm" type="submit" name="save" value="Save">
'); // {$ButtonSaveUpdateIntro}
define('BUTTON_SAVE_UPDATE_DEFAULTO','
<button class="btn btn-default mgt10 pull-left" type="submit" name="save" value="Save">
'); // {$ButtonSaveUpdateDefaultO}
define('BUTTON_SAVE_UPDATE_EXTO','
<button class="btn btn-warning mgt10 pull-left" type="submit" name="save" value="Save" onclick=\'$("#submitbtn").val("save");\'>
'); // {$ButtonSaveUpdateExtO}
define('BUTTON_SAVE_NEWO','
<button class="btn btn-warning mgt10 pull-left" type="submit" name="save" value="Save">
'); // {$ButtonSaveNewO}
define('BUTTON_SAVE_NEW_EXTO','
<button class="btn btn-warning mgt10 pull-left" type="submit" name="save" value="Save" onclick=\'$("#submitbtn").val("save");\'>
'); // {$ButtonSaveNewExtO}
define('BUTTON_CLOSE','</button>
'); // {$ButtonClose}

//////////////// PAGE SPECIFIC TOOLTIPS \\\\\\\\\\\\\\\\

// ======== user pages ======== //
define('TIP_ADMIN_USER_ADD', TIP_TXT_SIMPLE1.'
  <p class=\'tipContent\'>Add a user/author to give access to the '.OUR_COMPANY_NAME.' '.OUR_COMPANY_PLATFORM.'.</p>
'.TIP_TXT_SIMPLE2.' id="newUser"></span><script type="text/javascript">$("#newUser").LiteTooltip();</script>
'); // {$TipAdminUserAdd}

// ======== article/feeditem pages ======== //
define('TIP_ADMIN_ARTICLE_TITLE', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Article Title</h4>
  <p class=\'\'>In the field below, you can edit the title of your article. However, this will <span class=\'emph-i\'>only effect the title</span> of the page (as seen in the browser tab), and will <span class=\'emph-i\'>not effect the URL</span> (or web address) of the article.</p>
  <p class=\'\'>Keep in mind that <span class=\'emph-i\'>page titles are critical</span> to the page\'s optimization and <span class=\'fntsty-i\'>presence in organic search engine results</span>. So, when editing your article title, remember to do this with a deliberate purpose in mind. We recommend article titles that begin with frequently searched keywords. See helpful <a class=\'clr-primary\' href=\'https://moz.com/learn/seo/title-tag\' title=\'Title Tag | Moz\' rel=\'nofollow\' target=\'_blank\'>article on page titles</a> from Moz.com.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="articleTitle"></span><script type="text/javascript">$("#articleTitle").LiteTooltip();</script>
'); // {$TipAdminArticleTitle}
define('TIP_ADMIN_ARTICLE_CONTENT_ONE', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Article Content</h4>
  <p class=\'\'>Here you may edit your article content in the text editor below. Your <i class=\'emph\'>page title will also be your main heading/headline</i>, so there is no need to create an H1 within the text editor. You have the ability to write, style, and format your article page with unlimited creativity. This text editor is robust, and enables each user/author to include, as with most online text editors, headings, text formatting, bullet-lists, hypertext links, images, videos, tables, emoticons, and more.</p>
  <p class=\'\'>Be sure to take advantage of our <i class=\'emph\'>Help with SEO</i><i class=\'fntsz13 mgb8 faHlp fa-question-circle\'></i> (top of page) as you\'re developing your content. Keep in mind, conforming to proper search engine optimization principles, guidelines, and rules will cause your published article pages to obtain more views, acquire more traffic, and generate more interaction from potential customers.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="articleContent"></span><script type="text/javascript">$("#articleContent").LiteTooltip();</script>
'); // {$TipAdminArticleContentOne}
define('TIP_ADMIN_ARTICLE_CONTENT_TWO', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Article Content Page Two</h4>
  <p class=\'\'>If you would like to publish a <span class=\'emph\'>two page article</span>, write the subsequent part of your article content in the text editor below. This will result in a <i class=\'fntsty-i\'>link to page two</i> at the bottom of the published version of this article/page. Also, a <i class=\'fntsty-i\'>link back to page one</i> will exist at the bottom of page two.</p>
  <p class=\'\'>With some strategic planning, this can diminish your site\'s <span class=\'emph\'>bounce rates</span> while increasing engagement and SEO. Otherwise, for a single page article, <span class=\'emph-i\'>leave this text editor box blank</span>.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="articleContents"></span><script type="text/javascript">$("#articleContents").LiteTooltip();</script>
'); // {$TipAdminArticleContentTwo}
define('TIP_ADMIN_ARTICLE_TAGS', TIP_TXT_SIMPLE1.'
  <p class=\'tipContent\'>Like a <i class=\'emph\'>\'#hashtag\'</i>, here you can \'tag\' your article by placing keywords, keyphrases, or related terms associated with your article. This will allow readers to find other related content <i class=\'emph\'>tagged with the same keywords</i>. Unlike the \'#hashtag\' though, you can use multiple words with spaces here. However, be sure to <i class=\'emph\'>separate each keyword/keyphrase with a comma</i>.</p>
'.TIP_TXT_SIMPLE2.' id="editTag"></span><script type="text/javascript">$("#editTag").LiteTooltip();</script>
'); // {$TipAdminArticleTags}
define('TIP_ADMIN_ARTICLE_CANON', TIP_TXT_SIMPLE1.'
  <p class=\'tipContent\'>Canonical (or <a class=\'\' href=\'https://yoast.com/rel-canonical/#canonical-link\' title=\'rel=canonical: the ultimate guide to canonical URLs • Yoast\' rel=\'nofollow\' target=\'_blank\'>Canonicalization</a>) enables you to tell search engines that another similar web page is actually the same as yours. Use this only if you are repurposing (or basically copying) content from another external web page. Think of this as <i class=\'emph\'>citing the source</i> of the content from which you are copying. Otherwise, leave blank.<br/><br/>If you wish to canonicalize this whole article, copy/paste the provided link code into the field below (replacing &ldquo;Source URL&rdquo; with <i class=\'emph\'>actual</i> URL).</p>
'.TIP_TXT_SIMPLE2.' id="editCanonical"></span><script type="text/javascript">$("#editCanonical").LiteTooltip();</script>
'); // {$TipAdminArticleCanon}
define('TIP_ADMIN_ARTICLE_APPROVED', TIP_TXT_SIMPLE1.'
  <p class=\'tipContent\'>In order to <i class=\'emph\'>publish your article</i> and remove it from the <i class=\'emph\'>&ldquo;Pending Articles&rdquo;</i> status, you must select option <span class=\'emph\'>Yes</span> under <span class=\'emph\'>Approved?</span> label.</p>
'.TIP_TXT_SIMPLE2.' id="editApproved"></span><script type="text/javascript">$("#editApproved").LiteTooltip();</script>
'); // {$TipAdminArticleApproved}
define('TIP_ADMIN_ARTICLE_ADD', TIP_TXT_SIMPLE1.'
  <p class=\'tipContent\'>Articles can be written about anything (that\'s legal) you want! Typically, the function of articles is to a) attract potential customers with content that\'s interesting or informative, and b) generate pageviews and site engagement with content that\'s shareable, light-hearted, or outright provocative. This article will display within widgets throughout the site.</p>
'.TIP_TXT_SIMPLE2.' id="articleAdd"></span><script type="text/javascript">$("#articleAdd").LiteTooltip();</script>
'); // {$TipAdminArticleAdd}
define('TIP_ADMIN_ARTICLE_ADD_TITLE', TIP_TXT_HELPFULWARN1.'
<div class=\'template\'>
  <h4>New Article Title/URL</h4>
  <p class=\'\'>The new title you create in the field below will also <span class=\'emph-i\'>generate the URL/URI path</span> (web address) for your new article. <span class=\'emph clr-danger\'>This is irreversable</span>, and it\'s recommended at first, to treat this title field as just the creation of your article\'s web address.</p>
  <p class=\'\'>When creating your new web address, it\'s <span class=\'emph clr-danger\'>critical</span> that you <span class=\'emph clr-danger\'>avoid special characters</span>. Examples of &ldquo;reserved&rdquo; characters <span class=\'emph-i\'>not</span> intended for url\'s/uri\'s are: &ast;, &lcub;&rcub;, &lbrack;&rbrack;, &Hat;, &commat;, &copy;, &dollar;, &ldquo;&rdquo;, etc (see full list <a href=\'https://en.wikipedia.org/wiki/Percent-encoding#Percent-encoding_reserved_characters\' title=\'Percent-encoding - Wikipedia\' target=\'_blank\' class=\'clr-primary\'>here</a>).</p>
  <p class=\'\'>Also, be sure your new web address is properly and deliberately thought through. We recommend article titles that begin with frequently searched keywords. Examples of this might be, &ldquo;Top Selling &lcub;Your Product&rcub;,&rdquo; &ldquo;Best &lcub;Your Product&rcub; for Families,&rdquo; &ldquo;How to Find the Best &lcub;Your Service&rcub;,&rdquo; or &ldquo;List of the Best &lcub;Your Industry&rcub;.&rdquo;</p>
  <p class=\'\'>Once saved (<span class=\'bg-warning clr-wht\' style=\'border-color:#eea236\'> SAVE </span>), your article title (as seen in the browser tab) can be easily edited afterwards, although the web address of your article cannot. It may be necessary to edit the title to be more readable and appropriate for <span class=\'emph-i\'>matching keywords and terms</span> for which your article is being optimized. See helpful <a class=\'clr-primary\' href=\'https://moz.com/learn/seo/title-tag\' title=\'Title Tag | Moz\' rel=\'nofollow\' target=\'_blank\'>article on page titles</a> from Moz.com.</p>
</div>
'.TIP_TXT_HELPFULWARN2.' id="articleTitle"></span><script type="text/javascript">$("#articleTitle").LiteTooltip();</script>
'); // {$TipAdminArticleAddTitle}
define('TIP_ADMIN_ARTICLE_ADD_CONTENT', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>New Article Content</h4>
  <p class=\'\'>You will write your article content in the text editor below. Your <i class=\'emph\'>page title will also be your main heading/headline</i>, so there is no need to create an H1 within the text editor. You have the ability to write, style, and format your article page with unlimited creativity. This text editor is robust, and enables each user/author to include, as with most online text editors, headings, text formatting, bullet-lists, hypertext links, images, videos, tables, emoticons, and more.</p>
  <p class=\'\'>Be sure to take advantage of our <i class=\'emph\'>Help with SEO</i><i class=\'fntsz13 mgb8 faHlp fa-question-circle\'></i> (top of page) as you\'re developing your content. Keep in mind, conforming to proper search engine optimization principles, guidelines, and rules will cause your published article pages to obtain more views, acquire more traffic, and generate more interaction from potential customers.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="articleText"></span><script type="text/javascript">$("#articleText").LiteTooltip();</script>
'); // {$TipAdminArticleAddContent}

// ======== section/feed pages ======== //
define('TIP_ADMIN_SECTION_ADD', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Add New Section</h4>
  <p class=\'\'>Here, much like a newspaper <span class=\'emph\'>section</span> (e.g., Sports, Local, Classifieds), you may add a section to your site. This gives you the ability to organize your articles within these custom categories you create. These sections have a unique, published <i class=\'emph\'>section page</i>, as well as <i class=\'emph\'>display widgets</i> which can be seen on sidebars throughout the site.</p>
  <p class=\'\'>You may create customized sections for the purpose of organizing your content throughout your website. You may list your <i class=\'emph\'>Articles</i>, <i class=\'emph\'>SubTopics</i>, and <i class=\'emph\'>GeoCategories</i> within these custom sections.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="addSection"></span><script type="text/javascript">$("#addSection").LiteTooltip();</script>
'); // {$TipAdminSectionAdd}
define('TIP_ADMIN_SECTION_ADD_TITLE', TIP_TXT_HELPFULWARN1.'
<div class=\'template\'>
  <h4>New Section Title/URL</h4>
  <p class=\'\'>The new title you create for your section in the field below will also generate the <span class=\'emph-i\'>generate the URL/URI path</span> (web address) for your new section page. <span class=\'emph clr-danger\'>This is irreversable</span>, and it\'s recommended at first, to treat this title field as just the creation of your new section\'s web address.</p>
  <p class=\'\'>When creating your new section web address, it\'s <span class=\'emph clr-danger\'>critical</span> that you <span class=\'emph clr-danger\'>avoid special characters</span>. Examples of &ldquo;reserved&rdquo; characters <span class=\'emph-i\'>not</span> intended for url\'s/uri\'s are: &ast;, &lcub;&rcub;, &lbrack;&rbrack;, &Hat;, &commat;, &copy;, &dollar;, &ldquo;&rdquo;, etc (see full list <a href=\'https://en.wikipedia.org/wiki/Percent-encoding#Percent-encoding_reserved_characters\' title=\'Percent-encoding - Wikipedia\' rel=\'nofollow\' target=\'_blank\' class=\'clr-primary\'>here</a>).</p>
  <p class=\'\'>Also, be sure your new section title/web address is properly and deliberately thought through. We recommend section titles related to your industry; such as, &ldquo;Related Articles,&rdquo; &ldquo;Popular,&rdquo; &ldquo;Business,&rdquo; &ldquo;News,&rdquo; or simply &ldquo;Blog Posts.&rdquo;</p>
</div>
'.TIP_TXT_HELPFULWARN2.' id="sectionName"></span><script type="text/javascript">$("#sectionName").LiteTooltip();</script>
'); // {$TipAdminSectionAddTitle}

define('TIP_ADMIN_SECTION_CHOOSE', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Section List</h4>
  <p class=\'\'>Like a newspaper <span class=\'emph\'>section</span> (Sports, Local, Classifieds), you can organize this page within a category (or multiple categories). Doing this will place the article within a display box/widget, which will be published to the <i class=\'emph\'>section page</i> and the <i class=\'emph\'>section display widgets</i>.</p>
  <p class=\'\'>You may create customized sections for the purpose of organizing your content throughout your website. This can be done in the <a class=\'emph clr-primary\' href=\'/protected/feedadmin/&dji=ZG9IZWxwZXIoIlZpZXdBZGRGZWVkIiwiRmVlZCIsIm91dGVyX2NvbnRlbnQiLDEsIiIsMCk7\' title=\'Add Section Admin\' rel=\'\' target=\'_blank\'>Add Section</a> area of your site admin. Also, you can edit/modify existing sections in the <span class=\'emph-i\'>Section Search</span> area of the admin.</p>
</div>
" data-location="top-right" data-opacity="1" data-textalign="left" data-margin="3" data-padding="4" data-width="700" data-shadow="1" data-delay="1" data-trigger="click" class="faTxt fa-info-circle" id="sectionList"></span><script type="text/javascript">$("#sectionList").LiteTooltip();</script>
'); // {$TipAdminSectionChoose}
define('TIP_ADMIN_SUBTOPIC_CHOOSE', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>SubTopic List</h4>
  <p class=\'\'>Here, you can organize/link this content to a SubTopic page of your choice. Doing this will place this content within a display box/widget off to the side, or at the bottom of the subtopic article.</p>
</div>
" data-location="top-right" data-opacity="1" data-textalign="left" data-margin="3" data-padding="4" data-width="700" data-shadow="1" data-delay="1" data-trigger="click" class="faTxt fa-info-circle" id="sectionList"></span><script type="text/javascript">$("#sectionList").LiteTooltip();</script>
'); // {$TipAdminSubTopicChoose}

// ======== pages/foundation pages ======== //
define('TIP_ADMIN_PAGES_TITLE', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Page Title</h4>
  <p class=\'\'>In the field below, you can edit the title of your page. However, this will <span class=\'emph-i\'>only effect the title</span> of the page (as seen in the browser tab), and will <span class=\'emph-i\'>not effect the URL</span> (or web address) of the page.</p>
  <p class=\'\'>Keep in mind that <span class=\'emph-i\'>page titles are critical</span> to the page\'s optimization and <span class=\'fntsty-i\'>presence in organic search engine results</span>. So, when editing your page title, remember to do this with a deliberate purpose in mind. We recommend article titles that begin with frequently searched keywords. See helpful <a class=\'clr-primary\' href=\'https://moz.com/learn/seo/title-tag\' title=\'Title Tag | Moz\' rel=\'nofollow\' target=\'_blank\'>article on page titles</a> from Moz.com.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="pageTitle"></span><script type="text/javascript">$("#pageTitle").LiteTooltip();</script>
'); // {$TipAdminPagesTitle}
define('TIP_ADMIN_PAGES_CONTENT', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Page Content</h4>
  <p class=\'\'>Here you may edit your page content in the text editor below. Your <i class=\'emph\'>page title will also be your main heading/headline</i>, so there is no need to create an H1 within the text editor. You have the ability to write, style, and format your page with unlimited creativity. This text editor is robust, and enables each user/author to include, as with most online text editors, headings, text formatting, bullet-lists, hypertext links, images, videos, tables, emoticons, and more.</p>
  <p class=\'\'>Be sure to take advantage of our <i class=\'emph\'>Help with SEO</i><i class=\'fntsz13 mgb8 faHlp fa-question-circle\'></i> (top of page) as you\'re developing your content. Keep in mind, conforming to proper search engine optimization principles, guidelines, and rules will cause your published pages to obtain more views, acquire more traffic, and generate more interaction from potential customers.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="pageContent"></span><script type="text/javascript">$("#pageContent").LiteTooltip();</script>
'); // {$TipAdminPagesContent}
define('TIP_ADMIN_PAGES_DESCRIP', TIP_TXT_SIMPLE1.'
  <p class=\'tipContent\'>This is the <span class=\'emph\'>description</span> or <span class=\'emph\'>call-to-action</span> for your page, which will display below the url in search engine results pages. Including keywords in your page description is helpful, and it\'s best to <i class=\'emph\'>limit to 164 characters</i>.</p>
'.TIP_TXT_SIMPLE2.' id="editMetaDescr"></span><script type="text/javascript">$("#editMetaDescr").LiteTooltip();</script>
'); // {$TipAdminPagesDescrip}
define('TIP_ADMIN_PAGES_PARAM', TIP_TXT_SIMPLE1.'
  <p class=\'tipContent\'>In this box, you can add CSS styles or scripts (such as javascript or JSON-LD) to the header file of your page. Examples of code you may want to include are schema structured data markup, tracking codes, or simply some CSS.</p>
'.TIP_TXT_SIMPLE2.' id="pageParameters"></span><script type="text/javascript">$("#pageParameters").LiteTooltip();</script>
'); // {$TipAdminPagesParam}
define('TIP_ADMIN_PAGES_ADD', TIP_TXT_SIMPLE1.'
  <p class=\'tipContent\'>This page will function as a &ldquo;foundational&rdquo; type of page. Foundation pages are meant to provide information about your business or company, such as; your product(s), your mission statement, or your services. These pages should be found within your main navigation menu. Presently, these pages cannot be linked to display within any of the automated widgets found throughout your website.</p>
'.TIP_TXT_SIMPLE2.' id="addPages"></span><script type="text/javascript">$("#addPages").LiteTooltip();</script>
'); // {$TipAdminPagesAdd}
define('TIP_ADMIN_PAGES_ADD_TITLE', TIP_TXT_HELPFULWARN1.'
<div class=\'template\'>
  <h4>New Page Title/URL</h4>
  <p class=\'\'>The new title you create in the field below will also <span class=\'emph-i\'>generate the URL/URI path</span> (web address) for your new page. <span class=\'emph clr-danger\'>This is irreversable</span>, and it\'s recommended at first, to treat this title field as just the creation of your page\'s web address.</p>
  <p class=\'\'>When creating your new web address, it\'s <span class=\'emph clr-danger\'>critical</span> that you <span class=\'emph clr-danger\'>avoid special characters</span>. Examples of &ldquo;reserved&rdquo; characters <span class=\'emph-i\'>not</span> intended for url\'s/uri\'s are: &ast;, &lcub;&rcub;, &lbrack;&rbrack;, &Hat;, &commat;, &copy;, &dollar;, &ldquo;&rdquo;, etc (see full list <a href=\'https://en.wikipedia.org/wiki/Percent-encoding#Percent-encoding_reserved_characters\' title=\'Percent-encoding - Wikipedia\' rel=\'nofollow\' target=\'_blank\' class=\'clr-primary\'>here</a>).</p>
  <p class=\'\'>Also, be sure your new page title/web address is properly and deliberately thought through. We recommend page titles that begin with frequently searched keywords. Once saved (<span class=\'bg-warning clr-wht\' style=\'border-color:#eea236\'> SAVE </span>), your page title (as seen in the browser tab) can be easily edited afterwards, although the web address of your page cannot. It may be necessary to edit the title to be more readable and appropriate for <span class=\'emph-i\'>matching keywords and terms</span> for which your page is being optimized. See helpful <a class=\'clr-primary\' href=\'https://moz.com/learn/seo/title-tag\' title=\'Title Tag | Moz\' rel=\'nofollow\' target=\'_blank\'>article on page titles</a> from Moz.com.</p>
</div>
'.TIP_TXT_HELPFULWARN2.' id="pageTitle"></span><script type="text/javascript">$("#pageTitle").LiteTooltip();</script>
'); // {$TipAdminPagesAddTitle}
define('TIP_ADMIN_PAGES_ADD_CONTENT', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>New Page Content</h4>
  <p class=\'\'>You will write your page content in the text editor below. Your <i class=\'emph\'>page title will also be your main heading/headline</i>, so there is no need to create an H1 within the text editor. You have the ability to write, style, and format your page with unlimited creativity. This text editor is robust, and enables each user/author to include, as with most online text editors, headings, text formatting, bullet-lists, hypertext links, images, videos, tables, emoticons, and more.</p>
  <p class=\'\'>Be sure to take advantage of our <i class=\'emph\'>Help with SEO</i><i class=\'fntsz13 mgb8 faHlp fa-question-circle\'></i> (top of page) as you\'re developing your content. Keep in mind, conforming to proper search engine optimization principles, guidelines, and rules will cause your published pages to obtain more views, acquire more traffic, and generate more interaction from potential customers.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="pageContents"></span><script type="text/javascript">$("#pageContents").LiteTooltip();</script>
'); // {$TipAdminPagesAddContent}
define('TIP_ADMIN_PAGES_ADD_DESCRIP', TIP_TXT_SIMPLE1.'
  <p class=\'tipContent\'>This is the <span class=\'emph\'>description</span> or <span class=\'emph\'>call-to-action</span> for your article, which will display below the url in the search engine results pages. Must <i class=\'emph\'>limit to 164 characters</i>. Also, avoid single [\' \'] and double quotes [&ldquo; &rdquo;]; instead, use <a class=\'\' href=\'https://www.w3.org/wiki/Common_HTML_entities_used_for_typography\' title=\'Common HTML entities used for typography - W3C Wiki\' rel=\'nofollow\' target=\'_blank\'>common HTML entities</a>.</p>
'.TIP_TXT_SIMPLE2.' id="metaDescr"></span><script type="text/javascript">$("#metaDescr").LiteTooltip();</script>
'); // {$TipAdminPagesAddDescrip}

// ======== topic/group pages ======== //
define('TIP_ADMIN_TOPIC_TITLE', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Topic Title</h4>
  <p class=\'\'>In the field below, you can edit the title of your topic. However, this will <span class=\'emph-i\'>only effect the title</span> of the page (as seen in the browser tab), and will <span class=\'emph-i\'>not effect the URL</span> (or web address) of the topic.</p>
  <p class=\'\'>Keep in mind that <span class=\'emph-i\'>page titles are critical</span> to the page\'s optimization and <span class=\'fntsty-i\'>presence in organic search engine results</span>. So, when editing your topic title, remember to do this with a deliberate purpose in mind. We recommend article titles that begin with frequently searched keywords. See helpful <a class=\'clr-primary\' href=\'https://moz.com/learn/seo/title-tag\' title=\'Title Tag | Moz\' rel=\'nofollow\' target=\'_blank\'>article on page titles</a> from Moz.com.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="topicTitle"></span><script type="text/javascript">$("#topicTitle").LiteTooltip();</script>
'); // {$TipAdminTopicTitle}
define('TIP_ADMIN_TOPIC_CONTENT', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Topic Content</h4>
  <p class=\'\'>Here you may edit your topic content in the text editor below. Your <i class=\'emph\'>page title will also be your main heading/headline</i>, so there is no need to create an H1 within the text editor. You have the ability to write, style, and format your topic page with unlimited creativity. This text editor is robust, and enables each user/author to include, as with most online text editors, headings, text formatting, bullet-lists, hypertext links, images, videos, tables, emoticons, and more.</p>
  <p class=\'\'>Be sure to take advantage of our <i class=\'emph\'>Help with SEO</i><i class=\'fntsz13 mgb8 faHlp fa-question-circle\'></i> (top of page) as you\'re developing your content. Keep in mind, conforming to proper search engine optimization principles, guidelines, and rules will cause your published topic pages to obtain more views, acquire more traffic, and generate more interaction from potential customers.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="editTopicDesc"></span><script type="text/javascript">$("#editTopicDesc").LiteTooltip();</script>
'); // {$TipAdminTopicContent}
define('TIP_ADMIN_TOPIC_GEO', TIP_TXT_SIMPLE1.'
  <p class=\'tipContent\'>Here, you can choose from which existing GeoCategory you want this Topic page to display as a sidebar widget.</p>
'.TIP_TXT_SIMPLE2.' id="geoCategoryID"></span><script type="text/javascript">$("#geoCategoryID").LiteTooltip();</script>
'); // {$TipAdminTopicGeo}
define('TIP_ADMIN_TOPIC_ADD', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Add New Topic</h4>
  <p class=\'\'>The primary purposes behind topic pages are three-fold; 1) Topics establish and expand - in detail - the &ldquo;topics&rdquo; of your industry. For example, if you were selling books, your topics may be the genres of books that you sell (Biographical, Science Fiction, or Fantasy, etc).</p>
  <p class=\'\'>2) Topics support the GeoCategory pages, which are primarily geo-targeted landing pages for your products/services you provide to the public (such as, books!). This support of the GeoCategories is enhanced by displaying as sidebar widgets on all GeoCategory pages.</p>
  <p class=\'\'>3) Topics provide more diverse content for your website. This creates a better user experience while providing greater opportunity for customer interaction and extended browsing on your site. In addition, automated widgets, that display these topic pages, can also be found on Foundation pages, in addition to the GeoCategory pages.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="topicAdd"></span><script type="text/javascript">$("#topicAdd").LiteTooltip();</script>
'); // {$TipAdminTopicAdd}
define('TIP_ADMIN_TOPIC_ADD_TITLE', TIP_TXT_HELPFULWARN1.'
<div class=\'template\'>
  <h4>New Topic Title/URL</h4>
  <p class=\'\'>The new title you create in the field below will also <span class=\'emph-i\'>generate the URL/URI path</span> (web address) for your new topic page. <span class=\'emph clr-danger\'>This is irreversable</span>, and it\'s recommended at first, to treat this title field as just the creation of your topic\'s web address.</p>
  <p class=\'\'>When creating your new web address, it\'s <span class=\'emph clr-danger\'>critical</span> that you <span class=\'emph clr-danger\'>avoid special characters</span>. Examples of &ldquo;reserved&rdquo; characters <span class=\'emph-i\'>not</span> intended for url\'s/uri\'s are: &ast;, &lcub;&rcub;, &lbrack;&rbrack;, &Hat;, &commat;, &copy;, &dollar;, &ldquo;&rdquo;, etc (see full list <a href=\'https://en.wikipedia.org/wiki/Percent-encoding#Percent-encoding_reserved_characters\' title=\'Percent-encoding - Wikipedia\' rel=\'nofollow\' target=\'_blank\' class=\'clr-primary\'>here</a>). Also, be sure your new topic title/web address is properly and deliberately thought through. We recommend topic titles that begin with frequently searched keywords.</p>
  <p class=\'\'>Once saved (<span class=\'bg-warning clr-wht\' style=\'border-color:#eea236\'> SAVE </span>), your topic title (as seen in the browser tab) can be easily edited afterwards, although the web address of your topic cannot. It may be necessary to edit the title to be more readable and appropriate for <span class=\'emph-i\'>matching keywords and terms</span> for which your topic page is being optimized. See helpful <a class=\'clr-primary\' href=\'https://moz.com/learn/seo/title-tag\' title=\'Title Tag | Moz\' rel=\'nofollow\' target=\'_blank\'>article on page titles</a> from Moz.com.</p>
</div>
'.TIP_TXT_HELPFULWARN2.' id="topicTitle"></span><script type="text/javascript">$("#topicTitle").LiteTooltip();</script>
'); // {$TipAdminTopicAddTitle}
define('TIP_ADMIN_TOPIC_ADD_CONTENT', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>New Topic Content</h4>
  <p class=\'\'>You will write your topic content in the text editor below. Your <i class=\'emph\'>page title will also be your main heading/headline</i>, so there is no need to create an H1 within the text editor. You have the ability to write, style, and format your topic page with unlimited creativity. This text editor is robust, and enables each user/author to include, as with most online text editors, headings, text formatting, bullet-lists, hypertext links, images, videos, tables, emoticons, and more.</p>
  <p class=\'\'>Be sure to take advantage of our <i class=\'emph\'>Help with SEO</i><i class=\'fntsz13 mgb8 faHlp fa-question-circle\'></i> (top of page) as you\'re developing your content. Keep in mind, conforming to proper search engine optimization principles, guidelines, and rules will cause your published topic pages to obtain more views, acquire more traffic, and generate more interaction from potential customers.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="topicDesc"></span><script type="text/javascript">$("#topicDesc").LiteTooltip();</script>
'); // {$TipAdminTopicAddContent}

// ======== topic/subtopic pages ======== //
define('TIP_ADMIN_SUBTOPIC_TITLE', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>SubTopic Title</h4>
  <p class=\'\'>The title of your subtopic will also <span class=\'emph-i\'>generate the URL/URI path</span> (web address) for your subtopic page. Remember, the subtopic page is <i class=\'emph-i\'>unique</i> in that the url/uri is <i class=\'emph\'>dynamic</i>. This means if you change the page title of this subtopic, the <span class=\'emph-i\'>web address will change</span> as well. Keep this in mind, because once changed, the old web address <i class=\'emph-i\'>will no longer exist</i>; therefore, if you have any backlinks to the previous url/web address, it will become a <span class=\'emph clr-danger\'>broken link</span>.</p>
  <p class=\'\'>Remember, if you change your subtopic web address, it\'s <span class=\'emph clr-danger\'>critical</span> that you <span class=\'emph clr-danger\'>avoid special characters</span>. Examples of &ldquo;reserved&rdquo; characters <span class=\'emph-i\'>not</span> intended for url\'s/uri\'s are: &ast;, &lcub;&rcub;, &lbrack;&rbrack;, &Hat;, &commat;, &copy;, &dollar;, &ldquo;&rdquo;, etc (see full list <a href=\'https://en.wikipedia.org/wiki/Percent-encoding#Percent-encoding_reserved_characters\' title=\'Percent-encoding - Wikipedia\' rel=\'nofollow\' target=\'_blank\' class=\'clr-primary\'>here</a>).</p>
  <p class=\'\'>Once saved (<span class=\'bg-warning clr-wht\' style=\'border-color:#eea236\'> SAVE </span>), your subtopic title (as seen in the browser tab) can be easily edited afterwards, although the web address of your subtopic cannot. It may be necessary to edit the title to be more readable and appropriate for <span class=\'emph-i\'>matching keywords and terms</span> for which your subtopic page is being optimized. See helpful <a class=\'clr-primary\' href=\'https://moz.com/learn/seo/title-tag\' title=\'Title Tag | Moz\' rel=\'nofollow\' target=\'_blank\'>article on page titles</a> from Moz.com.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="editSubtopicTitle"></span><script type="text/javascript">$("#editSubtopicTitle").LiteTooltip();</script>
'); // {$TipAdminSubtopicTitle}
define('TIP_ADMIN_SUBTOPIC_CONTENT', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>SubTopic Content</h4>
  <p class=\'\'>Here you may edit your PAGETYPE content in the text editor below. Your <i class=\'emph\'>page title will also be your main heading/headline</i>, so there is no need to create an H1 within the text editor. You have the ability to write, style, and format your PAGETYPE page with unlimited creativity. This text editor is robust, and enables each user/author to include, as with most online text editors, headings, text formatting, bullet-lists, hypertext links, images, videos, tables, emoticons, and more.</p>
  <p class=\'\'>Be sure to take advantage of our <i class=\'emph\'>Help with SEO</i><i class=\'fntsz13 mgb8 faHlp fa-question-circle\'></i> (top of page) as you\'re developing your content. Keep in mind, conforming to proper search engine optimization principles, guidelines, and rules will cause your published PAGETYPE pages to obtain more views, acquire more traffic, and generate more interaction from potential customers.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="subTopicContent"></span><script type="text/javascript">$("#subTopicContent").LiteTooltip();</script>
'); // {$TipAdminSubtopicContent}
define('TIP_ADMIN_SUBTOPIC_TOPIC', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Choose Topic</h4>
  <p class=\'\'>Here, you can link this SubTopic page to its <i class=\'emph\'>relevant</i> <span class=\'emph\'>Topic</span>. By doing this, you are enabling this page to be linked in a display widget from within the main Topic page chosen. Below, you can get more specific by choosing under which <i class=\'emph\'>section</i> of the Topic page you want this SubTopic page link to display.</p>
  <p class=\'\'>Having your SubTopics listed and linked-to from the main Topic page makes for a great user experience, as well as good SEO for your website content.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="chooseTopic"></span><script type="text/javascript">$("#chooseTopic").LiteTooltip();</script>
'); // {$TipAdminSubtopicTopic}
define('TIP_ADMIN_SUBTOPIC_ADD', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Add New SubTopic</h4>
  <p class=\'\'>The purpose behind <span class=\'emph\'>subtopic</span> pages are two-fold; 1) Subtopics will augment and provide greater depth to the existing topic pages written for your business and/or industry. This subtopic page will be linked to from a display widget within the body of its <span class=\'emph-i\'>related topic page</span> of your choosing (see &ldquo;Choose Related Topic&rdquo; below). For example, if you were selling books, your subtopics may be about the sub-genres (Thriller, Urban Fiction, Melodrama, etc) related to the <span class=\'emph-i\'>genres</span> published in your topic pages.</p>
  <p class=\'\'>2) Subtopics provide more diverse content for your website. This creates a better user experience while providing greater opportunity for customer interaction and extended browsing on your site. In addition, automated widgets, that display these subtopic pages, can also be found on Article pages, Foundation pages, and GeoCategory pages.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="addSubtopic"></span><script type="text/javascript">$("#addSubtopic").LiteTooltip();</script>
'); // {$TipAdminSubTopicAdd}
define('TIP_ADMIN_SUBTOPIC_ADD_TITLE', TIP_TXT_HELPFULWARN1.'
<div class=\'template\'>
  <h4>New SubTopic Title/URL</h4>
  <p class=\'\'>The new title you create for your subtopic in the field below will also generate the <span class=\'emph-i\'>generate the URL/URI path</span> (web address) for your new subtopic page. However, the subtopic page is <i class=\'emph-i\'>unique</i> in that the url/uri is <i class=\'emph\'>dynamic</i>. This means if you change the page title of this subtopic, the <span class=\'emph-i\'>web address will change</span> as well. Keep this in mind, because once changed, the old web address <i class=\'emph-i\'>will no longer exist</i>; therefore, if you have any backlinks to the previous url/web address, it will become a <span class=\'emph clr-danger\'>broken link</span>.</p>
  <p class=\'\'>Also, when creating your new subtopic web address, it\'s <span class=\'emph clr-danger\'>critical</span> that you <span class=\'emph clr-danger\'>avoid special characters</span>. Examples of &ldquo;reserved&rdquo; characters <span class=\'emph-i\'>not</span> intended for url\'s/uri\'s are: &ast;, &lcub;&rcub;, &lbrack;&rbrack;, &Hat;, &commat;, &copy;, &dollar;, &ldquo;&rdquo;, etc (see full list <a href=\'https://en.wikipedia.org/wiki/Percent-encoding#Percent-encoding_reserved_characters\' title=\'Percent-encoding - Wikipedia\' rel=\'nofollow\' target=\'_blank\' class=\'clr-primary\'>here</a>).</p>
  <p class=\'\'>Once saved (<span class=\'bg-warning clr-wht\' style=\'border-color:#eea236\'> SAVE </span>), your subtopic title (as seen in the browser tab) can be easily edited afterwards, although the web address of your subtopic cannot. It may be necessary to edit the title to be more readable and appropriate for <span class=\'emph-i\'>matching keywords and terms</span> for which your subtopic page is being optimized. See helpful <a class=\'clr-primary\' href=\'https://moz.com/learn/seo/title-tag\' title=\'Title Tag | Moz\' rel=\'nofollow\' target=\'_blank\'>article on page titles</a> from Moz.com.</p>
</div>
'.TIP_TXT_HELPFULWARN2.' id="subtopicTitle"></span><script type="text/javascript">$("#subtopicTitle").LiteTooltip();</script>
'); // {$TipAdminSubTopicAddTitle}
define('TIP_ADMIN_SUBTOPIC_ADD_CONTENT', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>New SubTopic Content</h4>
  <p class=\'\'>You will write your subtopic content in the text editor below. Your <i class=\'emph\'>page title will also be your main heading/headline</i>, so there is no need to create an H1 within the text editor. You have the ability to write, style, and format your subtopic page with unlimited creativity. This text editor is robust, and enables each user/author to include, as with most online text editors, headings, text formatting, bullet-lists, hypertext links, images, videos, tables, emoticons, and more.</p>
  <p class=\'\'>Be sure to take advantage of our <i class=\'emph\'>Help with SEO</i><i class=\'fntsz13 mgb8 faHlp fa-question-circle\'></i> (top of page) as you\'re developing your content. Keep in mind, conforming to proper search engine optimization principles, guidelines, and rules will cause your published subtopic pages to obtain more views, acquire more traffic, and generate more interaction from potential customers.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="subTopicContent"></span><script type="text/javascript">$("#subTopicContent").LiteTooltip();</script>
'); // {$TipAdminSubTopicAddContent}
define('TIP_ADMIN_SUBTOPIC_ADD_TOPIC', TIP_TXT_SIMPLE1.'
<p class=\'tipContent\'>Choose the related topic for this subtopic. Then, this subtopic page will be linked from a widget within the body of this <span class=\'emph-i\'>related topic page</span> you choose.</p>
'.TIP_TXT_SIMPLE2.' id="myTopic"></span><script type="text/javascript">$("#myTopic").LiteTooltip();</script>
'); // {$TipAdminSubTopicAddTopic}

// ======== glossary pages ======== //
define('TIP_ADMIN_GLOSSARY_ADD', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Add Glossary Term</h4>
  <p class=\'\'>Your glossary is a vocabulary or collection of words which will a) be automatically linked from within your GeoCategory pages, and b) be typically composed of <a class=\'\' href=\'/Glossary/Esoteric/\' title=\'Esoteric | Red Frog Pilot\' rel=\'\' target=\'_blank\'>esoteric</a> terms and industry <a class=\'\' href=\'/Glossary/Jargon/\' title=\'Jargon | Red Frog Pilot\' rel=\'\' target=\'_blank\'>jargon</a> (links provided are examples of glossary terms).</p>
  <p class=\'\'>Having a glossary is useful for user experience, as well as for search engine optimization. Place your term below, and provide a thorough definition. If you copy your definition content from another site (e.g., dictionary.com, merriam-webster.com, or wikipedia.org), it\'s highly recommended to provide a link back to your source as a citation. Once saved, a webpage for this glossary term will be published.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="addGlossary"></span><script type="text/javascript">$("#addGlossary").LiteTooltip();</script>
'); // {$TipAdminGlossaryAdd}

// ======== listing pages ======== //
define('TIP_ADMIN_LISTING', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Edit Listing</h4>
  <p class=\'\'>Here you may edit/modify your listing. To make your listing more appealing visually, you may add a featured image to this listing. Remember, although a listing <span class=\'emph-i\'>will not</span> generate its own unique page url, you may use <span class=\'emph-i\'>any</span> web address/url as your listing. Listings can be internal links (Articles, Topics, GeoCategories) or external links (Wiki pages, Amazon products, etc); and will open the link used in your listing from the display widget(s) chosen.</p>
  <p class=\'\'>Below, you can choose from which page widgets you want this listing to display. This helps with developing unique content on your GeoCategory pages, and also provides good user experience when listings are strategically placed on pages relevant to your listing content.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="editListing"></span><script type="text/javascript">$("#editListing").LiteTooltip();</script>
'); // {$TipAdminListing}
define('TIP_ADMIN_LISTING_ADD', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Add Listing</h4>
  <p class=\'\'>Listings are simply another way of developing content for variety - seen <span class=\'emph-i\'>only</span> in display widgets throughout the site. Although a listing <span class=\'emph-i\'>will not</span> generate its own unique page url, you may use <span class=\'emph-i\'>any</span> web address/url as your listing. Listings can be internal links (Articles, Topics, GeoCategories) or external links (Wiki pages, Amazon products, etc); and will open the link used in your listing from the display widget(s) chosen.</p>
  <p class=\'\'>Below, you can choose from which page widgets you want this listing to display. This helps with developing unique content on your GeoCategory pages, and also provides good user experience when listings are strategically placed on pages relevant to your listing content.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="addListing"></span><script type="text/javascript">$("#addListing").LiteTooltip();</script>
'); // {$TipAdminListingAdd}

// ======== geocategory pages ======== //
define('TIP_ADMIN_GEOCAT_TITLE', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>GeoCategory Title</h4>
  <p class=\'\'>In the field below, you can edit the title of your GeoCategory. However, this will <span class=\'emph-i\'>only effect the title</span> of the page (as seen in the browser tab), and will <span class=\'emph-i\'>not effect the URL</span> (or web address) of the geocategory.</p>
  <p class=\'\'>Keep in mind that <span class=\'emph-i\'>page titles are critical</span> to the page\'s optimization and <span class=\'fntsty-i\'>presence in organic search engine results</span>. So, when editing your geocategory title, remember to do this with a deliberate purpose in mind. We recommend article titles that begin with frequently searched keywords. See helpful <a class=\'clr-primary\' href=\'https://moz.com/learn/seo/title-tag\' title=\'Title Tag | Moz\' rel=\'nofollow\' target=\'_blank\'>article on page titles</a> from Moz.com.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="gcName"></span><script type="text/javascript">$("#gcName").LiteTooltip();</script>
'); // {$TipAdminGeoCatTitle}
define('TIP_ADMIN_GEOCAT_PARENT_CONTENT', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Category Parent Content</h4>
  <p class=\'\'>The category parent page is <i class=\'emph-i\'>one of three</i> content pieces that make up a complete GeoCategory topic. This parent page is <span class=\'emph clr-danger\'>required</span> in order for the geocategory state and city pages to function (meaning, the state and city pages will not display).</p>
  <p class=\'\'>Here you may edit your category parent content in the text editor below. Your <i class=\'emph\'>page title will NOT be your main heading/headline</i>, so you WILL want to create an H1 within the text editor matching your page title. You have the ability to write, style, and format your category page with unlimited creativity. This text editor is robust, and enables each user/author to include, as with most online text editors, headings, text formatting, bullet-lists, hypertext links, images, videos, tables, emoticons, and more.</p>
  <p class=\'\'>Be sure to take advantage of our <i class=\'emph\'>Help with SEO</i><i class=\'fntsz13 mgb8 faHlp fa-question-circle\'></i> (top of page) as you\'re developing your content. Keep in mind, conforming to proper search engine optimization principles, guidelines, and rules will cause your published geocategory pages to obtain more views, acquire more traffic, and generate more interaction from potential customers.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="gcParent"></span><script type="text/javascript">$("#gcParent").LiteTooltip();</script>
'); // {$TipAdminGeoCatParentContent}
define('TIP_ADMIN_GEOCAT_STATE_CONTENT_ONE', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>GeoCategory State Content - Intro</h4>
  <p class=\'\'>The GeoCategory <span class=\'emph\'>state page</span> has robust functionality, and is the <span class=\'emph\'>second of three</span> content pieces that make up a complete GeoCategory topic. The purpose of this page is to target geographical regions (states). Once published, this content piece will be <i class=\'emph-i\'>automatically</i> reproduced to <i class=\'fntsty-i\'>multiple</i> state pages that are all unique from one another.</p>
  <p class=\'\'><i class=\'emph-i\'>How many state pages will there be?</i> The amount of state pages published will depend on how many states have been <i class=\'fntsty-i\'>generated</i> in the <span class=\'emph\'>Region Admin</span> section. There are a total of 51, including Washington DC.</p>
</div>
<div class=\'template\'>
  <h4>&ldquo;Intro&rdquo; Text Box: Why Are There Two Text Editors?</h4>
  <p class=\'\'>Although <span class=\'emph-i\'>not yet functional in state pages</span>, the purpose of having two text editor boxes (State Page Intro &amp; State Page Static) for one content piece is for the ability to write &ldquo;alternate intro&rsquo;s.&rdquo; Presently, this can only be done with GeoCategory city pages.</p>
  <p class=\'\'>Here you may edit your geocategory state page content in the text editor below. Your <i class=\'emph\'>page title will NOT be your main heading/headline</i>, so you WILL want to create an H1 within the text editor matching your page title. You have the ability to write, style, and format your geocategory page with unlimited creativity. This text editor is robust, and enables each user/author to include, as with most online text editors, headings, text formatting, bullet-lists, hypertext links, images, videos, tables, emoticons, and more.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="gcStateIntro"></span><script type="text/javascript">$("#gcStateIntro").LiteTooltip();</script>
'); // {$TipAdminGeoCatStateContent1}
define('TIP_ADMIN_GEOCAT_STATE_CONTENT_TWO', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>GeoCategory State Content - Static</h4>
  <p class=\'\'>The purpose of this second <i class=\'emph-i\'>State Page (Static)</i> text editor box is to place content that you want to remain <i class=\'emph-i\'>&ldquo;static,&rdquo;</i> and therefore not be replaced (with the front-end published version of page) by alternate intro&rsquo;s (which would happen in the above <i class=\'fntsty-i\'>State Page Intro</i> text box). However, for now, this feature is <i class=\'emph-i\'>not yet functional</i> in state pages. Presently, this can only be done with <i class=\'fntsty-i\'>GeoCategory city pages</i>.</p>
  <p class=\'\'>So for now, you may place <i class=\'emph-i\'>all of your content in the above State Page Intro</i> text editor box. The published version of this page will display as intended.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="gcStateStat"></span><script type="text/javascript">$("#gcStateStat").LiteTooltip();</script>
'); // {$TipAdminGeoCatStateContent2}
define('TIP_ADMIN_GEOCAT_CITY_CONTENT_ONE', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>GeoCategory City Content - Intro</h4>
  <p class=\'\'>The GeoCategory <span class=\'emph\'>city page</span> is equally robust in its functionality, and is the <span class=\'emph\'>third of three</span> content pieces that make up a complete GeoCategory topic. The purpose of this page is to target geographical regions (cities or metro areas). Once published, this content piece will be <i class=\'emph-i\'>automatically</i> reproduced to <i class=\'fntsty-i\'>multiple</i> city pages that are all unique from one another.</p>
  <p class=\'\'><i class=\'emph-i\'>How many city pages will there be?</i> The amount of city pages published will depend on how many cities have been <i class=\'fntsty-i\'>generated</i> in the <span class=\'emph\'>Region Admin</span> section. The amount of city pages that can be generated could be as many as <i class=\'emph-i\'>10,000 or more!</i> <i class=\'fntsty-i\'>&hellip;and that&rsquo;s just from one GeoCategory topic</i>.</p>
</div>
<div class=\'template\'>
  <h4>&ldquo;Intro&rdquo; Text Box: Why Are There Two Text Editors?</h4>
  <p class=\'\'>In the text editor <span class=\'emph\'>City Page (Intro)</span> box below, you will write your <span class=\'emph\'>introduction</span> of the GeoCategory city page content. Your <i class=\'emph\'>page title will NOT be your main heading/headline</i>, so you WILL want to create an H1 within the text editor matching your page title. To add variety and uniqueness to the city pages, we recommend at some point in the future, having <i class=\'emph-i\'>alternate intro&rsquo;s</i> once your <i class=\'fntsty-i\'>total city region count</i> exceeds about 100. Alternate intro&rsquo;s can be written in the <i class=\'emph-i\'>Alternate Intro&rsquo;s for GeoCategory City Pages</i> section further down this page.</p>
  <p class=\'\'>The <i class=\'emph-i\'>&ldquo;Intro&rdquo; content</i> can be a few paragraphs or whatever you feel is necessary. A good rule-of-thumb is around <i class=\'emph-i\'>33% of the total page&rsquo;s content</i>. As with most text editors, you have the ability to include headings, text formatting, bullet-lists, hypertext links, images, videos, tables, and emoticons.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="gcCityIntro"></span><script type="text/javascript">$("#gcCityIntro").LiteTooltip();</script>
'); // {$TipAdminGeoCatCityContent1}
define('TIP_ADMIN_GEOCAT_CITY_CONTENT_TWO', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>GeoCategory City Content - Static</h4>
  <p class=\'tipContent\'>The purpose of this second <i class=\'emph-i\'>City Page (Static)</i> text editor box is to place content that you want to remain <i class=\'fntsty-i\'>&ldquo;static,&rdquo;</i> and therefore not be replaced (with the front-end published version of page) by alternate intro&rsquo;s (which would happen in the above <i class=\'fntsty-i\'>City Page Intro</i> text box). This will be the <i class=\'emph-i\'>remaining 67% of the city page&rsquo;s content</i>.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="gcCityStat"></span><script type="text/javascript">$("#gcCityStat").LiteTooltip();</script>
'); // {$TipAdminGeoCatCityContent2}
define('TIP_ADMIN_GEOCAT_VARIABLE_REGION_ST', TIP_TXT_STICKYNOTE1.'
<div class=\'template\'>
  <h4>The ~region~ Tag</h4>
    <p class=\'\'>Functional ONLY in GeoCategory <span class=\'emph\'>State</span> &amp; GeoCategory <span class=\'emph\'>City</span> pages, the <span class=\'emph\'>~region~</span> tag is simply the word <i>region</i> sandwiched between two tildes (~). Also, it is <i class=\'emph\'>case sensitive</i> and therefore needs to be <span class=\'emph\'>all lowercase</span> in order to function properly.</p>
    <p class=\'\'>The <span class=\'emph\'>~region~</span> tag functions as a <i>variable</i> for a state (or states), such as California or Texas; not unlike merge tags found in bulk email templates. The ~region~ tag can be used in <span class=\'emph\'>headings</span>, in <span class=\'emph\'>text content</span>, and as <span class=\'emph\'>html attribute values</span> (such as title, rel, or alt) as a <i>substitute</i> for any mention of state.</p>
    <p class=\'\'>Our system will display the correct corresponding state on the front-end of the published GeoCategory state page(s). For example, &ldquo;This product is found in all of our <i class=\'emph\'>~region~ locations</i>&rdquo; will read as, &ldquo;This product is found in all of our <i class=\'emph\'>Texas locations</i>&rdquo; when published.
    <br /><br />Examples of use within a GeoCategory state page: from ~region~ | in ~region~ | the state of ~region~ | ~region~ state.</p>
</div>
'.TIP_TXT_STICKYNOTE2.' id="regionTagSt"></span><script type="text/javascript">$("#regionTagSt").LiteTooltip();</script>
'); // {$TipAdminGeoCatVariableRegionSt}
define('TIP_ADMIN_GEOCAT_VARIABLE_REGION_CT', TIP_TXT_STICKYNOTE1.'
<div class=\'template\'>
  <h4>The ~region~ Tag</h4>
    <p class=\'\'>Functional ONLY in GeoCategory <span class=\'emph\'>State</span> &amp; GeoCategory <span class=\'emph\'>City</span> pages, the <span class=\'emph\'>~region~</span> tag is simply the word <i>region</i> sandwiched between two tildes (~). Also, it is <i class=\'emph\'>case sensitive</i> and therefore needs to be <span class=\'emph\'>all lowercase</span> in order to function properly.</p>
    <p class=\'\'>The <span class=\'emph\'>~region~</span> tag functions as a <i>variable</i> for a city (or cities), such as Los Angeles or New York City; not unlike merge tags found in bulk email templates. The ~region~ tag can be used in <span class=\'emph\'>headings</span>, in <span class=\'emph\'>text content</span>, and as <span class=\'emph\'>html attribute values</span> (such as title, rel, or alt) as a <i>substitute</i> for any mention of city.</p>
    <p class=\'\'>Our system will display the correct corresponding city on the front-end of the published GeoCategory city page(s). For example, &ldquo;This product is found at our <i class=\'emph\'>~region~ location</i>&rdquo; will read as, &ldquo;This product is found at our <i class=\'emph\'>Los Angeles location</i>&rdquo; when published.
    <br /><br />Examples of use within a GeoCategory city page: from the ~region~ area | in the ~region~ area | the city of ~region~ | near ~region~.</p>
</div>
'.TIP_TXT_STICKYNOTE2.' id="regionTagCt"></span><script type="text/javascript">$("#regionTagCt").LiteTooltip();</script>
'); // {$TipAdminGeoCatVariableRegionCt}
define('TIP_ADMIN_GEOCAT_VARIABLE_SEOIMAGE_PT', TIP_TXT_STICKYNOTE1.'
<div class=\'template\'>
  <h4>The ~seoimage~ Tag</h4>
    <p class=\'\'>The <span class=\'emph\'>~seoimage~</span> tag is simply <i class=\'emph\'>seoimage</i> sandwiched between two tildes (~). The <span class=\'emph\'>~seoimage~</span> tag functions as a <i>variable</i> for the placement of your <span class=\'emph\'>Featured Image</span>, which will display on the published version of this <span class=\'emph\'>category parent</span> page.</p>
    <p class=\'\'>The ~seoimage~ tag can be placed <i>anywhere</i> in the text editor above. Although this tag <span class=\'emph\'>can</span> be placed anywhere in your content, its placement should be <i class=\'emph\'>tested</i> and <i class=\'emph\'>adjusted</i> for optimal visual experience and design.</p>
    <p class=\'\'>Also, it is <span class=\'clr-danger\'>important to know</span> that the ~seoimage~ tag is <i class=\'emph\'>case sensitive</i> and therefore needs to be <span class=\'emph\'>all lowercase</span> in order to function and display properly on the published page.</p>
</div>
'.TIP_TXT_STICKYNOTE2.' id="seoimageTagPt"></span><script type="text/javascript">$("#seoimageTagPt").LiteTooltip();</script>
'); // {$TipAdminGeoCatVariableSEOImagePt}
define('TIP_ADMIN_GEOCAT_VARIABLE_SEOIMAGE_ST', TIP_TXT_STICKYNOTE1.'
<div class=\'template\'>
  <h4>The ~seoimage~ Tag</h4>
    <p class=\'\'>The <span class=\'emph\'>~seoimage~</span> tag is simply <i class=\'emph\'>seoimage</i> sandwiched between two tildes (~). The <span class=\'emph\'>~seoimage~</span> tag functions as a <i>variable</i> for the placement of your <span class=\'emph\'>Featured Image</span>, which will display on all published versions of your <span class=\'emph\'>geocategory state</span> pages.</p>
    <p class=\'\'>The ~seoimage~ tag can be placed <i>anywhere</i> in the text editor above. Although this tag <span class=\'emph\'>can</span> be placed anywhere in your content, its placement should be <i class=\'emph\'>tested</i> and <i class=\'emph\'>adjusted</i> for optimal visual experience and design.</p>
    <p class=\'\'><i class=\'emph clr-danger\'>&ast;Sidenote:</i> For variety among your state geocategory pages, you can <i class=\'emph\'>overwrite</i> the &ldquo;Featured Image&rdquo; for specific state pages. This can be done in the <span class=\'emph\'>GeoCategory Images</span> section of your admin. You can overwrite images <i class=\'emph\'>individually</i> via the <a class=\'clr-primary emph\' href=\'/protected/seoimageadmin/&dji=ZG9IZWxwZXIoIkFkZEltYWdlRm9ybSIsIlNFT0ltYWdlIiwib3V0ZXJfY29udGVudCIsMSwiIiwwKTs=\' title=\'Add New GeoCategory Image\' target=\'_blank\'>Add Image</a> tool, or you can overwrite images in <i class=\'emph\'>bulk</i> via the <a class=\'clr-primary emph\' href=\'/protected/seoimageadmin/&dji=ZG9IZWxwZXIoIkFkZEltYWdlQnVsa0Zvcm0iLCJTRU9JbWFnZSIsIm91dGVyX2NvbnRlbnQiLDEsIiIsMCk7\' title=\'Add Images in Bulk\' target=\'_blank\'>Bulk Add Images</a> tool.</p>
    <p class=\'\'>Also, it is <span class=\'clr-danger\'>important to know</span> that the ~seoimage~ tag is <i class=\'emph\'>case sensitive</i> and therefore needs to be <span class=\'emph\'>all lowercase</span> in order to function and display properly on the published page.</p>
</div>
'.TIP_TXT_STICKYNOTE2.' id="seoimageTagSt"></span><script type="text/javascript">$("#seoimageTagSt").LiteTooltip();</script>
'); // {$TipAdminGeoCatVariableSEOImageSt}
define('TIP_ADMIN_GEOCAT_VARIABLE_SEOIMAGE_CT', TIP_TXT_STICKYNOTE1.'
<div class=\'template\'>
  <h4>The ~seoimage~ Tag</h4>
    <p class=\'\'>The <span class=\'emph\'>~seoimage~</span> tag is simply <i class=\'emph\'>seoimage</i> sandwiched between two tildes (~). The <span class=\'emph\'>~seoimage~</span> tag functions as a <i>variable</i> for the placement of your <span class=\'emph\'>Featured Image</span>, which will display on all published versions of your <span class=\'emph\'>geocategory city</span> pages.</p>
    <p class=\'\'>The ~seoimage~ tag can be placed <i>anywhere</i> in the text editor above. Although this tag <span class=\'emph\'>can</span> be placed anywhere in your content, its placement should be <i class=\'emph\'>tested</i> and <i class=\'emph\'>adjusted</i> for optimal visual experience and design.</p>
    <p class=\'\'><i class=\'emph clr-danger\'>&ast;Sidenote:</i> For variety among your city geocategory pages, you can <i class=\'emph\'>overwrite</i> the &ldquo;Featured Image&rdquo; for specific city pages. This can be done in the <span class=\'emph\'>GeoCategory Images</span> section of your admin. You can overwrite images <i class=\'emph\'>individually</i> via the <a class=\'clr-primary emph\' href=\'/protected/seoimageadmin/&dji=ZG9IZWxwZXIoIkFkZEltYWdlRm9ybSIsIlNFT0ltYWdlIiwib3V0ZXJfY29udGVudCIsMSwiIiwwKTs=\' title=\'Add New GeoCategory Image\' target=\'_blank\'>Add Image</a> tool, or you can overwrite images in <i class=\'emph\'>bulk</i> via the <a class=\'clr-primary emph\' href=\'/protected/seoimageadmin/&dji=ZG9IZWxwZXIoIkFkZEltYWdlQnVsa0Zvcm0iLCJTRU9JbWFnZSIsIm91dGVyX2NvbnRlbnQiLDEsIiIsMCk7\' title=\'Add Images in Bulk\' target=\'_blank\'>Bulk Add Images</a> tool.</p>
    <p class=\'\'>Also, it is <span class=\'clr-danger\'>important to know</span> that the ~seoimage~ tag is <i class=\'emph\'>case sensitive</i> and therefore needs to be <span class=\'emph\'>all lowercase</span> in order to function and display properly on the published page.</p>
</div>
'.TIP_TXT_STICKYNOTE2.' id="seoimageTagCt"></span><script type="text/javascript">$("#seoimageTagCt").LiteTooltip();</script>
'); // {$TipAdminGeoCatVariableSEOImageCt}
define('TIP_ADMIN_GEOCAT_ALT_INTROS', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Alternate Intros for GeoCategory Cities</h4>
  <p class=\'\'>The Alternate Intro content below is the alternative text that will replace the content in the <span class=\'emph-i\'>GeoCategory City Content (Intro)</span> text box. This feature enables you to write content for the purpose of creating content more unique to a <span class=\'emph-i\'>specific regional area</span> of a particular state. Your <i class=\'emph\'>page title will NOT be your main heading/headline</i>, so you WILL want to create an H1 within the text editor matching your page title.</p>
  <p class=\'\'>Below, you can choose which state and which regional area (Northern, Southern, etc) of that state where you want this alternate intro content to be published. Thus enabling a super-strategic <span class=\'emph\'>geo-targeting</span> effort! Then, depending on how you have labeled your city regions, this will affect those coinciding region pages.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="altIntro"></span><script type="text/javascript">$("#altIntro").LiteTooltip();</script>
'); // {$TipAdminGeoCatAltIntros}
define('TIP_ADMIN_GEOCAT_ALT_INTROS_BULK', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Alternate Intros in Bulk</h4>
  <p class=\'\'>The Alternate Intro content below is the alternative text that will replace the content in the <span class=\'emph-i\'>GeoCategory City Content (Intro)</span> text box. This feature enables you to write content for the purpose of creating more unique content. Your <i class=\'emph\'>page title will NOT be your main heading/headline</i>, so you WILL want to create an H1 within the text editor matching your page title.</p>
  <p class=\'\'>Below, you can choose a regional area (Northern, Southern, etc) where you want this alternate intro content to be published, and it will apply to <span class=\'emph\'>ALL</span> coinciding state areas of which you have established in your region database. Then, depending on how you have labeled your city regions, this will affect those city region pages.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="altIntroBulk"></span><script type="text/javascript">$("#altIntroBulk").LiteTooltip();</script>
'); // {$TipAdminGeoCatAltIntrosBulk}
define('TIP_ADMIN_GEOCATEGORY_ADD', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>The GeoCategory Page</h4>
  <p class=\'\'>&ldquo;<span class=\'emph\'>Geo</span>&rdquo; is a prefix that literally means &ldquo;earth.&rdquo; In the web marketing and publishing industry, the prefix <span class=\'emph-i\'>geo</span> is often used in reference to <span class=\'fntsty-i\'>regional targeting</span> or Geo-targeting (also known as &ldquo;content localization&rdquo;). The method of determining the geolocation of a website visitor and delivering different content to that visitor based on his or her location is how to have <span class=\'fntsty-i\'>web presence</span> in a geographical area (or multiple areas).</p> 
  <p class=\'\'>&ldquo;<span class=\'emph\'>Category</span>&rdquo; is the term we use to mean &ldquo;topic.&rdquo; For example, you may have a GeoCategory page titled, <span class=\'fntsty-i\'>Where to Buy an iPhone in San Diego, CA</span>. In this instance, the &ldquo;category&rdquo; would be <span class=\'emph-i\'>Where to Buy an iPhone</span>, while the web page is simultaneously targeting the <span class=\'emph\'>geo</span>graphical area of <span class=\'emph-i\'>San Diego, CA</span>. Hence&hellip; <span class=\'emph-i\'>GeoCategory</span>.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="geoCatAdd"></span><script type="text/javascript">$("#geoCatAdd").LiteTooltip();</script>
'); // {$TipAdminGeoCategoryAdd}
define('TIP_ADMIN_GEOCATEGORY_ADD_TITLE', TIP_TXT_HELPFULWARN1.'
<div class=\'template\'>
  <h4>New GeoCategory Title/URL</h4>
  <p class=\'\'>The new title you create in the field below will also <span class=\'emph-i\'>generate the URL/URI path</span> (web address) for your new GeoCategory. <span class=\'emph clr-danger\'>This is irreversable</span>, and it\'s recommended at first, to treat this title field as just the creation of your GeoCategory\'s web address.</p>
  <p class=\'\'>When creating your new web address, it\'s <span class=\'emph clr-danger\'>critical</span> that you <span class=\'emph clr-danger\'>avoid special characters</span>. Examples of &ldquo;reserved&rdquo; characters <span class=\'emph-i\'>not</span> intended for url\'s/uri\'s are: &ast;, &lcub;&rcub;, &lbrack;&rbrack;, &Hat;, &commat;, &copy;, &dollar;, &ldquo;&rdquo;, etc (see full list <a href=\'https://en.wikipedia.org/wiki/Percent-encoding#Percent-encoding_reserved_characters\' title=\'Percent-encoding - Wikipedia\' rel=\'nofollow\' target=\'_blank\' class=\'clr-primary\'>here</a>).</p>
  <p class=\'\'>Also, be sure your new GeoCategory title/web address is properly and deliberately thought through. We recommend GeoCategory titles that begin with frequently searched keywords. Once saved (<span class=\'bg-warning clr-wht\' style=\'border-color:#eea236\'> SAVE </span>), your GeoCategory title (as seen in the browser tab) can be easily edited afterwards, although the web address of your new GeoCategory cannot. It may be necessary to edit the title to be more readable and appropriate for <span class=\'emph-i\'>matching keywords and terms</span> for which your GeoCategory is being optimized. See helpful <a class=\'clr-primary\' href=\'https://moz.com/learn/seo/title-tag\' title=\'Title Tag | Moz\' rel=\'nofollow\' target=\'_blank\'>article on page titles</a> from Moz.com.</p>
</div>
'.TIP_TXT_HELPFULWARN2.' id="geoCatName"></span><script type="text/javascript">$("#geoCatName").LiteTooltip();</script>
'); // {$TipAdminGeoCategoryAddTitle}
define('TIP_ADMIN_GEOCATEGORY_ADD_CONTENT', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>The Category Parent Page</h4>
  <p class=\'\'>The Category <i class=\'fntsty-i\'>&ldquo;parent&rdquo;</i> page is a singular, stand-alone page that will <i class=\'emph-i\'>not be reproduced</i> as geo-targeted region pages, unlike the state and city GeoCategory pages. The purpose of this content piece is to provide a <i class=\'fntsty-i\'>thorough description of the category topic</i> (e.g., The iPhone, or any product/service you provide). This page is therefore <i class=\'emph-i\'>not</i> targeting any geographical areas or regions. Instead, it should be optimized for <i class=\'fntsty-i\'>&ldquo;topic-relevant&rdquo;</i> keywords.</p>
  <p class=\'\'>The category parent page is <i class=\'emph-i\'>one of three</i> content pieces that make up a complete GeoCategory topic. This parent page is <span class=\'emph clr-danger\'>required</span> in order for the GeoCategory state and city pages to function (meaning, the state and city pages will not display).</p>
  <p class=\'\'>You will write your GeoCategory content in the text editor below. Your <i class=\'emph\'>page title will NOT be your main heading/headline</i>, so you WILL want to create an H1 within the text editor matching your page title. You have the ability to write, style, and format your GeoCategory page with unlimited creativity. This text editor is robust, and enables each user/author to include, as with most online text editors, headings, text formatting, bullet-lists, hypertext links, images, videos, tables, emoticons, and more.</p>
  <p class=\'\'>Be sure to take advantage of our <i class=\'emph\'>Help with SEO</i><i class=\'fntsz13 mgb8 faHlp fa-question-circle\'></i> (top of page) as you\'re developing your content. Keep in mind, conforming to proper search engine optimization principles, guidelines, and rules will cause your published GeoCategory pages to obtain more views, acquire more traffic, and generate more interaction from potential customers.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="geoCatParent"></span><script type="text/javascript">$("#geoCatParent").LiteTooltip();</script>
'); // {$TipAdminGeoCategoryAddContent}

// ======== image pages ======== //
define('TIP_ADMIN_IMAGE_ADD', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Add GeoCategory Image</h4>
  <p class=\'\'>If you want a <span class=\'fntsty-i\'>unique</span> image published to your GeoCategory page, you can add image(s) here. This functionality is <span class=\'emph\'>limited to one image</span> per GeoCategory (region) page; although there\'s <span class=\'fntsty-i\'>no limit</span> to the number of images that can be placed within the content of the text editor from the <span class=\'emph-i\'>Edit GeoCategory Page</span> admin section.</p>
  <p class=\'\'>This image will (only) display where the <span class=\'emph\'>~seoimage~</span> tag is placed in your GeoCategory page content. The ~seoimage~ tag works in all three GeoCategory pages (Parent page, State page, and City page).</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="addGeoCatImage"></span><script type="text/javascript">$("#addGeoCatImage").LiteTooltip();</script>
'); // {$TipAdminImageAdd}
define('TIP_ADMIN_IMAGE_ADD_GEOCAT', TIP_TXT_SIMPLE1.'
  <p class=\'tipContent\'><span class=\'emph-i\'>Where do you want your image to display?</span><br />Choose from your existing GeoCategory topic pages from the drop down below.</p>
'.TIP_TXT_SIMPLE2.' id="CategoryID"></span><script type="text/javascript">$("#CategoryID").LiteTooltip();</script>
'); // {$TipAdminImageAddGeoCat}
define('TIP_ADMIN_IMAGE_ADD_REGION', TIP_TXT_SIMPLE1.'
  <p class=\'tipContent\'><span class=\'emph-i\'>On which region page do you want your image?</span><br />Choose from your existing regions from the drop down below.</p>
'.TIP_TXT_SIMPLE2.' id="RegionID"></span><script type="text/javascript">$("#RegionID").LiteTooltip();</script>
'); // {$TipAdminImageAddRegion}
define('TIP_ADMIN_IMAGE_ADD_VID','
<i data-title="<iframe src=\'https://www.youtube.com/embed/x8udUR9wT5g
'.TIP_VID_AUTO_EN.'
 id="insertImage"></i><script type="text/javascript">$("#insertImage").LiteTooltip();</script>
'); // {$TipAdminImageAddVid}
define('TIP_ADMIN_IMAGES_ADD_BULK', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Add Images in Bulk</h4>
  <p class=\'\'>As a great time-saver, you can add multiple images to your GeoCategory state and city pages here. There are 17 unique image slots available for each GeoCategory topic state page and each city page. This is a total of 34 images needed for this bulk upload tool.</p>
  <p class=\'\'>We recommend first preparing your images by a) <i class=\'emph\'>cropping</i> their dimensions and <i class=\'emph\'>optimizing</i> their file size, and b) <i class=\'emph\'>generating an image url</i> by uploading each optimized image to your website via the insert/edit image button found in any text editor box.</p>
  <p class=\'\'>Once you have a url for each one of your optimized images, you can copy/paste them in the fields below. In addition, a field is available for your image title/alt tags, and for your image styling. Once you\'ve completed this form, simply click \'UPDATE/SAVE,\' and <i class=\'\'>voil&agrave;!</i> All 34 images will be immediately uploaded to your state and city pages precisely where the <i class=\'emph\'>~seoimage~</i> tag exists (from your GeoCategory text editor box).</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="addImageBulk"></span><script type="text/javascript">$("#addImageBulk").LiteTooltip();</script>
'); // {$TipAdminImagesAddBulk}
define('TIP_ADMIN_IMAGES_ADD_CLASS_BULK_ONE', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Using Image Class - img-full</h4>
  <p class=\'\'>As you can see, when the \'img-full\' class is used, the uploaded image will display as a full-width image on the page, and the text will move both above and below the image with some margins to create some white space.
  <img style=\'object-fit:cover;width:840px;height:320px;margin:20px 0;display: block;\' src=\'/img/tooltip-image-classes.jpg\' alt=\'See how img-full displays\' title=\'See how img-full displays\' />
  As you can see, when the \'img-full\' class is used, the uploaded image will display as a full-width image on the page, and the text will move both above and below the image with some margins to create some white space.</p>
</div>
<div class=\'template\'>
  <h4>Using Image Class - img-right</h4>
  <p class=\'\'><img style=\'object-fit:cover;float:right;width:380px;height:220px;margin:3px 14px 10px 32px;\' src=\'/img/tooltip-image-classes.jpg\' alt=\'See how img-right displays\' title=\'See how img-right displays\' />As you can see, when the \'img-right\' class is used, the uploaded image will display as a half-width image on the right-side of the page, and the text will move to the left-side of the image, with some margin to create some white space. Don\'t worry.. as the page renders smaller for mobile and tablet screensizes, this image will automatically shift to best fit the appropriate screensize.<br/>
  As you can see, when the \'img-right\' class is used, the uploaded image will display as a half-width image on the right-side of the page, and the text will move to the left-side of the image, with some margin to create some white space. Don\'t worry.. as the page renders smaller for mobile and tablet screensizes, this image will automatically shift to best fit the appropriate screensize.</p>
</div>
<div class=\'template\'>
  <h4>Using Image Class - img-left</h4>
  <p class=\'\'><img style=\'object-fit:cover;float:left;width:380px;height:220px;margin:3px 32px 10px 14px;\' src=\'/img/tooltip-image-classes.jpg\' alt=\'See how img-left displays\' title=\'See how img-left displays\' />As you can see, when the \'img-left\' class is used, the uploaded image will display as a half-width image on the left-side of the page, and the text will move to the right-side of the image, with some margin to create some white space. Don\'t worry.. as the page renders smaller for mobile and tablet screensizes, this image will automatically shift to best fit the appropriate screensize.<br/>
  As you can see, when the \'img-left\' class is used, the uploaded image will display as a half-width image on the left-side of the page, and the text will move to the right-side of the image, with some margin to create some white space. Don\'t worry.. as the page renders smaller for mobile and tablet screensizes, this image will automatically shift to best fit the appropriate screensize.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="addImageClassBulk1"></span><script type="text/javascript">$("#addImageClassBulk1").LiteTooltip();</script>
'); // {$TipAdminImagesAddClassBulk1}
define('TIP_ADMIN_IMAGES_ADD_CLASS_BULK_TWO', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Using Image Class - img-full</h4>
  <p class=\'\'>As you can see, when the \'img-full\' class is used, the uploaded image will display as a full-width image on the page, and the text will move both above and below the image with some margins to create some white space.
  <img style=\'object-fit:cover;width:840px;height:320px;margin:20px 0;display: block;\' src=\'/img/tooltip-image-classes.jpg\' alt=\'See how img-full displays\' title=\'See how img-full displays\' />
  As you can see, when the \'img-full\' class is used, the uploaded image will display as a full-width image on the page, and the text will move both above and below the image with some margins to create some white space.</p>
</div>
<div class=\'template\'>
  <h4>Using Image Class - img-right</h4>
  <p class=\'\'><img style=\'object-fit:cover;float:right;width:380px;height:220px;margin:3px 14px 10px 32px;\' src=\'/img/tooltip-image-classes.jpg\' alt=\'See how img-right displays\' title=\'See how img-right displays\' />As you can see, when the \'img-right\' class is used, the uploaded image will display as a half-width image on the right-side of the page, and the text will move to the left-side of the image, with some margin to create some white space. Don\'t worry.. as the page renders smaller for mobile and tablet screensizes, this image will automatically shift to best fit the appropriate screensize.<br/>
  As you can see, when the \'img-right\' class is used, the uploaded image will display as a half-width image on the right-side of the page, and the text will move to the left-side of the image, with some margin to create some white space. Don\'t worry.. as the page renders smaller for mobile and tablet screensizes, this image will automatically shift to best fit the appropriate screensize.</p>
</div>
<div class=\'template\'>
  <h4>Using Image Class - img-left</h4>
  <p class=\'\'><img style=\'object-fit:cover;float:left;width:380px;height:220px;margin:3px 32px 10px 14px;\' src=\'/img/tooltip-image-classes.jpg\' alt=\'See how img-left displays\' title=\'See how img-left displays\' />As you can see, when the \'img-left\' class is used, the uploaded image will display as a half-width image on the left-side of the page, and the text will move to the right-side of the image, with some margin to create some white space. Don\'t worry.. as the page renders smaller for mobile and tablet screensizes, this image will automatically shift to best fit the appropriate screensize.<br/>
  As you can see, when the \'img-left\' class is used, the uploaded image will display as a half-width image on the left-side of the page, and the text will move to the right-side of the image, with some margin to create some white space. Don\'t worry.. as the page renders smaller for mobile and tablet screensizes, this image will automatically shift to best fit the appropriate screensize.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="addImageClassBulk2"></span><script type="text/javascript">$("#addImageClassBulk2").LiteTooltip();</script>
'); // {$TipAdminImagesAddClassBulk2}

// ======== region pages ======== //
define('TIP_ADMIN_REGION_ADD', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Add New Region</h4>
  <p class=\'\'>Regions are essential to the GeoCategory page, and a critical element to your geo-targeting strategy. When you add a region to your database, you will not only be able to create pages targeting that area, but you will also be able to write separate content specific for that area; to augment your GeoCategory page content.</p>
  <p class=\'\'>The region content typically displays at the bottom portion of the GeoCategory page. This content, specific to the region, will display across all GeoCategory topics, although only for the coinciding region page. You can create a <i class=\'emph\'>state</i> region, then under that state, you can create <i class=\'emph\'>county</i> regions, <i class=\'emph\'>city</i> regions, or even <i class=\'emph\'>community/subdivision</i> regions if you like.</p>
  <p class=\'\'>We recommend using this content to discuss things relevant to the local area. Examples of this are, local tourist attractions, local businesses, or even things that are pertinent to your own business (such as store locations or local contacts).</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="addRegion"></span><script type="text/javascript">$("#addRegion").LiteTooltip();</script>
'); // {$TipAdminRegionAdd}
define('TIP_ADMIN_REGION_ADD_CONTENT_ONE', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Add Region Content Box1</h4>
  <p class=\'\'>You will write your region content in the text editor below. You have the ability to write, style, and format your region content with unlimited creativity. This text editor is robust, and enables each user/author to include, as with most online text editors, headings, text formatting, bullet-lists, hypertext links, images, videos, tables, emoticons, and more.</p>
  <p class=\'\'>Be sure to take advantage of our <i class=\'emph\'>Help with SEO</i><i class=\'fntsz13 mgb8 faHlp fa-question-circle\'></i> (top of page) as you\'re developing your content. Keep in mind, conforming to proper search engine optimization principles, guidelines, and rules will cause your published pages to obtain more views, acquire more traffic, and generate more interaction from potential customers.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="addRegionBox1"></span><script type="text/javascript">$("#addRegionBox1").LiteTooltip();</script>
'); // {$TipAdminRegionAddContent1}
define('TIP_ADMIN_REGION_ADD_CONTENT_TWO', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Add Region Content Box2</h4>
  <p class=\'\'>Content published in this 2nd text editor box can be moved around the GeoCategory page by using the <span class=\'emph\'>~region2inject~</span> shortcode tag. Simply place this tag within the text editor box of your GeoCategory page (not functional in the \'Parent\' page), and the contents of this box will display in that place.</p>
  <p class=\'\'>Remember, if your region is a <i class=\'emph\'>state</i>, then the ~region2inject~ shortcode must be placed in the GeoCategory <i class=\'emph\'>state</i> page; similarly, if your region is a <i class=\'emph\'>city</i>, then the ~region2inject~ shortcode tag must be placed within the GeoCategory <i class=\'emph\'>city</i> page.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="addRegionBox2"></span><script type="text/javascript">$("#addRegionBox2").LiteTooltip();</script>
'); // {$TipAdminRegionAddContent2}
define('TIP_ADMIN_REGION_STATE_AREA', TIP_TXT_HELPFULWARN1.'
<div class=\'template\'>
  <h4>Region State Area</h4>
  <p class=\'\'>Be sure a Region State Area is selected. Otherwise, your GeoCategory city page\'s alternate intros will not work since alt intros are published based on the regional area of a state.</p>
</div>
'.TIP_TXT_HELPFULWARN2.' id="regionStateArea"></span><script type="text/javascript">$("#regionStateArea").LiteTooltip();</script>
'); // {$TipAdminRegionStateArea}

// ======== system tools ======== //
define('TIP_ADMIN_SYSTEM_TOOLS_CSS', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>CSS Parameters</h4>
  <p>In the box below, you can add additional CSS styles, which will be inserted into the site header upon saving. Please do NOT add any scripts or html (including < style > or < link > tags) in this box. Include ONLY proper css syntax and style rules.</p>
  <p>For your information, styles and stylesheets already included with '.OUR_COMPANY_NAME.'\'s '.OUR_COMPANY_PLATFORM.' are; Bootstrap v4.3.1 and a comprehensive library of \'utility\' classes and shortcodes (<a href=\'http://bit.ly/canopy_utility_classes_documentation\' target=\'_blank\'>see documentation</a>).</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="systemToolsCSS"></span><script type="text/javascript">$("#systemToolsCSS").LiteTooltip();</script>
'); // {$TipAdminSystemToolsCSS}
define('TIP_ADMIN_SYSTEM_TOOLS_PIX', TIP_TXT_HELPFULTIP1.'
<div class=\'template\'>
  <h4>Script Parameters</h4>
  <p>In the box below, you can add additional scripts (Javascript, jQuery) which will be inserted into the site header upon saving. It is IMPORTANT that you wrap ANY script inside an html < script > tag. You may also place external javascript links in this box as well. Please use the proper html syntax for this (examples are seen below).</p>
  <p>For your information, scripts/javascripts already included with '.OUR_COMPANY_NAME.'\'s '.OUR_COMPANY_PLATFORM.' are; jQuery-3.4.1, Google Analytics tracking script, Bootstrap v4.3.1, Font Awesome Pro v5.12.1, Structured Data Markup (Schema), Google reCaptcha API, Social Media share button scripts, smooth scroll script, and lazyloading image/video scripts.</p>
</div>
'.TIP_TXT_HELPFULTIP2.' id="systemToolsPIX"></span><script type="text/javascript">$("#systemToolsPIX").LiteTooltip();</script>
'); // {$TipAdminSystemToolsPIX}

// ======== word counter tool embed code ======== //
define('WORD_COUNTER_EMBED','
<!--WordCount Tool-->
<div id=\'wct_embed_counts\'>
  <div id=\'wct_powered_by\' class=\'embed_counts\'>Word/Character Counter Tool</div>
  <textarea id=\'wct_embed_input_text\' rows=\'10\'></textarea>
  <div id=\'wct_embed_result\' class=\'embed_result\'></div>
  <!--<div id=\'wct_powered_by\' class=\'powered_by\'>Powered by <a href=\'https://wordcounttools.com\' title=\'Word Counter Tool - The Best Way to Get Word Count of Text\' rel=\'nofollow\' target=\'_blank\'>Word Counter</a></div>-->
  <script type=\'text/javascript\' src=\'https://wordcounttools.com/wct_embed.min.js\'></script>
</div>
'); // {$WordCounterEmbed}	
	
?>