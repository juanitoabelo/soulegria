{strip}

	<!-- carousel top widget -->
	{if $sectionLists.$ArticleCarouselTopID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$ArticleCarouselTopID.url}/" title="{$sectionLists.$ArticleCarouselTopID.name}">{$sectionLists.$ArticleCarouselTopID.name}</a>
		</h5>
		<div id="sidebarCarousel-{$ArticleCarouselTopID}" class="carousel slide mb-70" data-ride="carousel" data-interval="{$ArticleCarouselTopSpeed}">
			<!-- carousel indicators -->
			<ol class="carousel-indicators bottom-n30 mb-0">
				{foreach from=$sectionLists.$ArticleCarouselTopID.$ArticleCarouselTopType item=blogPostItem}
				<li class="{if $blogPostItem@first}active{/if}" data-target="#sidebarCarousel-{$ArticleCarouselTopID}" data-slide-to="{$blogPostItem@index}"></li>
				{/foreach}
			</ol>
			<div class="carousel-inner">
				{foreach from=$sectionLists.$ArticleCarouselTopID.$ArticleCarouselTopType item=blogPostItem}
					{include file="custom/front/aside/view_side_all_carousel.tpl"}
				{/foreach}
			</div><!-- /.carousel-inner -->
		</div><!-- /.carousel -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- carousel middle widget -->
	{if $sectionLists.$ArticleCarouselMidID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$ArticleCarouselMidID.url}/" title="{$sectionLists.$ArticleCarouselMidID.name}">{$sectionLists.$ArticleCarouselMidID.name}</a>
		</h5>
		<div id="sidebarCarousel-{$ArticleCarouselMidID}" class="carousel slide mb-70" data-ride="carousel" data-interval="{$ArticleCarouselMidSpeed}">
			<!-- carousel indicators -->
			<ol class="carousel-indicators bottom-n30 mb-0">
				{foreach from=$sectionLists.$ArticleCarouselMidID.$ArticleCarouselMidType item=blogPostItem}
				<li class="{if $blogPostItem@first}active{/if}" data-target="#sidebarCarousel-{$ArticleCarouselMidID}" data-slide-to="{$blogPostItem@index}"></li>
				{/foreach}
			</ol>
			<div class="carousel-inner">
				{foreach from=$sectionLists.$ArticleCarouselMidID.$ArticleCarouselMidType item=blogPostItem}
					{include file="custom/front/aside/view_side_all_carousel.tpl"}
				{/foreach}
			</div><!-- /.carousel-inner -->
		</div><!-- /.carousel -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- carousel bottom widget -->
	{if $sectionLists.$ArticleCarouselBotID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$ArticleCarouselBotID.url}/" title="{$sectionLists.$ArticleCarouselBotID.name}">{$sectionLists.$ArticleCarouselBotID.name}</a>
		</h5>
		<div id="sidebarCarousel-{$ArticleCarouselBotID}" class="carousel slide mb-70" data-ride="carousel" data-interval="{$ArticleCarouselBotSpeed}">
			<!-- carousel indicators -->
			<ol class="carousel-indicators bottom-n30 mb-0">
				{foreach from=$sectionLists.$ArticleCarouselBotID.$ArticleCarouselBotType item=blogPostItem}
				<li class="{if $blogPostItem@first}active{/if}" data-target="#sidebarCarousel-{$ArticleCarouselBotID}" data-slide-to="{$blogPostItem@index}"></li>
				{/foreach}
			</ol>
			<div class="carousel-inner">
				{foreach from=$sectionLists.$ArticleCarouselBotID.$ArticleCarouselBotType item=blogPostItem}
					{include file="custom/front/aside/view_side_all_carousel.tpl"}
				{/foreach}
			</div><!-- /.carousel-inner -->
		</div><!-- /.carousel -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

{/strip}