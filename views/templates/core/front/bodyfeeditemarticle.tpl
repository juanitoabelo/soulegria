{include file="custom/front/header.tpl"}
{strip}

{if ($approved eq 0) or $rejected eq 1}
<!-- article has "noindex" with status of "unapproved" or "rejected" -->
<div><meta name="robots" content="noindex" /></div>
{/if}

	<!--== Begin {$ArticlePage} ==-->
  <article class="article">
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
									<li class="breadcrumb-item{if $pageNum eq 1} active{/if}"{if $pageNum eq 1} aria-current="page"{/if} name="{$pageTitle}">
										{if $pageNum eq 2}
										<a class="d-sm-none" href="/FeedItem/{$domainKey}/">{$pageTitle|truncate:24:'..':true}</a>
										<a class="d-none d-sm-inline" href="/FeedItem/{$domainKey}/">{$pageTitle}</a>
										{else}
										<span class="d-sm-none">{$pageTitle|truncate:30:'..':true}</span>
										<span class="d-none d-sm-inline">{$pageTitle}</span>
										{/if}
									</li>
									{if $pageNum eq 2}
									<li class="breadcrumb-item active" aria-current="page" name="{$pageTitle} page 2">
										<span class="">Page 2</span>
									</li>
									{/if}
								</ol>
							</nav><!-- /.breadcrumb -->
						</div><!-- /.col -->

						<div class="col-12">
							<!-- Section link -->
							<div class="text-box shadow-sm">
								<p class="read letter-spacing-1-0 text-muted">Read more like this in</p>
								<p class="feed">
									<span class="font-heading font-700 text-dark">Our </span>
									<span class="font-300">
										{if $articleSection neq ''}
										<a class="text-dark text-primary-hover" href="/Feed/{$feedDetails.DomainKey}/" name="blog link">
											{$articleSection}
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

							{if $approved eq 0}
							<!-- message to user with article status of "unapproved" -->
							<div class="text-box section-dark shadow mb-40">
								<p class="">Here's a preview of your article. You haven't "approved" your article yet, so this article won't be indexed in search results until it is approved. However, you will be able to edit your article title and url. Once approved, the article url will be set, although you will still be able to modify the title.</p>
								{if ($featuredImage eq '') or $pageDescription eq '' or $pageContent2 eq ''}
								<p class="mb-10">Also, in order to get the best results and user experience from your article, don't forget:</p>
								<ul class="mb-0">
									{if $pageDescription eq ''}<li>Provide a riveting description of your article in the "meta description" field.</li>{/if}
									{if $pageContent2 eq ''}<li>Tempt your readers and get more clicks by writing a 2nd page in the "Page Two" area.</li>{/if}
									{if $featuredImage eq ''}<li>Once approved, upload a "featured" image for your publication!</li>{/if}
								</ul>
								{/if}
							</div><!-- /.text-box -->
							{/if}

							<!-- meta section -->
							<div class="meta">
								<!-- featured image -->
								{if $approved eq 0}<img class="img-featured" src="/img/placeholder.svg" />{else}
								<img class="img-featured lazyload" src="/img/1px.png" data-src="{$featuredImage}" alt="{$pageTitle}" />
								{/if}
								<h1>
									<a class="text-dark" href="/FeedItem/{$domainKey}/">{$pageTitle}{if $pageNum eq 2} <small>(page 2)</small>{/if}</a>
								</h1>
								<ul class="separator-list">
									<!-- author -->
									<li>
										<a class="text-muted" href="{$authorURL}" name="author {$authorName}">
											<img class="d-inline-block position-relative bottom-2 cover w-30px h-30px border rounded-circle mr-4 lazyload" src="/img/1px.png" data-src="{$authorImage}" alt="author {$authorName}" />
											<span class="d-sm-none">{$authorName|truncate:19:'..':true}</span>
											<span class="d-none d-sm-inline">{$authorName}</span>
										</a>
									</li>
									<!-- publish date -->
									<li>
										<i class="fad fa-calendar-alt mr-5"></i>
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
								{if $pageNum eq 2}
									{$pageContent2}
								{else}
									{$pageContent}
								{/if}

								{if $tagLinks neq ''}
								<!-- Post Tags Widget -->
								<div class="section sidebar-content border-top border-bottom">
									<h6 class="title">
										<a href="javascript:void(0)" title="Tag category">View other posts related to:</a>
									</h6>
									{$tagLinks}
								</div><!-- /.section -->
								{/if}
							</div><!-- /$pageContent -->

							<!-- Pagination -->
							{if $isPaged eq 1}
							<nav class="section bg-light" aria-label="Blog post page navigation">
								<h6 class="text-uppercase text-center font-600 mb-10">
									{if $pageNum eq 2}Previous{else}View More{/if}
								</h6>
								<ul class="pagination justify-content-center mb-0">
									<li class="page-item{if $pageNum eq 1} disabled{else} active{/if}">
										<a class="page-link" href="{if $pageNum eq 2}/FeedItem/{$domainKey}/{else}javascript:void(0){/if}"
										{if $pageNum eq 1} tabindex="-1" aria-disabled="true"{/if}><i class="fad fa-chevron-double-left"></i> Prev Page</a>
									</li>
									<li class="page-item{if $pageNum eq 1} active{else} disabled{/if}">
										<a class="page-link" href="{if $pageNum eq 2}javascript:void(0){else}/FeedItem/{$domainKey}/page/2/{/if}"
										{if $pageNum eq 2} tabindex="-1" aria-disabled="true"{/if}>Next Page <i class="fad fa-chevron-double-right"></i></a>
									</li>
								</ul>
							</nav>
							{/if}

							{if $pageNum eq 1}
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
								<h6 class="mb-15">Share this page:</h6>
								<!-- facebook -->
								<iframe data-src="https://www.facebook.com/plugins/share_button.php?href={$THEFULLURL}FeedItem%2F{$domainKey}%2F&layout=button&size=large&width=77&height=28" class="lazyload facebook" width="77" height="28" frameborder="0" title="Facebook Share Button" scrolling="no" allowTransparency="true" allow="encrypted-media"></iframe>
								<!-- twitter -->
								<iframe data-src="https://platform.twitter.com/widgets/tweet_button.2d991e3dfc9abb2549972ce8b64c5d85.en.html#dnt=false&amp;id=twitter-widget-0&amp;lang=en&amp;original_referer={$THEFULLURL}FeedItem%2F{$domainKey}%2F&amp;size=l&amp;type=share&amp;url={$THEFULLURL}FeedItem%2F{$domainKey}%2F&amp;text={$pageTitle}" id="twitter-wjs" class="lazyload twitter twitter-share-button twitter-share-button-rendered twitter-tweet-button" title="Twitter Tweet Button" frameborder="0" scrolling="no" allowtransparency="true"></iframe>
								<!-- pinterest -->
								<a data-pin-do="buttonBookmark" href="https://www.pinterest.com/pin/create/button/" rel="noopener noreferrer"></a>
								<!-- skype -->
								<div class="d-inline-block skype-share" data-href="" data-lang="en-US" data-text="Check out this website!" data-style="large"></div>
								<!-- email -->
								<a class="email d-none d-md-inline-block rounded" href="mailto:?subject=Check%20out%20this%20website%20|%20{$pageTitle|truncate:50}
								&amp;body=Here's%20the%20link:%20{$THEFULLURL}FeedItem%2F{$domainKey}%2F" target="_blank" rel="noopener noreferrer"><i class="fas fa-paper-plane mr-2"></i> Email</a>
							</div><!-- /.share -->
							{/if}

							<!-- Author Box -->
							<div class="author-box mt-40">
								
								<h6 class="">About the Author:</h6>
								
								<div class="row gutters-half align-items-center">
									<div class="col-4 col-sm-3 col-md-2 col-lg-2-half col-xl-2">
										<a class="" href="{$authorURL}">
											<img class="lazyload cover-full border" src="/img/1px.png" data-src="{$authorImage}" alt="{$authorName}" />
										</a>
									</div><!-- /.col -->
									<div class="col-8 col-sm-9 col-md-10 col-lg-9-half col-xl-10">
										<h6 class="mb-5 font-600 font-heading-xl--10">
											<a class="" href="{$authorURL}">{$authorName}</a>
										</h6>
										<p class="mb-10 mb-xl-15 font-body-xl-1 font-600 text-muted italic">{$authorJobTitle}</p>
										<p class="d-lg-none mb-0 font-body--2 italic">{$authorBio|truncate:60}</p>
										<p class="d-none d-lg-block mb-0 pr-xl-30 font-body--1 font-body-xl-0 italic">{$authorBio|truncate:140}</p>
									</div><!-- /.col -->
								</div><!-- /.row -->
							</div><!-- /.author-box -->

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

						{if $ArticleFormDisplay neq 'd-none'}
						<!-- Form widget -->
						<div class="{$ArticleFormDisplay}">
						{include file="custom/front/aside/view_side_all_form.tpl"}
						</div>
						{/if}
						{if $ArticleCTADisplay neq 'd-none'}
						<!-- CTA widget -->
						<div class="{$ArticleCTADisplay}">
						{include file="custom/front/aside/view_side_all_cta_widget.tpl"}
						</div>
						{/if}
						{if $ArticleSectionDisplay neq 'd-none'}
						<!-- Section/feed list widget -->
						<div class="{$ArticleSectionDisplay}">
						{include file="custom/front/aside/view_side_all_section_categories.tpl"}
						</div>
						{/if}
						{if $LatestByAuthorDisplay neq 'd-none'}
						<!-- Latest by author widget -->
						<div class="{$LatestByAuthorDisplay}">
						{include file="custom/front/aside/view_side_latestby_author.tpl"}
						</div>
						{/if}
						{if $ArticleCardLgDisplay neq 'd-none'}
						<!-- Card-lg widgets -->
						<div class="{$ArticleCardLgDisplay}">
						{include file="custom/front/aside/view_side_article_card_lg.tpl"}
						</div>
						{/if}
						{if $ArticleCarouselDisplay neq 'd-none'}
						<!-- Carousel widgets -->
						<div class="{$ArticleCarouselDisplay}">
						{include file="custom/front/aside/view_side_article_carousel.tpl"}
						</div>
						{/if}
						{if $ArticleCardSmDisplay neq 'd-none'}
						<!-- Card-sm widgets -->
						<div class="{$ArticleCardSmDisplay}">
						{include file="custom/front/aside/view_side_article_card_sm.tpl"}
						</div>
						{/if}
						{if $ArticleTwitterDisplay neq 'd-none'}
						<!-- Twitter feed widget -->
						<div class="{$ArticleTwitterDisplay}">
						{include file="custom/front/aside/view_side_all_twitter_feed.tpl"}
						</div>
						{/if}
					</aside><!-- /.col-auto -->

				</div><!-- /.row -->
			</div><!-- /#page-content.container -->
		</div><!-- /.container-fluid -->
	</article><!-- /.article -->

<!-- social widget scripts -->
<script type="text/javascript" src="https://platform.twitter.com/widgets.js" async charset="utf-8"></script>
<script type="text/javascript" src="https://assets.pinterest.com/js/pinit.js" async defer></script>
{/strip}
{include file="custom/front/footer.tpl"}