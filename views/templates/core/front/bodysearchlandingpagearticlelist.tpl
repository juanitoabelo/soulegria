{include file="/custom/front/headerlisting.tpl"}
<div class="mh-el page-sidebar">
	<div class="container pdt50 pdb50">
		<div class="row">
			<div class="col-sm-12">
				<h1 class="title">{$listingDetails.ListingTitle} Articles</h1>
				<div class="row facility-info">
					<div class="col-xs-12 col-sm-6 listing-subtitle">
						<div>
							{$listingDetails.SubTitle}{if $listingDetails.SubTitle != ''},&nbsp;{/if}{$listingDetails.CompanyCity}, {$listingDetails.CompanyState}
						</div>
					</div>
					<div class="col-xs-6 col-sm-3">
						<p class="tc-phone"><i class="fa fa-phone" aria-hidden="true"></i> {if $phone != ''}{$phone}{/if}</p>
					</div>
					<div class="col-xs-6 col-sm-3"><img class="verified" alt="{$CompanyLogoAlt}" src="{$CompanyLogo}" /></div>
				</div>
			</div>
		</div>
		<div class="space-90"></div>
		<div class="row">
			<div class="col-sm-12">
				<div class="col-sm-4">
					<div id="facility-summary">
						{if $listingDetails.CompanyImage != ''}
            <figure>
              <img src="{$listingDetails.CompanyImage}" alt="{$listingDetails.ListingTitle}" class="img_object_fit_landing_profile"/>
            </figure>
						{else}
						<div><img src="/img/search/profile-avatar.png" alt="{$listingDetails.ListingTitle} avatar image" class="img_object_fit_landing_profile"/></div>
						{/if}
						<div class="mb mt">
							<a class="btn btn-primary info" href="{$THEFULLURL}LandingPage/{$listingDetails.DomainKey}/">About Me</a>
							<a class="btn btn-primary info active" href="{$THEFULLURL}Articles/{$listingDetails.DomainKey}/">My Articles</a>
							{*<a class="btn btn-primary info" href="{$THEFULLURL}Groups/{$listingDetails.DomainKey}/">Groups</a>*}
							<a class="btn btn-primary info" href="{$THEFULLURL}Social/{$listingDetails.DomainKey}/">My Social Media</a>
							<a class="btn btn-primary info" href="{$THEFULLURL}Reviews/{$listingDetails.DomainKey}/">Reviews</a>
							<a class="btn btn-primary info" href="{$THEFULLURL}Locations/{$listingDetails.DomainKey}/">Add'l Locations</a>
						</div>
						<div class="mb mt">
							<!-- AddThis Button BEGIN -->
							<a class="btn btn-info info addthis_button" href="https://www.addthis.com/bookmark.php?v=300&amp;pubid=xa-51416432529359d9">Share This Page</a>
							<script type="text/javascript" src="//s7.addthis.com/js/300/addthis_widget.js#pubid=xa-51416432529359d9"></script>
							<!-- AddThis Button END -->
							{if $listingDetails.CompanyURL != ''}<a class="btn btn-info info" href="{$listingDetails.CompanyURL}">Visit My Website</a>{/if}
						</div>
					</div>
				</div>
        
				<div class="col-sm-8 article-content">
					<div class="row block-streams el-block-1 isotope">
						{if $countArticle == 0}
						<div>{$listingDetails.ListingTitle} has not published any articles yet.</div>
						{else}
						<div style="" class="post-78 post type-post status-publish format-standard hentry up-up-child col-sm-6 isotope-item">
							<div class="post-box-big animated fadeInUp">
								<div class="thumb-wrap zoom-zoom">
									<a title="{$articleList.0.ArticleTitle}" rel="bookmark" href="{$THEFULLURL}Article/{$listingDetails.DomainKey}/{$articleList.0.DomainKey}/"><img title="{$articleList.0.ArticleTitle}" alt="{$articleList.0.ArticleTitle}" src="{$articleList.0.FeedImage}" class="entry-thumb zoom-it three" /></a>
								</div>
								<div class="meta-info no-bottom">
									<span class="ava-auth"><img width="14" height="14" title="{$listingDetails.ListingTitle}" alt="{$listingDetails.ListingTitle}" src="{$listingDetails.CompanyImage}" class="entry-thumb" /></span>
									<span class="entry-author"><a href="{$THEFULLURL}LandingPage/{$listingDetails.DomainKey}/">{$listingDetails.ListingTitle}</a></span>
								</div>
								<h3 class="entry-title"><a title="{$articleList.0.ArticleTitle}" rel="bookmark" href="{$THEFULLURL}Article/{$listingDetails.DomainKey}/{$articleList.0.DomainKey}/">{$articleList.0.ArticleTitle}</a></h3>
								<div class="i-summary">
									<p>{$articleList.0.ArticleText|strip_tags|substr:0:270}...</p>
								</div>
							</div>
						</div>
						<div style="" class="post-78 post type-post status-publish format-standard hentry up-up-child col-sm-6 isotope-item">
							<div class="widget clearfix widget_recents" id="maha_recent_posts-3">
								{foreach from=$articleList key=ac item=myArticle}
								{if $myArticle.IsRejected == 0}
								{if $ac > 0}
								{if $ac < 8}
								<div class="post-box-small recent-item clearfix">
									<div class="thumb-wrap zoom-zoom three">
										<a title="{$myArticle.ArticleTitle}" rel="bookmark" href="{$THEFULLURL}Article/{$listingDetails.DomainKey}/{$myArticle.DomainKey}/">
										<img width="82" height="" title="{$myArticle.ArticleTitle}" alt="{$myArticle.ArticleTitle}" src="{$myArticle.FeedImage}" class="entry-thumb zoom-it three" />
										</a>
									</div>
									<div class="box-small-wrap">
										<h3 class="entry-title short-bottom">
											<a title="{$myArticle.ArticleTitle}" rel="bookmark" href="{$THEFULLURL}Article/{$listingDetails.DomainKey}/{$myArticle.DomainKey}/">
											{$myArticle.ArticleTitle}
											</a>
										</h3>
										<div class="meta-info">
											<span class="entry-author"></span>
											<time datetime="{$myArticle.PostDate}" class="entry-date" itemprop="dateCreated">
											{$myArticle.PostDate}
											</time>
										</div>
									</div>
								</div>
								{/if}
								{/if}
								{/if}
								{/foreach}
							</div>
						</div>
						{/if}
					</div>
				</div>
			</div>
			<div class="col-sm-12">
				{foreach from=$articleList key=ac item=myArticle}
				{if $myArticle.IsRejected == 0}
				{if $ac > 7}
				<div class="col-sm-4">
					<div style="height:640px;" class="post-78 post type-post status-publish format-standard hentry up-up-child col-sm-12 isotope-item">
						<div class="post-box-big animated fadeInUp">
							<div class="thumb-wrap zoom-zoom">
								<a title="{$myArticle.ArticleTitle}" rel="bookmark" href="{$THEFULLURL}Article/{$listingDetails.DomainKey}/{$myArticle.DomainKey}/"><img title="{$myArticle.ArticleTitle}" alt="{$myArticle.ArticleTitle}" src="{$myArticle.FeedImage}" class="entry-thumb zoom-it three" /></a>
							</div>
							<div class="meta-info no-bottom">
								<span class="ava-auth"><img width="14" height="14" title="{$listingDetails.ListingTitle}" alt="{$listingDetails.ListingTitle}" src="{$listingDetails.CompanyImage}" class="entry-thumb" /></span>
								<span class="entry-author"><a href="{$THEFULLURL}LandingPage/{$listingDetails.DomainKey}/">{$listingDetails.ListingTitle}</a></span>
							</div>
							<h3 class="entry-title"><a title="{$myArticle.ArticleTitle}" rel="bookmark" href="{$THEFULLURL}Article/{$listingDetails.DomainKey}/{$myArticle.DomainKey}/">{$myArticle.ArticleTitle}</a></h3>
							<div class="i-summary">
								<p>{$myArticle.ArticleText|strip_tags|substr:0:270}...</p>
							</div>
						</div>
					</div>
				</div>
				{/if}
				{/if}
				{/foreach}
			</div>
		</div>
    
    <!--**REQUIRED FOR RED FROG CDP FUNCTIONALITY**
    **Auto Structured Data Markup**-->
    <div style="display:none">
      {$ScriptSchemaLandingPrem}
    </div><!--/structured data markup-->
	</div>
</div>
</div>
{include file="/custom/front/footerlisting.tpl"}