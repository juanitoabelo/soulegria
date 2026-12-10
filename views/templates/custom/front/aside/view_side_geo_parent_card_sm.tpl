{strip}

	<!-- card-sm top widget -->
	{if $sectionLists.$GeoParentCardSmTopID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoParentCardSmTopID.url}/" title="{$sectionLists.$GeoParentCardSmTopID.name}">{$sectionLists.$GeoParentCardSmTopID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$GeoParentCardSmTopID.$GeoParentCardSmTopType item=blogPostItem}
				{assign var="loopID" value=$GeoParentCardSmTopID}
				{include file="custom/front/aside/view_side_all_card_sm.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-sm middle widget -->
	{if $sectionLists.$GeoParentCardSmMidID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoParentCardSmMidID.url}/" title="{$sectionLists.$GeoParentCardSmMidID.name}">{$sectionLists.$GeoParentCardSmMidID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$GeoParentCardSmMidID.$GeoParentCardSmMidType item=blogPostItem}
				{assign var="loopID" value=$GeoParentCardSmMidID}
				{include file="custom/front/aside/view_side_all_card_sm.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-sm bottom widget -->
	{if $sectionLists.$GeoParentCardSmBotID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoParentCardSmBotID.url}/" title="{$sectionLists.$GeoParentCardSmBotID.name}">{$sectionLists.$GeoParentCardSmBotID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$GeoParentCardSmBotID.$GeoParentCardSmBotType item=blogPostItem}
				{assign var="loopID" value=$GeoParentCardSmBotID}
				{include file="custom/front/aside/view_side_all_card_sm.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

{/strip}