{strip}

	<!-- carousel top widget -->
	{if $sectionLists.$TopicCarouselTopID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$TopicCarouselTopID.url}/" title="{$sectionLists.$TopicCarouselTopID.name}">{$sectionLists.$TopicCarouselTopID.name}</a>
		</h5>
		<div id="sidebarCarousel-{$TopicCarouselTopID}" class="carousel slide mb-70" data-ride="carousel" data-interval="{$TopicCarouselTopSpeed}">
			<!-- carousel indicators -->
			<ol class="carousel-indicators bottom-n30 mb-0">
				{foreach from=$sectionLists.$TopicCarouselTopID.$TopicCarouselTopType item=blogPostItem}
				<li class="{if $blogPostItem@first}active{/if}" data-target="#sidebarCarousel-{$TopicCarouselTopID}" data-slide-to="{$blogPostItem@index}"></li>
				{/foreach}
			</ol>
			<div class="carousel-inner">
				{foreach from=$sectionLists.$TopicCarouselTopID.$TopicCarouselTopType item=blogPostItem}
					{include file="custom/front/aside/view_side_all_carousel.tpl"}
				{/foreach}
			</div><!-- /.carousel-inner -->
		</div><!-- /.carousel -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

{*!---------- blocked content ----------

	<!-- carousel middle widget -->
	{if $sectionLists.$TopicCarouselMidID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$TopicCarouselMidID.url}/" title="{$sectionLists.$TopicCarouselMidID.name}">{$sectionLists.$TopicCarouselMidID.name}</a>
		</h5>
		<div id="sidebarCarousel-{$TopicCarouselMidID}" class="carousel slide mb-70" data-ride="carousel" data-interval="{$TopicCarouselMidSpeed}">
			<!-- carousel indicators -->
			<ol class="carousel-indicators bottom-n30 mb-0">
				{foreach from=$sectionLists.$TopicCarouselMidID.$TopicCarouselMidType item=blogPostItem}
				<li class="{if $blogPostItem@first}active{/if}" data-target="#sidebarCarousel-{$TopicCarouselMidID}" data-slide-to="{$blogPostItem@index}"></li>
				{/foreach}
			</ol>
			<div class="carousel-inner">
				{foreach from=$sectionLists.$TopicCarouselMidID.$TopicCarouselMidType item=blogPostItem}
					{include file="custom/front/aside/view_side_all_carousel.tpl"}
				{/foreach}
			</div><!-- /.carousel-inner -->
		</div><!-- /.carousel -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- carousel bottom widget -->
	{if $sectionLists.$TopicCarouselBotID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$TopicCarouselBotID.url}/" title="{$sectionLists.$TopicCarouselBotID.name}">{$sectionLists.$TopicCarouselBotID.name}</a>
		</h5>
		<div id="sidebarCarousel-{$TopicCarouselBotID}" class="carousel slide mb-70" data-ride="carousel" data-interval="{$TopicCarouselBotSpeed}">
			<!-- carousel indicators -->
			<ol class="carousel-indicators bottom-n30 mb-0">
				{foreach from=$sectionLists.$TopicCarouselBotID.$TopicCarouselBotType item=blogPostItem}
				<li class="{if $blogPostItem@first}active{/if}" data-target="#sidebarCarousel-{$TopicCarouselBotID}" data-slide-to="{$blogPostItem@index}"></li>
				{/foreach}
			</ol>
			<div class="carousel-inner">
				{foreach from=$sectionLists.$TopicCarouselBotID.$TopicCarouselBotType item=blogPostItem}
					{include file="custom/front/aside/view_side_all_carousel.tpl"}
				{/foreach}
			</div><!-- /.carousel-inner -->
		</div><!-- /.carousel -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

--------------------*}

{/strip}