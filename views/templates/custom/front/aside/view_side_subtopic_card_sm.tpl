{strip}

	<!-- card-sm top widget -->
	{if $sectionLists.$SubtopicCardSmTopID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$SubtopicCardSmTopID.url}/" title="{$sectionLists.$SubtopicCardSmTopID.name}">{$sectionLists.$SubtopicCardSmTopID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$SubtopicCardSmTopID.$SubtopicCardSmTopType item=blogPostItem}
				{assign var="loopID" value=$SubtopicCardSmTopID}
				{if $postItemTitle neq $currentName}
					{include file="custom/front/aside/view_side_all_card_sm.tpl"}
				{/if}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-sm middle widget -->
	{if $sectionLists.$SubtopicCardSmMidID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$SubtopicCardSmMidID.url}/" title="{$sectionLists.$SubtopicCardSmMidID.name}">{$sectionLists.$SubtopicCardSmMidID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$SubtopicCardSmMidID.$SubtopicCardSmMidType item=blogPostItem}
				{assign var="loopID" value=$SubtopicCardSmMidID}
				{if $postItemTitle neq $currentName}
					{include file="custom/front/aside/view_side_all_card_sm.tpl"}
				{/if}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-sm bottom widget -->
	{if $sectionLists.$SubtopicCardSmBotID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$SubtopicCardSmBotID.url}/" title="{$sectionLists.$SubtopicCardSmBotID.name}">{$sectionLists.$SubtopicCardSmBotID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$SubtopicCardSmBotID.$SubtopicCardSmBotType item=blogPostItem}
				{assign var="loopID" value=$SubtopicCardSmBotID}
				{if $postItemTitle neq $currentName}
					{include file="custom/front/aside/view_side_all_card_sm.tpl"}
				{/if}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

{/strip}