{strip}

	<!-- card-lg top widget -->
	{if $sectionLists.$PageCardLgTopID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$PageCardLgTopID.url}/" title="{$sectionLists.$PageCardLgTopID.name}">{$sectionLists.$PageCardLgTopID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$PageCardLgTopID.$PageCardLgTopType item=blogPostItem}
				{include file="custom/front/aside/view_side_all_card_lg.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-lg middle widget -->
	{if $sectionLists.$PageCardLgMidID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$PageCardLgMidID.url}/" title="{$sectionLists.$PageCardLgMidID.name}">{$sectionLists.$PageCardLgMidID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$PageCardLgMidID.$PageCardLgMidType item=blogPostItem}
				{include file="custom/front/aside/view_side_all_card_lg.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-lg bottom widget -->
	{if $sectionLists.$PageCardLgBotID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$PageCardLgBotID.url}/" title="{$sectionLists.$PageCardLgBotID.name}">{$sectionLists.$PageCardLgBotID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$PageCardLgBotID.$PageCardLgBotType item=blogPostItem}
				{include file="custom/front/aside/view_side_all_card_lg.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

{/strip}