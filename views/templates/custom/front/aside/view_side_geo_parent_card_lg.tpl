{strip}

	<!-- card-lg top widget -->
	{if $sectionLists.$GeoParentCardLgTopID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoParentCardLgTopID.url}/" title="{$sectionLists.$GeoParentCardLgTopID.name}">{$sectionLists.$GeoParentCardLgTopID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$GeoParentCardLgTopID.$GeoParentCardLgTopType item=blogPostItem}
				{include file="custom/front/aside/view_side_all_card_lg.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-lg middle widget -->
	{if $sectionLists.$GeoParentCardLgMidID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoParentCardLgMidID.url}/" title="{$sectionLists.$GeoParentCardLgMidID.name}">{$sectionLists.$GeoParentCardLgMidID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$GeoParentCardLgMidID.$GeoParentCardLgMidType item=blogPostItem}
				{include file="custom/front/aside/view_side_all_card_lg.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-lg bottom widget -->
	{if $sectionLists.$GeoParentCardLgBotID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoParentCardLgBotID.url}/" title="{$sectionLists.$GeoParentCardLgBotID.name}">{$sectionLists.$GeoParentCardLgBotID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$GeoParentCardLgBotID.$GeoParentCardLgBotType item=blogPostItem}
				{include file="custom/front/aside/view_side_all_card_lg.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

{/strip}