{strip}

	<!-- carousel top widget -->
	{if $sectionLists.$GeoStateCarouselTopID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoStateCarouselTopID.url}/" title="{$sectionLists.$GeoStateCarouselTopID.name}">{$sectionLists.$GeoStateCarouselTopID.name}</a>
		</h5>
		<div id="sidebarCarousel-{$GeoStateCarouselTopID}" class="carousel slide mb-70" data-ride="carousel" data-interval="{$GeoStateCarouselTopSpeed}">
			<!-- carousel indicators -->
			<ol class="carousel-indicators bottom-n30 mb-0">
				{foreach from=$sectionLists.$GeoStateCarouselTopID.$GeoStateCarouselTopType item=blogPostItem}
				<li class="{if $blogPostItem@first}active{/if}" data-target="#sidebarCarousel-{$GeoStateCarouselTopID}" data-slide-to="{$blogPostItem@index}"></li>
				{/foreach}
			</ol>
			<div class="carousel-inner">
				{foreach from=$sectionLists.$GeoStateCarouselTopID.$GeoStateCarouselTopType item=blogPostItem}
					{include file="custom/front/aside/view_side_all_carousel.tpl"}
				{/foreach}
			</div><!-- /.carousel-inner -->
		</div><!-- /.carousel -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- carousel middle widget -->
	{if $sectionLists.$GeoStateCarouselMidID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoStateCarouselMidID.url}/" title="{$sectionLists.$GeoStateCarouselMidID.name}">{$sectionLists.$GeoStateCarouselMidID.name}</a>
		</h5>
		<div id="sidebarCarousel-{$GeoStateCarouselMidID}" class="carousel slide mb-70" data-ride="carousel" data-interval="{$GeoStateCarouselMidSpeed}">
			<!-- carousel indicators -->
			<ol class="carousel-indicators bottom-n30 mb-0">
				{foreach from=$sectionLists.$GeoStateCarouselMidID.$GeoStateCarouselMidType item=blogPostItem}
				<li class="{if $blogPostItem@first}active{/if}" data-target="#sidebarCarousel-{$GeoStateCarouselMidID}" data-slide-to="{$blogPostItem@index}"></li>
				{/foreach}
			</ol>
			<div class="carousel-inner">
				{foreach from=$sectionLists.$GeoStateCarouselMidID.$GeoStateCarouselMidType item=blogPostItem}
					{include file="custom/front/aside/view_side_all_carousel.tpl"}
				{/foreach}
			</div><!-- /.carousel-inner -->
		</div><!-- /.carousel -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- carousel bottom widget -->
	{if $sectionLists.$GeoStateCarouselBotID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoStateCarouselBotID.url}/" title="{$sectionLists.$GeoStateCarouselBotID.name}">{$sectionLists.$GeoStateCarouselBotID.name}</a>
		</h5>
		<div id="sidebarCarousel-{$GeoStateCarouselBotID}" class="carousel slide mb-70" data-ride="carousel" data-interval="{$GeoStateCarouselBotSpeed}">
			<!-- carousel indicators -->
			<ol class="carousel-indicators bottom-n30 mb-0">
				{foreach from=$sectionLists.$GeoStateCarouselBotID.$GeoStateCarouselBotType item=blogPostItem}
				<li class="{if $blogPostItem@first}active{/if}" data-target="#sidebarCarousel-{$GeoStateCarouselBotID}" data-slide-to="{$blogPostItem@index}"></li>
				{/foreach}
			</ol>
			<div class="carousel-inner">
				{foreach from=$sectionLists.$GeoStateCarouselBotID.$GeoStateCarouselBotType item=blogPostItem}
					{include file="custom/front/aside/view_side_all_carousel.tpl"}
				{/foreach}
			</div><!-- /.carousel-inner -->
		</div><!-- /.carousel -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

{/strip}