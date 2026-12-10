{strip}

	<!-- Sidebar carousel -->
	{if $sectionLists.$AuthorCarouselID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$AuthorCarouselID.url}/" title="{$sectionLists.$AuthorCarouselID.name}">{$sectionLists.$AuthorCarouselID.name}</a>
		</h5>
		<div id="sidebarCarousel-{$AuthorCarouselID}" class="carousel slide mb-70" data-ride="carousel">
			<!-- carousel indicators -->
			<ol class="carousel-indicators bottom-n30 mb-0">
				{foreach from=$sectionLists.$AuthorCarouselID.$AuthorCarouselType item=blogPostItem}
				<li class="{if $blogPostItem@first}active{/if}" data-target="#sidebarCarousel-{$AuthorCarouselID}" data-slide-to="{$blogPostItem@index}"></li>
				{/foreach}
			</ol>
			<div class="carousel-inner">
				{foreach from=$sectionLists.$AuthorCarouselID.$AuthorCarouselType item=blogPostItem}
					{include file="custom/front/aside/view_side_all_carousel.tpl"}
				{/foreach}
			</div><!-- /.carousel-inner -->
		</div><!-- /.carousel -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

{/strip}