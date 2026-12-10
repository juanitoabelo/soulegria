{strip}

	<!-- card-lg top widget -->
	{if $sectionLists.$GeoCityCardLgTopID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoCityCardLgTopID.url}/" title="{$sectionLists.$GeoCityCardLgTopID.name}">{$sectionLists.$GeoCityCardLgTopID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$GeoCityCardLgTopID.$GeoCityCardLgTopType item=blogPostItem}
				{include file="custom/front/aside/view_side_all_card_lg.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-lg middle widget -->
	{if $sectionLists.$GeoCityCardLgMidID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoCityCardLgMidID.url}/" title="{$sectionLists.$GeoCityCardLgMidID.name}">{$sectionLists.$GeoCityCardLgMidID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$GeoCityCardLgMidID.$GeoCityCardLgMidType item=blogPostItem}
				{include file="custom/front/aside/view_side_all_card_lg.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-lg bottom widget -->
	{if $sectionLists.$GeoCityCardLgBotID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$GeoCityCardLgBotID.url}/" title="{$sectionLists.$GeoCityCardLgBotID.name}">{$sectionLists.$GeoCityCardLgBotID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$GeoCityCardLgBotID.$GeoCityCardLgBotType item=blogPostItem}
				{include file="custom/front/aside/view_side_all_card_lg.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

{/strip}