{strip}

	<!-- Sidebar carousel (top) -->
	{if $sectionLists.$GeoParentCarouselTopID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoParentCarouselTopID.url}/" title="{$sectionLists.$GeoParentCarouselTopID.name}">{$sectionLists.$GeoParentCarouselTopID.name}</a>
		</h5>
		<div id="sidebarCarousel-{$GeoParentCarouselTopID}" class="carousel slide mb-70" data-ride="carousel" data-interval="{$GeoParentCarouselTopSpeed}">
			<!-- carousel indicators -->
			<ol class="carousel-indicators bottom-n30 mb-0">
				{foreach from=$sectionLists.$GeoParentCarouselTopID.$GeoParentCarouselTopType item=blogPostItem}
				<li class="{if $blogPostItem@first}active{/if}" data-target="#sidebarCarousel-{$GeoParentCarouselTopID}" data-slide-to="{$blogPostItem@index}"></li>
				{/foreach}
			</ol>
			<div class="carousel-inner">
				{foreach from=$sectionLists.$GeoParentCarouselTopID.$GeoParentCarouselTopType item=blogPostItem}
					{include file="custom/front/aside/view_side_all_carousel.tpl"}
				{/foreach}
			</div><!-- /.carousel-inner -->
		</div><!-- /.carousel -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- Sidebar carousel (middle) -->
	{if $sectionLists.$GeoParentCarouselMidID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoParentCarouselMidID.url}/" title="{$sectionLists.$GeoParentCarouselMidID.name}">{$sectionLists.$GeoParentCarouselMidID.name}</a>
		</h5>
		<div id="sidebarCarousel-{$GeoParentCarouselMidID}" class="carousel slide mb-70" data-ride="carousel" data-interval="{$GeoParentCarouselMidSpeed}">
			<!-- carousel indicators -->
			<ol class="carousel-indicators bottom-n30 mb-0">
				{foreach from=$sectionLists.$GeoParentCarouselMidID.$GeoParentCarouselMidType item=blogPostItem}
				<li class="{if $blogPostItem@first}active{/if}" data-target="#sidebarCarousel-{$GeoParentCarouselMidID}" data-slide-to="{$blogPostItem@index}"></li>
				{/foreach}
			</ol>
			<div class="carousel-inner">
				{foreach from=$sectionLists.$GeoParentCarouselMidID.$GeoParentCarouselMidType item=blogPostItem}
					{include file="custom/front/aside/view_side_all_carousel.tpl"}
				{/foreach}
			</div><!-- /.carousel-inner -->
		</div><!-- /.carousel -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- Sidebar carousel (bottom) -->
	{if $sectionLists.$GeoParentCarouselBotID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoParentCarouselBotID.url}/" title="{$sectionLists.$GeoParentCarouselBotID.name}">{$sectionLists.$GeoParentCarouselBotID.name}</a>
		</h5>
		<div id="sidebarCarousel-{$GeoParentCarouselBotID}" class="carousel slide mb-70" data-ride="carousel" data-interval="{$GeoParentCarouselBotSpeed}">
			<!-- carousel indicators -->
			<ol class="carousel-indicators bottom-n30 mb-0">
				{foreach from=$sectionLists.$GeoParentCarouselBotID.$GeoParentCarouselBotType item=blogPostItem}
				<li class="{if $blogPostItem@first}active{/if}" data-target="#sidebarCarousel-{$GeoParentCarouselBotID}" data-slide-to="{$blogPostItem@index}"></li>
				{/foreach}
			</ol>
			<div class="carousel-inner">
				{foreach from=$sectionLists.$GeoParentCarouselBotID.$GeoParentCarouselBotType item=blogPostItem}
					{include file="custom/front/aside/view_side_all_carousel.tpl"}
				{/foreach}
			</div><!-- /.carousel-inner -->
		</div><!-- /.carousel -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

{/strip}