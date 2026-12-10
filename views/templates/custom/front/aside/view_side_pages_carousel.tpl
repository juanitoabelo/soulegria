{strip}

	<!-- carousel top widget -->
	{if $sectionLists.$PageCarouselTopID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$PageCarouselTopID.url}/" title="{$sectionLists.$PageCarouselTopID.name}">{$sectionLists.$PageCarouselTopID.name}</a>
		</h5>
		<div id="sidebarCarousel-{$PageCarouselTopID}" class="carousel slide mb-70" data-ride="carousel" data-interval="{$PageCarouselTopSpeed}">
			<!-- carousel indicators -->
			<ol class="carousel-indicators bottom-n30 mb-0">
				{foreach from=$sectionLists.$PageCarouselTopID.$PageCarouselTopType item=blogPostItem}
				<li class="{if $blogPostItem@first}active{/if}" data-target="#sidebarCarousel-{$PageCarouselTopID}" data-slide-to="{$blogPostItem@index}"></li>
				{/foreach}
			</ol>
			<div class="carousel-inner">
				{foreach from=$sectionLists.$PageCarouselTopID.$PageCarouselTopType item=blogPostItem}
					{include file="custom/front/aside/view_side_all_carousel.tpl"}
				{/foreach}
			</div><!-- /.carousel-inner -->
		</div><!-- /.carousel -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- carousel middle widget -->
	{if $sectionLists.$PageCarouselMidID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$PageCarouselMidID.url}/" title="{$sectionLists.$PageCarouselMidID.name}">{$sectionLists.$PageCarouselMidID.name}</a>
		</h5>
		<div id="sidebarCarousel-{$PageCarouselMidID}" class="carousel slide mb-70" data-ride="carousel" data-interval="{$PageCarouselMidSpeed}">
			<!-- carousel indicators -->
			<ol class="carousel-indicators bottom-n30 mb-0">
				{foreach from=$sectionLists.$PageCarouselMidID.$PageCarouselMidType item=blogPostItem}
				<li class="{if $blogPostItem@first}active{/if}" data-target="#sidebarCarousel-{$PageCarouselMidID}" data-slide-to="{$blogPostItem@index}"></li>
				{/foreach}
			</ol>
			<div class="carousel-inner">
				{foreach from=$sectionLists.$PageCarouselMidID.$PageCarouselMidType item=blogPostItem}
					{include file="custom/front/aside/view_side_all_carousel.tpl"}
				{/foreach}
			</div><!-- /.carousel-inner -->
		</div><!-- /.carousel -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- carousel bottom widget -->
	{if $sectionLists.$PageCarouselBotID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$PageCarouselBotID.url}/" title="{$sectionLists.$PageCarouselBotID.name}">{$sectionLists.$PageCarouselBotID.name}</a>
		</h5>
		<div id="sidebarCarousel-{$PageCarouselBotID}" class="carousel slide mb-70" data-ride="carousel" data-interval="{$PageCarouselBotSpeed}">
			<!-- carousel indicators -->
			<ol class="carousel-indicators bottom-n30 mb-0">
				{foreach from=$sectionLists.$PageCarouselBotID.$PageCarouselBotType item=blogPostItem}
				<li class="{if $blogPostItem@first}active{/if}" data-target="#sidebarCarousel-{$PageCarouselBotID}" data-slide-to="{$blogPostItem@index}"></li>
				{/foreach}
			</ol>
			<div class="carousel-inner">
				{foreach from=$sectionLists.$PageCarouselBotID.$PageCarouselBotType item=blogPostItem}
					{include file="custom/front/aside/view_side_all_carousel.tpl"}
				{/foreach}
			</div><!-- /.carousel-inner -->
		</div><!-- /.carousel -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

{/strip}