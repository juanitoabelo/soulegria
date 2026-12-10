{strip}
	{if $sectionLists.$FrontFooterSliderSecListNum.articleList|count == 0}
	{else}
	<div class="widget widget-recent-posts animated fadeInUp">
		<a href="{$THEFULLURL}Feed/{$sectionLists.$FrontFooterSliderSecListNum.url}" title="{$sectionLists.$FrontFooterSliderSecListNum.name}">
		<h5 class="widget-title" itemprop="name">{$sectionLists.$FrontFooterSliderSecListNum.name}</h5></a>
		<ul id="footer_slider" class="owl-carousel latest-posts-slider">
			{foreach from=$sectionLists.$FrontFooterSliderSecListNum.$FooterSliderSecListType item=myMenuItem}
			<li>
				<figure>
					<img class="lazyOwl img_object_fit_widget_side" data-src="{$myMenuItem.FeedImage}" alt="{$myMenuItem.FeedItemTitle}" />
					<div class="date">{$myMenuItem.CreatedDate|date_format:"%d"}
						<small>{$myMenuItem.CreatedDate|date_format:"%B"}</small>
					</div>
				</figure>
				<h4 class="">
				<a class="post-title" href="{$myMenuItem.FeedItemURL}" title="{$myMenuItem.FeedItemTitle}">
				{$myMenuItem.FeedItemTitle|truncate:60}</a>
				</h4>
				<p class="">{$myMenuItem.FeedItemDesc|strip_tags|substr:0:165}..</p>
				<a class="btn-link" href="{$myMenuItem.FeedItemURL}" title="{$myMenuItem.FeedItemTitle}">Read more</a>
			</li>
			{/foreach}
		</ul>
		<!-- slider nav -->
		<div class="latest-posts-slider-navigation">
			<span class="prev"><i class="fa fa-chevron-left"></i> Prev</span>
			<span class="next">Next <i class="fa fa-chevron-right"></i></span>
		</div>
	</div><!-- /.widget-recent-posts -->
	{/if}<!-- /footer widget -->
{/strip}