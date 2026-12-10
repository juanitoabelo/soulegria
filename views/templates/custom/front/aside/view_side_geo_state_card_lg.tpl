{strip}

	<!-- card-lg top widget -->
	{if $sectionLists.$GeoStateCardLgTopID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoStateCardLgTopID.url}/" title="{$sectionLists.$GeoStateCardLgTopID.name}">{$sectionLists.$GeoStateCardLgTopID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$GeoStateCardLgTopID.$GeoStateCardLgTopType item=blogPostItem}
				{include file="custom/front/aside/view_side_all_card_lg.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-lg middle widget -->
	{if $sectionLists.$GeoStateCardLgMidID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoStateCardLgMidID.url}/" title="{$sectionLists.$GeoStateCardLgMidID.name}">{$sectionLists.$GeoStateCardLgMidID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$GeoStateCardLgMidID.$GeoStateCardLgMidType item=blogPostItem}
				{include file="custom/front/aside/view_side_all_card_lg.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-lg bottom widget -->
	{if $sectionLists.$GeoStateCardLgBotID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoStateCardLgBotID.url}/" title="{$sectionLists.$GeoStateCardLgBotID.name}">{$sectionLists.$GeoStateCardLgBotID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$GeoStateCardLgBotID.$GeoStateCardLgBotType item=blogPostItem}
				{include file="custom/front/aside/view_side_all_card_lg.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

{/strip}