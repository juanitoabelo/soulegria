{strip}

	<!-- card-sm top widget -->
	{if $sectionLists.$GeoStateCardSmTopID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoStateCardSmTopID.url}/" title="{$sectionLists.$GeoStateCardSmTopID.name}">{$sectionLists.$GeoStateCardSmTopID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$GeoStateCardSmTopID.$GeoStateCardSmTopType item=blogPostItem}
				{assign var="loopID" value=$GeoStateCardSmTopID}
				{include file="custom/front/aside/view_side_all_card_sm.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-sm middle widget -->
	{if $sectionLists.$GeoStateCardSmMidID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoStateCardSmMidID.url}/" title="{$sectionLists.$GeoStateCardSmMidID.name}">{$sectionLists.$GeoStateCardSmMidID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$GeoStateCardSmMidID.$GeoStateCardSmMidType item=blogPostItem}
				{assign var="loopID" value=$GeoStateCardSmMidID}
				{include file="custom/front/aside/view_side_all_card_sm.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-sm bottom widget -->
	{if $sectionLists.$GeoStateCardSmBotID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoStateCardSmBotID.url}/" title="{$sectionLists.$GeoStateCardSmBotID.name}">{$sectionLists.$GeoStateCardSmBotID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$GeoStateCardSmBotID.$GeoStateCardSmBotType item=blogPostItem}
				{assign var="loopID" value=$GeoStateCardSmBotID}
				{include file="custom/front/aside/view_side_all_card_sm.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

{/strip}