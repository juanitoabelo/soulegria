{include file="/custom/front/header.tpl"}
<div class="mh-el page-sidebar single-regular">
	<div class="container">		
		<div class="row">
			<div class="col-12 col-md-8">
				<div class="main-content">
					<div class="maha-crumbs"><span itemscope itemtype="http://data-vocabulary.org/Breadcrumb"><a href="/"  itemprop="url"><span itemprop="title">Home</span></a></span> <i class="icon-right-open-mini"></i> <span itemscope itemtype="http://data-vocabulary.org/Breadcrumb"><a itemprop="url" href="/LandingPage/{$listingDetails.DomainKey}/" title="{$listingDetails.ListingTitle}"><span itemprop="title">{$listingDetails.ListingTitle}</span></a></span> <i class="icon-down-open-mini"></i> {* <span class="current">{$articleDetails.ArticleTitle}</span> *}</div>
					<article id="post-2729" class="main-content single-post-box" >
						<header>
							<h1 class="entry-title">{$articleDetails.ArticleTitle}</h1>
							
							<div class="title-divider"></div>
{*
							<div class="meta-share">
								<span class="header-font">SHARE</span>
								<a class="social-facebook" href="http://www.facebook.com/sharer.php?u={$THEFULLURL}Article/{$listingDetails.DomainKey}/{$articleDetails.DomainKey}/&amp;t={$articleDetails.ArticleTitle}" title="Share on Facebook" target="_blank"><i class="icon-facebook"></i></a>
								<a class="social-twitter" href="https://twitter.com/home?status={$articleDetails.ArticleTitle}+{$THEFULLURL}Article/{$listingDetails.DomainKey}/{$articleDetails.DomainKey}/" title="Share on Twitter" target="_blank"><i class="icon-twitter"></i></a>
								<a class="social-googleplus" href="https://plus.google.com/share?url={$THEFULLURL}Article/{$listingDetails.DomainKey}/{$articleDetails.DomainKey}/" title="Share on Google+" target="_blank"><i class="icon-gplus"></i></a>
								<a class="social-pinterest" href="http://pinterest.com/pin/create/button/?url={$THEFULLURL}Article/{$listingDetails.DomainKey}/{$articleDetails.DomainKey}/&amp;media={$articleDetails.FeedImage}&amp;description={$articleDetails.ArticleTitle}" title="Share on Pinterest" target="_blank"><i class="icon-pinterest"></i></a>
							</div>
*}
							<div class="meta-info">
								{if $authorDetails.ImageURL != ''}
								<span class="ava-auth">
									<img width="14" height="14" class="entry-thumb" src="{$authorDetails.ImageURL}" alt="" title="{$authorDetails.FirstName} {$authorDetails.LastName}"/>
								</span>
								{/if}
								<span itemprop="author" class="entry-author">
									<a href="{$THEFULLURL}LandingPage/{$listingDetails.DomainKey}/">
										<span itemprop="name">{$listingDetails.ListingTitle}</span>
									</a>
								</span>, 
								<time class="entry-date" datetime="{$articleDetails.PostDate}" >
									{$articleDetails.PostDate|date_format:"%B %e, %Y %r"}		</time>	
							</div>
						</header>

						{if $articleDetails.FeedImage != ''}
							<div class="thumb-wrap"><img class="entry-thumb" src="{$articleDetails.FeedImage}" alt="{$articleDetails.ArticleTitle}" title="{$articleDetails.ArticleTitle}"></div>
						{/if}

						<div class="text-content">
							
							{$articleDetails.ArticleText}
						</div>
						
						<div class='comments-area' style='width:100%; !important;'>
					<div class="fb-comments" data-href="{$THEFULLURL}Article/{$listingDetails.DomainKey}/{$articleDetails.DomainKey}/" data-width="400" data-numposts="5" data-colorscheme="light"></div>
					</div>

						<footer class="clearfix both">
							<div class="meta-tags clearfix">
								{if $tagLinks != ''}
								Tags: {$tagLinks}
								{/if}
							</div>
							
							{include file='viewbottomad.tpl'}<br /><br />

							<div class="one-divider"></div>
							
							<div class="next-prev">
													
							<a class="next" href="{$relatedList.0.FeedItemURL}" rel="next"><i class="icon-right-open-big"></i><div class="np-caption">Next article</div><div class="np-title">{$relatedList.0.FeedItemTitle}</div></a>									
							<a class="prev" href="{$relatedList.1.FeedItemURL}" rel="prev"><i class="icon-left-open-big"></i><div class="np-caption">Previous article</div><div class="np-title">{$relatedList.1.FeedItemTitle}</div></a>									                  
							</div>
							
						</footer>
					</article> 
						
					<!-- Related Article -->
					<div class="related-article">
						<div class="row">
							<div class="col-12">
								<div class="block-cap">
									<h3>Related Article</h3>
								</div>
							</div>
						</div>
						<div class="row block-streams el-block-5">
							{foreach from=$relatedList item=myRelated name=foorel}
								{if $smarty.foreach.foorel.index > 1}
									<!-- Stream Item -->
									<div class="col-12 col-md-4">
										<div class="post-box-normal" >
											<div class="meta-info">
												{if $myRelated.AuthorImage != ''}
													<span class="ava-auth">
														<img width="14" height="14" class="entry-thumb" src="{$myRelated.AuthorImage}" alt="" title="{$myRelated.AuthorName}">
													</span>
												{/if}
												<span class="entry-author"><a href="{$myRelated.AuthorURL}">{$myRelated.AuthorName}</a></span>, 
												<time class="entry-date" datetime="{$myRelated.CreatedDate}" >{$myRelated.CreatedDate|date_format:"%B %e, %Y %r"}</time>
											</div>
											<div class="thumb-wrap zoom-zoom">
												<a href="{$myRelated.FeedItemURL}" rel="bookmark" title="{$myRelated.FeedItemTitle}">
													<img class="zoom-it three" class="entry-thumb" src="{$myRelated.FeedImage}" alt="{$myRelated.FeedItemTitle}" title="{$myRelated.FeedItemTitle}"/>
												</a>
											</div>
											<h3 class="entry-title"><a itemprop="url" href="{$myRelated.FeedItemURL}" rel="bookmark" title="{$myRelated.FeedItemTitle}">{$myRelated.FeedItemTitle}</a></h3>
</div>								</div>
								{/if}
							{/foreach}
						</div>
					</div>

					
					{literal}
					<script>
					    (function($,sr){
					      var debounce = function (func, threshold, execAsap) {
					          var timeout;
					          return function debounced () {
					              var obj = this, args = arguments;
					              function delayed () {
					                  if (!execAsap)
					                      func.apply(obj, args);
					                  timeout = null;
					              };
					              if (timeout)
					                  clearTimeout(timeout);
					              else if (execAsap)
					                  func.apply(obj, args);
					
					              timeout = setTimeout(delayed, threshold || 100);
					          };
					      }
					      // smartresize 
					      jQuery.fn[sr] = function(fn){  return fn ? this.bind('resize', debounce(fn)) : this.trigger(sr); };
					    })(jQuery,'smartresize');
					    jQuery(document).ready(function(){
					        if (jQuery(".comments-area").width() != document.getElementsByClassName("fb-comments")[0].getAttribute("data-width")) {
					            jQuery(".fb-comments").attr("data-width", jQuery(".comments-area").width());
					        }
					        jQuery(window).smartresize(function(){
					            if (jQuery(".comments-area").width() != document.getElementsByClassName("fb-comments")[0].getAttribute("data-width")) {
					                jQuery(".fb-comments").attr("data-width", jQuery(".comments-area").width());
					                FB.XFBML.parse(jQuery(".comments-area")[0]);
					            }
					        });
					    });
					</script>
					{/literal}		
				</div>
			</div>
			<div class="col-12 col-md-4">
				<div class="sidebar">

					
                </div>
			</div>
		</div>
	</div>
</div>
{include file="/custom/front/footer.tpl"}