{strip}
{literal}
<style type="text/css">
.sidebar-categories .list-group-item,
.sidebar-categories .badge{-webkit-transition:all .3s linear;-o-transition:all .3s linear;transition:all .3s linear}
.sidebar-content .sidebar-categories .list-group-item{padding:0 0.8rem}
.sidebar-content .sidebar-categories .list-group-item a{padding:1.2rem 0}
.sidebar-content .sidebar-categories .list-group-item a,
.sidebar-content .sidebar-categories .list-group-item a:hover{text-transform:none;color:var(--text)}
.sidebar-content .sidebar-categories .list-group-item .hover-arrow::after{top:0.1rem}
.sidebar-content .sidebar-categories .list-group-item:hover{background-color:var(--light)}
@media (min-width:576px) and (max-width:767.98px) {
.sidebar-content .sidebar-categories .list-group-item{padding:1.2rem 2.5rem}
}
@media (min-width:768px) and (max-width:991.98px) {
.sidebar-content .sidebar-categories .list-group-item{padding:1.2rem 3rem}
}
</style>
{/literal}

	<!-- Sidebar article feeds -->
	<div class="sidebar-content">
		<h5 class="title">
			<a href="javascript:void(0)" name="Blog post categories">Blog categories</a>
		</h5>
		<div class="sidebar-categories border-bottom">
			<ul class="list-group list-group-flush">
				{foreach from=$sectionLists|@array_slice:0:8 item=feedSubnav}
				{assign var="feedID" value=$feedSubnav.id}{assign var="feedName" value=$feedSubnav.name}
				{assign var="domainKey" value=$feedSubnav.url}
					{if ($feedID neq 3) and $sectionLists.$feedID.articleListRecentFive|count gte 1}
					<li class="list-group-item d-flex justify-content-between align-items-center">
						<a class="hover-arrow" href="/Feed/{$domainKey}/" name="{$feedName}">{$feedName}</a>
						<span class="badge badge-gray badge-pill">
							{if $sectionLists.$feedID.articleListRecentFive|count gte 5}6+{else}{$sectionLists.$feedID.articleListRecentFive|count}{/if}
						</span>
					</li>
					{/if}
				{/foreach}
			</ul>
		</div><!-- /.sidebar-categories -->
	</div><!-- /.sidebar-content -->
{/strip}