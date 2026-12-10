{math assign="wordCount" equation="a + b + c + d + e" a=$groupDetails.GroupDesc|count_words b=$groupDetails.Section2|count_words c=$groupDetails.Section3|count_words d=$groupDetails.Section4|count_words e=$groupDetails.Section5|count_words}
{include file="custom/front/header.tpl"}
{strip}

	<!--== Begin {$TopicPage} ==-->
  <article class="topic">
		<div class="container-fluid px-0">

			<!-- Page header -->
			<header id="page-header" class="section section-lg-tall">
				<div class="container">
					<div class="row">
						<div class="col-12">
							<!-- Breadcrumb -->
							<nav aria-label="breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="/"  name="home page link">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page" name="{$pageTitle}">
										<span class="d-sm-none">{$pageTitle|truncate:30:'..':true}</span>
										<span class="d-none d-sm-inline">{$pageTitle}</span>
									</li>
								</ol>
							</nav><!-- /.breadcrumb -->
						</div><!-- /.col -->
						<div class="col-12">
							<!-- Related link -->
							<div class="text-box shadow-sm">
								<p class="read letter-spacing-1-0 text-muted">Read more related content in</p>
								<p class="feed">
									<span class="d-none d-sm-inline font-heading font-700 text-dark">Our </span>
									<span class="font-300">
										{if $catDetails.CategoryName neq ''}
										<a class="text-dark text-primary-hover" href="/g/{$catDetails.DomainKey}/" name="{$catDetails.CategoryName} page link">
											<span class="d-sm-none">{$catDetails.CategoryName|truncate:20:'..':true}</span>
											<span class="d-none d-sm-inline d-lg-none">{$catDetails.CategoryName|truncate:26:'..':true}</span>
											<span class="d-none d-lg-inline">{$catDetails.CategoryName|truncate:32:'..':true}</span>
										</a>
										{else}
										<a class="text-dark text-primary-hover" href="/Feed/{$sectionLists.5.url}/" name="blog link">{$sectionLists.5.name}</a>
										{/if}
									</span>
								</p>
							</div><!-- /.text-box -->
						</div><!-- /.col -->
					</div><!-- /.row -->
				</div><!-- /.container -->
			</header><!-- /#page-header -->

			<!-- Page Content -->
			<div id="page-content" class="container section-tall flush">

				<!-- Top Meta Section -->
				<section class="row">
					<section class="col">
						<!-- page content -->
						<div class="page-content">

							<!-- meta section -->
							<div class="meta">
								<!-- featured image -->
								<img class="img-featured lazyload" src="/img/1px.png" data-src="{$featuredImage}" alt="{$pageTitle}" />
								<h1><a class="text-dark" href="/SearchTopicGroup/{$domainKey}/">{$pageTitle}</a></h1>
								<ul class="separator-list">
									<!-- author -->
									<li><i class="fad fa-user-edit mr-5"></i>
										<a class="text-muted" href="{$authorURL}" name="author {$authorName}">{$authorName}</a>
									</li>
									<!-- publish date -->
									<li><i class="fad fa-calendar-alt mr-5"></i>
										<a class="text-muted" href="javascript:void(0)" name="publish date">{$postDate}</a>
									</li>
									<!-- modified date -->
									<li class="d-none d-md-inline-block">
										<i class="fad fa-calendar-check mr-5"></i>
										<a class="text-muted" href="javascript:void(0)" name="modified date">
											Updated <span class="italic">{$modifiedDate}</span>
										</a>
									</li>
									{*!----- blocked content -------
									<li class="d-none d-sm-inline-block font-body--1 text-uppercase">
										<span class="font-600 text-muted">scroll to: </span>
										<a class="text-info" href="/SearchTopicGroup/{$domainKey}/#section_2" name="scroll to section 2">section 2</a>
									</li>
									<li class="d-none d-sm-inline-block font-body--1 text-uppercase">
										<a class="text-info" href="/SearchTopicGroup/{$domainKey}/#section_3" name="scroll to section 3">section 3</a>
									</li>
									<li class="d-none d-sm-inline-block font-body--1 text-uppercase">
										<a class="text-info" href="/SearchTopicGroup/{$domainKey}/#section_4" name="scroll to section 4">section 4</a>
									</li>
									<li class="d-none d-sm-inline-block font-body--1 text-uppercase">
										<a class="text-info" href="/SearchTopicGroup/{$domainKey}/#section_5" name="scroll to section 5">section 5</a>
									</li>
									-------------------------------------!*}
								</ul>
							</div><!-- /.meta -->

							<!-- Social Share -->
							<div class="share mt-50">
								{literal}
								<script type="text/javascript">
									// twitter share button
									window.twttr=(function(f,b,g){var e,c=f.getElementsByTagName(b)[0],a=window.twttr||{};if(f.getElementById(g)){return a}e=f.createElement(b);e.id=g;e.src="https://platform.twitter.com/widgets.js";c.parentNode.insertBefore(e,c);a._e=[];a.ready=function(d){a._e.push(d)};return a}(document,"script","twitter-wjs"));
								</script>
								<script>
									// skype share button
									(function(b,e,a){b.loadSkypeWebSdkAsync=b.loadSkypeWebSdkAsync||function(f){var d,g=e.getElementsByTagName(a)[0];if(e.getElementById(f.id)){return}d=e.createElement(a);d.id=f.id;d.src=f.scriptToLoad;d.onload=f.callback;g.parentNode.insertBefore(d,g)};var c={scriptToLoad:"https://swx.cdn.skype.com/shared/v/latest/skypewebsdk.js",id:"skype_web_sdk"};b.loadSkypeWebSdkAsync(c)})(window,document,"script");
								</script>
								{/literal}
								<!-- facebook -->
								<iframe data-src="https://www.facebook.com/plugins/share_button.php?href={$THEFULLURL}SearchTopicGroup%2F{$domainKey}%2F&layout=button&size=large&width=77&height=28" class="lazyload facebook" width="77" height="28" frameborder="0" title="Facebook Share Button" scrolling="no" allowTransparency="true" allow="encrypted-media"></iframe>
								<!-- twitter -->
								<iframe data-src="https://platform.twitter.com/widgets/tweet_button.2d991e3dfc9abb2549972ce8b64c5d85.en.html#dnt=false&amp;id=twitter-widget-0&amp;lang=en&amp;original_referer={$THEFULLURL}SearchTopicGroup%2F{$domainKey}%2F&amp;size=l&amp;type=share&amp;url={$THEFULLURL}SearchTopicGroup%2F{$domainKey}%2F&amp;text={$pageTitle}" id="twitter-wjs" class="lazyload twitter twitter-share-button twitter-share-button-rendered twitter-tweet-button" title="Twitter Tweet Button" frameborder="0" scrolling="no" allowtransparency="true"></iframe>
								<!-- pinterest -->
								<a data-pin-do="buttonBookmark" href="https://www.pinterest.com/pin/create/button/"></a>
								<!-- skype -->
								<div class="d-inline-block skype-share" data-href="" data-lang="en-US" data-text="Check out this website!" data-style="large"></div>
								<!-- email -->
								<a class="email d-none d-md-inline-block rounded" href="mailto:?subject=Check%20out%20this%20website%20|%20{$pageTitle|truncate:50}
								&amp;body=Here's%20the%20link:%20{$THEFULLURL}SearchTopicGroup%2F{$domainKey}%2F" target="_blank"><i class="fas fa-paper-plane mr-2"></i> Email</a>
							</div><!-- /.share -->
						</div><!-- /.page-content -->
					</section><!-- /.col -->

					<!-- Sidebar content - top meta section -->
					{*!---------------------------------------------------------------------------------------------------------------------------------------------------------
						# Below are multiple sidebar widget "options". ALL are configured from one file: config/dev/widget.inc.php.
						# In this config file, you can edit each widget's display settings ("d-block" vs "d-none").
						# More settings exist for the blog post listing widgets (these are "card-lg", "carousel", and "card-sm");
						# and with these three "blog post listing" widgets, you can set:
						# section/feed ID, number of post listings to display (2-5), whether "random" or "latest", and carousel speed (ms).
					----------------------------------------------------------------------------------------------------------------------------------------------------------!*}
					<aside class="col-auto col-lg-w-300px">
						{if $TopicFormDisplay neq 'd-none'}
						<!-- Form widget -->
						<div class="{$TopicFormDisplay}">
						{include file="custom/front/aside/view_side_all_form.tpl"}
						</div>
						{/if}
						{if $TopicCTADisplay neq 'd-none'}
						<!-- CTA widget -->
						<div class="{$TopicCTADisplay}">
						{include file="custom/front/aside/view_side_all_cta_widget.tpl"}
						</div>
						{/if}
						{if $TopicSectionDisplay neq 'd-none'}
						<!-- Section/feed list widget -->
						<div class="{$TopicSectionDisplay}">
						{include file="custom/front/aside/view_side_all_section_categories.tpl"}
						</div>
						{/if}
						{if $TopicCardLgDisplay neq 'd-none'}
						<!-- Card-lg widgets -->
						<div class="{$TopicCardLgDisplay}">
						{include file="custom/front/aside/view_side_topic_card_lg.tpl"}
						</div>
						{/if}
						{if $TopicCarouselDisplay neq 'd-none'}
						<!-- Carousel widgets -->
						<div class="{$TopicCarouselDisplay}">
						{include file="custom/front/aside/view_side_topic_carousel.tpl"}
						</div>
						{/if}
						{if $TopicCardSmDisplay neq 'd-none'}
						<!-- Card-sm widgets -->
						<div class="{$TopicCardSmDisplay}">
						{include file="custom/front/aside/view_side_topic_card_sm.tpl"}
						</div>
						{/if}
						{if $TopicTwitterDisplay neq 'd-none'}
						<!-- Twitter feed widget -->
						<div class="{$TopicTwitterDisplay}">
						{include file="custom/front/aside/view_side_all_twitter_feed.tpl"}
						</div>
						{/if}
					</aside><!-- /.col-auto -->
				</section><!-- /.row -->


				{if $pageContent1 neq ''}
				<!-- Section #1 Page Content -->
				<section class="row pb-lg-40">
					<div class="col">
						<!-- page content -->
						<div class="page-content">
							<!-- content from editor -->
							<div class="clearfix">
								{$pageContent1}
							</div>
						</div><!-- /.page-content -->
					</div><!-- /.col -->

					<!-- Sidebar content - section #1 -->
					<aside class="col-auto col-lg-w-300px">
						{if $resultList1|count gte 1}
						<div class="sidebar-content">
							<h5 class="title"><a href="javascript:void(0)" name="disabled link">More on this Topic</a></h5>
							<div class="card-deck flex-column">
								{foreach from=$resultList1 item=subTopics}
									{include file="custom/front/aside/view_side_topic_subtopic_resultlist.tpl"}
								{/foreach}
							</div><!-- /.card-deck -->
						</div><!-- /.sidebar-content -->
						{else}
						<!-- Sidebar card-sm fallback -->
						{if $sectionLists.4.articleList|count gte 1}
						<div class="sidebar-content">
							<h5 class="title"><a href="/Feed/{$sectionLists.4.url}/" title="{$sectionLists.4.name}">{$sectionLists.4.name}</a></h5>
							<div class="card-deck flex-column">
								{foreach from=$sectionLists.4.articleListRecentFive item=blogPostItem}
									{include file="custom/front/aside/view_side_all_card_sm.tpl"}
								{/foreach}
							</div><!-- /.card-deck -->
						</div><!-- /.sidebar-content -->
						{/if}<!-- /$sectionLists|count gte 1 -->
						{/if}<!-- /$resultList1|count gte 1 -->
					</aside><!-- /.col-auto -->
				</section><!-- /.row -->
				{/if}<!-- /$pageContent1 neq '' -->


				{if $pageContent2 neq ''}
				<!-- Section #2 Page Content -->
				<section id="section_2" class="row pb-lg-40">
					<div class="col">
						<!-- page content -->
						<div class="page-content">
							<!-- content from editor -->
							<div class="clearfix">
								{$pageContent2}
							</div>
						</div><!-- /.page-content -->
					</div><!-- /.col -->

					<!-- Sidebar content - section #2 -->
					<aside class="col-auto col-lg-w-300px">
						{if $resultList2|count gte 1}
						<div class="sidebar-content">
							<h5 class="title"><a href="javascript:void(0)" name="disabled link">More on this Topic</a></h5>
							<div class="card-deck flex-column">
								{foreach from=$resultList2 item=subTopics}
									{include file="custom/front/aside/view_side_topic_subtopic_resultlist.tpl"}
								{/foreach}
							</div><!-- /.card-deck -->
						</div><!-- /.sidebar-content -->
						{else}
						<!-- Sidebar card-sm fallback -->
						{if $sectionLists.5.articleList|count gte 1}
						<div class="sidebar-content">
							<h5 class="title"><a href="/Feed/{$sectionLists.5.url}/" title="{$sectionLists.5.name}">{$sectionLists.5.name}</a></h5>
							<div class="card-deck flex-column">
								{foreach from=$sectionLists.5.articleListRecentFive item=blogPostItem}
									{include file="custom/front/aside/view_side_all_card_sm.tpl"}
								{/foreach}
							</div><!-- /.card-deck -->
						</div><!-- /.sidebar-content -->
						{/if}<!-- /$sectionLists|count gte 1 -->
						{/if}<!-- /$resultList2|count gte 1 -->
					</aside><!-- /.col-auto -->
				</section><!-- /.row -->
				{/if}<!-- /$pageContent2 neq '' -->


				{if $pageContent3 neq ''}
				<!-- Section #3 Page Content -->
				<section id="section_3" class="row pb-lg-40">
					<div class="col">
						<!-- page content -->
						<div class="page-content">
							<!-- content from editor -->
							<div class="clearfix">
								{$pageContent3}
							</div>
						</div><!-- /.page-content -->
					</div><!-- /.col -->

					<!-- Sidebar content - section #3 -->
					<aside class="col-auto col-lg-w-300px">
						{if $resultList3|count gte 1}
						<div class="sidebar-content">
							<h5 class="title"><a href="javascript:void(0)" name="disabled link">More on this Topic</a></h5>
							<div class="card-deck flex-column">
								{foreach from=$resultList3 item=subTopics}
									{include file="custom/front/aside/view_side_topic_subtopic_resultlist.tpl"}
								{/foreach}
							</div><!-- /.card-deck -->
						</div><!-- /.sidebar-content -->
						{else}
						<!-- Sidebar card-sm fallback -->
						{if $sectionLists.6.articleList|count gte 1}
						<div class="sidebar-content">
							<h5 class="title"><a href="/Feed/{$sectionLists.6.url}/" title="{$sectionLists.6.name}">{$sectionLists.6.name}</a></h5>
							<div class="card-deck flex-column">
								{foreach from=$sectionLists.6.articleListRecentFive item=blogPostItem}
									{include file="custom/front/aside/view_side_all_card_sm.tpl"}
								{/foreach}
							</div><!-- /.card-deck -->
						</div><!-- /.sidebar-content -->
						{/if}<!-- /$sectionLists|count gte 1 -->
						{/if}<!-- /$resultList3|count gte 1 -->
					</aside><!-- /.col-auto -->
				</section><!-- /.row -->
				{/if}<!-- /$pageContent3 neq '' -->


				{if $pageContent4 neq ''}
				<!-- Section #4 Page Content -->
				<section id="section_4" class="row pb-lg-40">
					<div class="col">
						<!-- page content -->
						<div class="page-content">
							<!-- content from editor -->
							<div class="clearfix">
								{$pageContent4}
							</div>
						</div><!-- /.page-content -->
					</div><!-- /.col -->

					<!-- Sidebar content - section #4 -->
					<aside class="col-auto col-lg-w-300px">
						{if $resultList4|count gte 1}
						<div class="sidebar-content">
							<h5 class="title"><a href="javascript:void(0)" name="disabled link">More on this Topic</a></h5>
							<div class="card-deck flex-column">
								{foreach from=$resultList4 item=subTopics}
									{include file="custom/front/aside/view_side_topic_subtopic_resultlist.tpl"}
								{/foreach}
							</div><!-- /.card-deck -->
						</div><!-- /.sidebar-content -->
						{else}
						<!-- Sidebar card-sm fallback -->
						{if $sectionLists.7.articleList|count gte 1}
						<div class="sidebar-content">
							<h5 class="title"><a href="/Feed/{$sectionLists.7.url}/" title="{$sectionLists.7.name}">{$sectionLists.7.name}</a></h5>
							<div class="card-deck flex-column">
								{foreach from=$sectionLists.7.articleListRecentFive item=blogPostItem}
									{include file="custom/front/aside/view_side_all_card_sm.tpl"}
								{/foreach}
							</div><!-- /.card-deck -->
						</div><!-- /.sidebar-content -->
						{/if}<!-- /$sectionLists|count gte 1 -->
						{/if}<!-- /$resultList4|count gte 1 -->
					</aside><!-- /.col-auto -->
				</section><!-- /.row -->
				{/if}<!-- /$pageContent4 neq '' -->


				{if $pageContent5 neq ''}
				<!-- Section #5 Page Content -->
				<section id="section_5" class="row">
					<div class="col">
						<!-- page content -->
						<div class="page-content">
							<!-- content from editor -->
							<div class="clearfix">
								{$pageContent5}
							</div>
						</div><!-- /.page-content -->
					</div><!-- /.col -->

					<!-- Sidebar content - section #5 -->
					<aside class="col-auto col-lg-w-300px">
						{if $resultList5|count gte 1}
						<div class="sidebar-content">
							<h5 class="title"><a href="javascript:void(0)" name="disabled link">More on this Topic</a></h5>
							<div class="card-deck flex-column">
								{foreach from=$resultList5 item=subTopics}
									{include file="custom/front/aside/view_side_topic_subtopic_resultlist.tpl"}
								{/foreach}
							</div><!-- /.card-deck -->
						</div><!-- /.sidebar-content -->
						{else}
						<!-- Sidebar card-sm fallback -->
						{if $sectionLists.8.articleList|count gte 1}
						<div class="sidebar-content">
							<h5 class="title"><a href="/Feed/{$sectionLists.8.url}/" title="{$sectionLists.8.name}">{$sectionLists.8.name}</a></h5>
							<div class="card-deck flex-column">
								{foreach from=$sectionLists.8.articleListRecentFive item=blogPostItem}
									{include file="custom/front/aside/view_side_all_card_sm.tpl"}
								{/foreach}
							</div><!-- /.card-deck -->
						</div><!-- /.sidebar-content -->
						{/if}<!-- /$sectionLists|count gte 1 -->
						{/if}<!-- /$resultList5|count gte 1 -->
					</aside><!-- /.col-auto -->
				</section><!-- /.row -->

				{/if}<!-- /$pageContent5 neq '' -->

			</div><!-- /#page-content.container -->
		</div><!-- /.container-fluid -->
	</article><!-- /.topic -->

<!-- social widget scripts -->
<script type="text/javascript" src="https://platform.twitter.com/widgets.js" async charset="utf-8"></script>
<script type="text/javascript" src="https://assets.pinterest.com/js/pinit.js" async defer></script>
{/strip}
{include file="custom/front/footer.tpl"}