{include file="custom/front/header.tpl"}
{strip}

	<!--== Begin {$SubtopicPage} ==-->
  <article class="subtopic">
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
								<p class="read letter-spacing-1-0 text-muted">Read more about this in</p>
								<p class="feed">
									<span class="d-none d-sm-inline font-heading font-700 text-dark">Our </span>
									<span class="font-300">
										{if $groupDetails.GroupName neq ''}
										<a class="text-dark text-primary-hover" href="/SearchTopicGroup/{$groupDetails.DomainKey}/" name="{$groupDetails.GroupName} page link">
											<span class="d-sm-none">{$groupDetails.GroupName|truncate:20:'..':true}</span>
											<span class="d-none d-sm-inline d-lg-none">{$groupDetails.GroupName|truncate:26:'..':true}</span>
											<span class="d-none d-lg-inline">{$groupDetails.GroupName|truncate:32:'..':true}</span>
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
				<div class="row">

					<!-- Page content column -->
					<section class="col">
						<div class="page-content">

							<!-- meta section -->
							<div class="meta">
								<!-- featured image -->
								<img class="img-featured lazyload" src="/img/1px.png" data-src="{$featuredImage}" alt="{$pageTitle}" />
								<h1><a class="text-dark" href="{$pageURL}">{$pageTitle}</a></h1>
								<ul class="separator-list">
									<!-- author -->
									<li>
										<i class="fad fa-user-edit mr-5"></i>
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
								</ul>
							</div><!-- /.meta -->

							<!-- content from editor -->
							<div class="clearfix">
								{$pageContent}
							</div>

							<!-- Social Share -->
							<div class="share">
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
								<p class="font-body-2 font-600 mb-10">Share this page:</p>
								<!-- facebook -->
								<iframe data-src="https://www.facebook.com/plugins/share_button.php?href={$pageURL}&layout=button&size=large&width=77&height=28" class="lazyload facebook" width="77" height="28" frameborder="0" title="Facebook Share Button" scrolling="no" allowTransparency="true" allow="encrypted-media"></iframe>
								<!-- twitter -->
								<iframe data-src="https://platform.twitter.com/widgets/tweet_button.2d991e3dfc9abb2549972ce8b64c5d85.en.html#dnt=false&amp;id=twitter-widget-0&amp;lang=en&amp;original_referer={$pageURL}&amp;size=l&amp;type=share&amp;url={$pageURL}&amp;text={$pageTitle}" id="twitter-wjs" class="lazyload twitter twitter-share-button twitter-share-button-rendered twitter-tweet-button" title="Twitter Tweet Button" frameborder="0" scrolling="no" allowtransparency="true"></iframe>
								<!-- pinterest -->
								<a data-pin-do="buttonBookmark" href="https://www.pinterest.com/pin/create/button/"></a>
								<!-- skype -->
								<div class="d-inline-block skype-share" data-href="" data-lang="en-US" data-text="Check out this website!" data-style="large"></div>
								<!-- email -->
								<a class="email d-none d-md-inline-block rounded" href="mailto:?subject=Check%20out%20this%20website%20|%20{$pageTitle|truncate:50}
								&amp;body=Here's%20the%20link:%20{$pageURL}" target="_blank"><i class="fas fa-paper-plane mr-2"></i> Email</a>
							</div><!-- /.share -->

						</div><!-- /.page-content -->
					</section><!-- /.col -->

					<!-- Sidebar content column -->
					{*!---------------------------------------------------------------------------------------------------------------------------------------------------------
						# Below are multiple sidebar widget "options". ALL are configured from one file: config/dev/widget.inc.php.
						# In this config file, you can edit each widget's display settings ("d-block" vs "d-none").
						# More settings exist for the blog post listing widgets (these are "card-lg", "carousel", and "card-sm");
						# Within these three "blog post listing" widget templates, there are three widgets ("top", "middle", and "bottom"),
						# and with these three x three "blog post listing" widgets, you can set:
						# section/feed ID, number of post listings to display (2-5), whether "random" or "latest", and carousel speed (ms).
					----------------------------------------------------------------------------------------------------------------------------------------------------------!*}
					<aside class="col-auto col-lg-w-300px">

						{if $SubtopicFormDisplay neq 'd-none'}
						<!-- Form widget -->
						<div class="{$SubtopicFormDisplay}">
						{include file="custom/front/aside/view_side_all_form.tpl"}
						</div>
						{/if}
						{if $SubtopicCTADisplay neq 'd-none'}
						<!-- CTA widget -->
						<div class="{$SubtopicCTADisplay}">
						{include file="custom/front/aside/view_side_all_cta_widget.tpl"}
						</div>
						{/if}
						{if $SubtopicSectionDisplay neq 'd-none'}
						<!-- Section/feed list widget -->
						<div class="{$SubtopicSectionDisplay}">
						{include file="custom/front/aside/view_side_all_section_categories.tpl"}
						</div>
						{/if}
						{if $SubtopicCardLgDisplay neq 'd-none'}
						<!-- Card-lg widgets -->
						<div class="{$SubtopicCardLgDisplay}">
						{include file="custom/front/aside/view_side_subtopic_card_lg.tpl"}
						</div>
						{/if}
						{if $SubtopicCarouselDisplay neq 'd-none'}
						<!-- Carousel widgets -->
						<div class="{$SubtopicCarouselDisplay}">
						{include file="custom/front/aside/view_side_subtopic_carousel.tpl"}
						</div>
						{/if}
						{if $SubtopicCardSmDisplay neq 'd-none'}
						<!-- Card-sm widgets -->
						<div class="{$SubtopicCardSmDisplay}">
						{include file="custom/front/aside/view_side_subtopic_card_sm.tpl"}
						</div>
						{/if}
						{if $SubtopicTwitterDisplay neq 'd-none'}
						<!-- Twitter feed widget -->
						<div class="{$SubtopicTwitterDisplay}">
						{include file="custom/front/aside/view_side_all_twitter_feed.tpl"}
						</div>
						{/if}
					</aside><!-- /.col-auto -->

				</div><!-- /.row -->
			</div><!-- /#page-content.container -->
		</div><!-- /.container-fluid -->
	</article><!-- /.subtopic -->

<!-- social widget scripts -->
<script type="text/javascript" src="https://platform.twitter.com/widgets.js" async charset="utf-8"></script>
<script type="text/javascript" src="https://assets.pinterest.com/js/pinit.js" async defer></script>
{/strip}
{include file="custom/front/footer.tpl"}