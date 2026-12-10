{strip}

	<!-- card-sm top widget -->
	{if $sectionLists.$ArticleCardSmTopID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$ArticleCardSmTopID.url}/" title="{$sectionLists.$ArticleCardSmTopID.name}">{$sectionLists.$ArticleCardSmTopID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$ArticleCardSmTopID.$ArticleCardSmTopType item=blogPostItem}
				{assign var="loopID" value=$ArticleCardSmTopID}
				{if $postItemTitle neq $currentName}
					{include file="custom/front/aside/view_side_all_card_sm.tpl"}
				{/if}<!-- /neq $currentName -->
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-sm middle widget -->
	{if $sectionLists.$ArticleCardSmMidID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$ArticleCardSmMidID.url}/" title="{$sectionLists.$ArticleCardSmMidID.name}">{$sectionLists.$ArticleCardSmMidID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$ArticleCardSmMidID.$ArticleCardSmMidType item=blogPostItem}
				{assign var="loopID" value=$ArticleCardSmMidID}
				{if $postItemTitle neq $currentName}
					{include file="custom/front/aside/view_side_all_card_sm.tpl"}
				{/if}<!-- /neq $currentName -->
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-sm bottom widget -->
	{if $sectionLists.$ArticleCardSmBotID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$ArticleCardSmBotID.url}/" title="{$sectionLists.$ArticleCardSmBotID.name}">{$sectionLists.$ArticleCardSmBotID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$ArticleCardSmBotID.$ArticleCardSmBotType item=blogPostItem}
				{assign var="loopID" value=$ArticleCardSmBotID}
				{if $postItemTitle neq $currentName}
					{include file="custom/front/aside/view_side_all_card_sm.tpl"}
				{/if}<!-- /neq $currentName -->
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

{/strip}