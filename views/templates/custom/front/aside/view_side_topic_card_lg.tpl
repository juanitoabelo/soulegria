{strip}

{*!----- blocked content -------

	<!-- card-lg top widget -->
	{if $sectionLists.$TopicCardLgTopID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$TopicCardLgTopID.url}/" title="{$sectionLists.$TopicCardLgTopID.name}">{$sectionLists.$TopicCardLgTopID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$TopicCardLgTopID.$TopicCardLgTopType item=blogPostItem}
				{include file="custom/front/aside/view_side_all_card_lg.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-lg middle widget -->
	{if $sectionLists.$TopicCardLgMidID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$TopicCardLgMidID.url}/" title="{$sectionLists.$TopicCardLgMidID.name}">{$sectionLists.$TopicCardLgMidID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$TopicCardLgMidID.$TopicCardLgMidType item=blogPostItem}
				{include file="custom/front/aside/view_side_all_card_lg.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-lg bottom widget -->
	{if $sectionLists.$TopicCardLgBotID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$TopicCardLgBotID.url}/" title="{$sectionLists.$TopicCardLgBotID.name}">{$sectionLists.$TopicCardLgBotID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$TopicCardLgBotID.$TopicCardLgBotType item=blogPostItem}
				{include file="custom/front/aside/view_side_all_card_lg.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

-------------------------------------*}

{/strip}