{strip}

	<!-- card-lg top widget -->
	{if $sectionLists.$SubtopicCardLgTopID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$SubtopicCardLgTopID.url}/" title="{$sectionLists.$SubtopicCardLgTopID.name}">{$sectionLists.$SubtopicCardLgTopID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$SubtopicCardLgTopID.$SubtopicCardLgTopType item=blogPostItem}
			{if $postItemTitle neq $currentName}
				{include file="custom/front/aside/view_side_all_card_lg.tpl"}
			{/if}<!-- /neq $currentName -->
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-lg middle widget -->
	{if $sectionLists.$SubtopicCardLgMidID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$SubtopicCardLgMidID.url}/" title="{$sectionLists.$SubtopicCardLgMidID.name}">{$sectionLists.$SubtopicCardLgMidID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$SubtopicCardLgMidID.$SubtopicCardLgMidType item=blogPostItem}
			{if $postItemTitle neq $currentName}
				{include file="custom/front/aside/view_side_all_card_lg.tpl"}
			{/if}<!-- /neq $currentName -->
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-lg bottom widget -->
	{if $sectionLists.$SubtopicCardLgBotID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$SubtopicCardLgBotID.url}/" title="{$sectionLists.$SubtopicCardLgBotID.name}">{$sectionLists.$SubtopicCardLgBotID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$SubtopicCardLgBotID.$SubtopicCardLgBotType item=blogPostItem}
			{if $postItemTitle neq $currentName}
				{include file="custom/front/aside/view_side_all_card_lg.tpl"}
			{/if}<!-- /neq $currentName -->
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

{/strip}