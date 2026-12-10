{strip}

	<!-- carousel top widget -->
	{if $sectionLists.$SubtopicCarouselTopID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$SubtopicCarouselTopID.url}/" title="{$sectionLists.$SubtopicCarouselTopID.name}">{$sectionLists.$SubtopicCarouselTopID.name}</a>
		</h5>
		<div id="sidebarCarousel-{$SubtopicCarouselTopID}" class="carousel slide mb-70" data-ride="carousel" data-interval="{$SubtopicCarouselTopSpeed}">
			<!-- carousel indicators -->
			<ol class="carousel-indicators bottom-n30 mb-0">
				{foreach from=$sectionLists.$SubtopicCarouselTopID.$SubtopicCarouselTopType item=blogPostItem}
				<li class="{if $blogPostItem@first}active{/if}" data-target="#sidebarCarousel-{$SubtopicCarouselTopID}" data-slide-to="{$blogPostItem@index}"></li>
				{/foreach}
			</ol>
			<div class="carousel-inner">
				{foreach from=$sectionLists.$SubtopicCarouselTopID.$SubtopicCarouselTopType item=blogPostItem}
					{include file="custom/front/aside/view_side_all_carousel.tpl"}
				{/foreach}
			</div><!-- /.carousel-inner -->
		</div><!-- /.carousel -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- carousel middle widget -->
	{if $sectionLists.$SubtopicCarouselMidID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$SubtopicCarouselMidID.url}/" title="{$sectionLists.$SubtopicCarouselMidID.name}">{$sectionLists.$SubtopicCarouselMidID.name}</a>
		</h5>
		<div id="sidebarCarousel-{$SubtopicCarouselMidID}" class="carousel slide mb-70" data-ride="carousel" data-interval="{$SubtopicCarouselMidSpeed}">
			<!-- carousel indicators -->
			<ol class="carousel-indicators bottom-n30 mb-0">
				{foreach from=$sectionLists.$SubtopicCarouselMidID.$SubtopicCarouselMidType item=blogPostItem}
				<li class="{if $blogPostItem@first}active{/if}" data-target="#sidebarCarousel-{$SubtopicCarouselMidID}" data-slide-to="{$blogPostItem@index}"></li>
				{/foreach}
			</ol>
			<div class="carousel-inner">
				{foreach from=$sectionLists.$SubtopicCarouselMidID.$SubtopicCarouselMidType item=blogPostItem}
					{include file="custom/front/aside/view_side_all_carousel.tpl"}
				{/foreach}
			</div><!-- /.carousel-inner -->
		</div><!-- /.carousel -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- carousel bottom widget -->
	{if $sectionLists.$SubtopicCarouselBotID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$SubtopicCarouselBotID.url}/" title="{$sectionLists.$SubtopicCarouselBotID.name}">{$sectionLists.$SubtopicCarouselBotID.name}</a>
		</h5>
		<div id="sidebarCarousel-{$SubtopicCarouselBotID}" class="carousel slide mb-70" data-ride="carousel" data-interval="{$SubtopicCarouselBotSpeed}">
			<!-- carousel indicators -->
			<ol class="carousel-indicators bottom-n30 mb-0">
				{foreach from=$sectionLists.$SubtopicCarouselBotID.$SubtopicCarouselBotType item=blogPostItem}
				<li class="{if $blogPostItem@first}active{/if}" data-target="#sidebarCarousel-{$SubtopicCarouselBotID}" data-slide-to="{$blogPostItem@index}"></li>
				{/foreach}
			</ol>
			<div class="carousel-inner">
				{foreach from=$sectionLists.$SubtopicCarouselBotID.$SubtopicCarouselBotType item=blogPostItem}
					{include file="custom/front/aside/view_side_all_carousel.tpl"}
				{/foreach}
			</div><!-- /.carousel-inner -->
		</div><!-- /.carousel -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

{/strip}