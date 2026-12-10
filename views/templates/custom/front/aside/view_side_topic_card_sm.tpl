{strip}

	<!-- card-sm top widget -->
	{if $sectionLists.$TopicCardSmTopID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$TopicCardSmTopID.url}/" title="{$sectionLists.$TopicCardSmTopID.name}">{$sectionLists.$TopicCardSmTopID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$TopicCardSmTopID.$TopicCardSmTopType item=blogPostItem}
				{assign var="loopID" value=$TopicCardSmTopID}
				{include file="custom/front/aside/view_side_all_card_sm.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

{*!---------- blocked content ----------

	<!-- card-sm middle widget -->
	{if $sectionLists.$TopicCardSmMidID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$TopicCardSmMidID.url}/" title="{$sectionLists.$TopicCardSmMidID.name}">{$sectionLists.$TopicCardSmMidID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$TopicCardSmMidID.$TopicCardSmMidType item=blogPostItem}
				{assign var="loopID" value=$TopicCardSmMidID}
				{include file="custom/front/aside/view_side_all_card_sm.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

	<!-- card-sm bottom widget -->
	{if $sectionLists.$TopicCardSmBotID.articleList|count gte 1}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="/Feed/{$sectionLists.$TopicCardSmBotID.url}/" title="{$sectionLists.$TopicCardSmBotID.name}">{$sectionLists.$TopicCardSmBotID.name}</a>
		</h5>
		<div class="card-deck flex-column">
			{foreach from=$sectionLists.$TopicCardSmBotID.$TopicCardSmBotType item=blogPostItem}
				{assign var="loopID" value=$TopicCardSmBotID}
				{include file="custom/front/aside/view_side_all_card_sm.tpl"}
			{/foreach}
		</div><!-- /.card-deck -->
	</div><!-- /.sidebar-content -->
	{/if}<!-- /$sectionLists|count gte 1 -->

--------------------*}

{/strip}