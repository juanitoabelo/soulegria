{strip}

	<!-- card-sm top widget -->
	{if $sectionLists.$PageCardSmTopID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$PageCardSmTopID.url}/" title="{$sectionLists.$PageCardSmTopID.name}">{$sectionLists.$PageCardSmTopID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$PageCardSmTopID.$PageCardSmTopType item=blogPostItem}
				{assign var="loopID" value=$PageCardSmTopID}
				{include file="custom/front/aside/view_side_all_card_sm.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-sm middle widget -->
	{if $sectionLists.$PageCardSmMidID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$PageCardSmMidID.url}/" title="{$sectionLists.$PageCardSmMidID.name}">{$sectionLists.$PageCardSmMidID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$PageCardSmMidID.$PageCardSmMidType item=blogPostItem}
				{assign var="loopID" value=$PageCardSmMidID}
				{include file="custom/front/aside/view_side_all_card_sm.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-sm bottom widget -->
	{if $sectionLists.$PageCardSmBotID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$PageCardSmBotID.url}/" title="{$sectionLists.$PageCardSmBotID.name}">{$sectionLists.$PageCardSmBotID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$PageCardSmBotID.$PageCardSmBotType item=blogPostItem}
				{assign var="loopID" value=$PageCardSmBotID}
				{include file="custom/front/aside/view_side_all_card_sm.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

{/strip}