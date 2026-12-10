{strip}

	<!-- carousel top widget -->
	{if $sectionLists.$GeoCityCarouselTopID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoCityCarouselTopID.url}/" title="{$sectionLists.$GeoCityCarouselTopID.name}">{$sectionLists.$GeoCityCarouselTopID.name}</a>
		</h5>
		<div id="sidebarCarousel-{$GeoCityCarouselTopID}" class="carousel slide mb-70" data-ride="carousel" data-interval="{$GeoCityCarouselTopSpeed}">
			<!-- carousel indicators -->
			<ol class="carousel-indicators bottom-n30 mb-0">
				{foreach from=$sectionLists.$GeoCityCarouselTopID.$GeoCityCarouselTopType item=blogPostItem}
				<li class="{if $blogPostItem@first}active{/if}" data-target="#sidebarCarousel-{$GeoCityCarouselTopID}" data-slide-to="{$blogPostItem@index}"></li>
				{/foreach}
			</ol>
			<div class="carousel-inner">
				{foreach from=$sectionLists.$GeoCityCarouselTopID.$GeoCityCarouselTopType item=blogPostItem}
					{include file="custom/front/aside/view_side_all_carousel.tpl"}
				{/foreach}
			</div><!-- /.carousel-inner -->
		</div><!-- /.carousel -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- carousel middle widget -->
	{if $sectionLists.$GeoCityCarouselMidID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoCityCarouselMidID.url}/" title="{$sectionLists.$GeoCityCarouselMidID.name}">{$sectionLists.$GeoCityCarouselMidID.name}</a>
		</h5>
		<div id="sidebarCarousel-{$GeoCityCarouselMidID}" class="carousel slide mb-70" data-ride="carousel" data-interval="{$GeoCityCarouselMidSpeed}">
			<!-- carousel indicators -->
			<ol class="carousel-indicators bottom-n30 mb-0">
				{foreach from=$sectionLists.$GeoCityCarouselMidID.$GeoCityCarouselMidType item=blogPostItem}
				<li class="{if $blogPostItem@first}active{/if}" data-target="#sidebarCarousel-{$GeoCityCarouselMidID}" data-slide-to="{$blogPostItem@index}"></li>
				{/foreach}
			</ol>
			<div class="carousel-inner">
				{foreach from=$sectionLists.$GeoCityCarouselMidID.$GeoCityCarouselMidType item=blogPostItem}
					{include file="custom/front/aside/view_side_all_carousel.tpl"}
				{/foreach}
			</div><!-- /.carousel-inner -->
		</div><!-- /.carousel -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- carousel bottom widget -->
	{if $sectionLists.$GeoCityCarouselBotID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoCityCarouselBotID.url}/" title="{$sectionLists.$GeoCityCarouselBotID.name}">{$sectionLists.$GeoCityCarouselBotID.name}</a>
		</h5>
		<div id="sidebarCarousel-{$GeoCityCarouselBotID}" class="carousel slide mb-70" data-ride="carousel" data-interval="{$GeoCityCarouselBotSpeed}">
			<!-- carousel indicators -->
			<ol class="carousel-indicators bottom-n30 mb-0">
				{foreach from=$sectionLists.$GeoCityCarouselBotID.$GeoCityCarouselBotType item=blogPostItem}
				<li class="{if $blogPostItem@first}active{/if}" data-target="#sidebarCarousel-{$GeoCityCarouselBotID}" data-slide-to="{$blogPostItem@index}"></li>
				{/foreach}
			</ol>
			<div class="carousel-inner">
				{foreach from=$sectionLists.$GeoCityCarouselBotID.$GeoCityCarouselBotType item=blogPostItem}
					{include file="custom/front/aside/view_side_all_carousel.tpl"}
				{/foreach}
			</div><!-- /.carousel-inner -->
		</div><!-- /.carousel -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

{/strip}