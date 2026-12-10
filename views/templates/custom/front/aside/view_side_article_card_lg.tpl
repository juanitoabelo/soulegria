{strip}

	<!-- card-lg top widget -->
	{if $sectionLists.$ArticleCardLgTopID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$ArticleCardLgTopID.url}/" title="{$sectionLists.$ArticleCardLgTopID.name}">{$sectionLists.$ArticleCardLgTopID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$ArticleCardLgTopID.$ArticleCardLgTopType item=blogPostItem}
				{if $postItemTitle neq $currentName}
					{include file="custom/front/aside/view_side_all_card_lg.tpl"}
				{/if}<!-- /neq $currentName -->
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-lg middle widget -->
	{if $sectionLists.$ArticleCardLgMidID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$ArticleCardLgMidID.url}/" title="{$sectionLists.$ArticleCardLgMidID.name}">{$sectionLists.$ArticleCardLgMidID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$ArticleCardLgMidID.$ArticleCardLgMidType item=blogPostItem}
				{if $postItemTitle neq $currentName}
					{include file="custom/front/aside/view_side_all_card_lg.tpl"}
				{/if}<!-- /neq $currentName -->
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-lg bottom widget -->
	{if $sectionLists.$ArticleCardLgBotID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$ArticleCardLgBotID.url}/" title="{$sectionLists.$ArticleCardLgBotID.name}">{$sectionLists.$ArticleCardLgBotID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$ArticleCardLgBotID.$ArticleCardLgBotType item=blogPostItem}
				{if $postItemTitle neq $currentName}
					{include file="custom/front/aside/view_side_all_card_lg.tpl"}
				{/if}<!-- /neq $currentName -->
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

{/strip}