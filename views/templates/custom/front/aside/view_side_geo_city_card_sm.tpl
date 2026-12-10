{strip}

	<!-- card-sm top widget -->
	{if $sectionLists.$GeoCityCardSmTopID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoCityCardSmTopID.url}/" title="{$sectionLists.$GeoCityCardSmTopID.name}">{$sectionLists.$GeoCityCardSmTopID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$GeoCityCardSmTopID.$GeoCityCardSmTopType item=blogPostItem}
				{assign var="loopID" value=$GeoCityCardSmTopID}
				{include file="custom/front/aside/view_side_all_card_sm.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-sm middle widget -->
	{if $sectionLists.$GeoCityCardSmMidID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoCityCardSmMidID.url}/" title="{$sectionLists.$GeoCityCardSmMidID.name}">{$sectionLists.$GeoCityCardSmMidID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$GeoCityCardSmMidID.$GeoCityCardSmMidType item=blogPostItem}
				{assign var="loopID" value=$GeoCityCardSmMidID}
				{include file="custom/front/aside/view_side_all_card_sm.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-sm bottom widget -->
	{if $sectionLists.$GeoCityCardSmBotID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoCityCardSmBotID.url}/" title="{$sectionLists.$GeoCityCardSmBotID.name}">{$sectionLists.$GeoCityCardSmBotID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$GeoCityCardSmBotID.$GeoCityCardSmBotType item=blogPostItem}
				{assign var="loopID" value=$GeoCityCardSmBotID}
				{include file="custom/front/aside/view_side_all_card_sm.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

{/strip}