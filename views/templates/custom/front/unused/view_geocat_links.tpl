{strip}
<!-- GeoCat DomainKey and Title variables -->
{assign var="catDkey4" value="Sample-GeoCategory-One"}{assign var="Sample GeoCategory One" value="CAT_TITLE"}
{assign var="catDkey5" value="Sample-GeoCategory-Two"}{assign var="Sample GeoCategory Two" value="CAT_TITLE"}
{assign var="catDkey6" value="Book-Stores"}{assign var="catTitle6" value="Types of Book Stores"}
{assign var="catDkey7" value="DOMAIN_KEY"}{assign var="catTitle7" value="CAT_TITLE"}
{assign var="catDkey8" value="DOMAIN_KEY"}{assign var="catTitle8" value="CAT_TITLE"}
{assign var="catDkey9" value="DOMAIN_KEY"}{assign var="catTitle9" value="CAT_TITLE"}
{assign var="catDkey10" value="DOMAIN_KEY"}{assign var="catTitle10" value="CAT_TITLE"}

	<!-- Sidebar geocat links -->
	<div class="sidebar-content">
		<h5 class="title">
			<a href="javascript:void(0)" name="additional page topics">More resources</a>
		</h5>
		<div class="sidebar-categories border-bottom">
			<ul class="list-group list-group-flush">
				{if $catID neq 4}
				<li class="list-group-item d-flex justify-content-between align-items-center">
					<a class="hover-arrow" href="/g/{$catDkey4}/{if $region neq ''}{$regionurlpart}/{/if}" 
					name="{$catTitle4}">{$catTitle4}</a>
				</li>
				{/if}
				{if $catID neq 5}
				<li class="list-group-item d-flex justify-content-between align-items-center">
					<a class="hover-arrow" href="/g/{$catDkey5}/{if $region neq ''}{$regionurlpart}/{/if}" 
					name="{$catTitle5}">{$catTitle5}</a>
				</li>
				{/if}
				{if $catID neq 6}
				<li class="list-group-item d-flex justify-content-between align-items-center">
					<a class="hover-arrow" href="/g/{$catDkey6}/{if $region neq ''}{$regionurlpart}/{/if}" 
					name="{$catTitle6}">{$catTitle6}</a>
				</li>
				{/if}
				{if $catID neq 7}
				<li class="list-group-item d-flex justify-content-between align-items-center">
					<a class="hover-arrow" href="/g/{$catDkey7}/{if $region neq ''}{$regionurlpart}/{/if}" 
					name="{$catTitle7}">{$catTitle7}</a>
				</li>
				{/if}
				{if $catID neq 8}
				<li class="list-group-item d-flex justify-content-between align-items-center">
					<a class="hover-arrow" href="/g/{$catDkey8}/{if $region neq ''}{$regionurlpart}/{/if}" 
					name="{$catTitle8}">{$catTitle8}</a>
				</li>
				{/if}
				{if $catID neq 9}
				<li class="list-group-item d-flex justify-content-between align-items-center">
					<a class="hover-arrow" href="/g/{$catDkey9}/{if $region neq ''}{$regionurlpart}/{/if}" 
					name="{$catTitle9}">{$catTitle9}</a>
				</li>
				{/if}
				{if $catID neq 10}
				<li class="list-group-item d-flex justify-content-between align-items-center">
					<a class="hover-arrow" href="/g/{$catDkey10}/{if $region neq ''}{$regionurlpart}/{/if}" 
					name="{$catTitle10}">{$catTitle10}</a>
				</li>
				{/if}
			</ul>
		</div><!-- /.sidebar-categories -->
	</div><!-- /.sidebar-content -->
{/strip}