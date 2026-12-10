{strip}
{literal}
<style type="text/css">
.sidebar-content .twitter-timeline{width:100%!important}
@media (min-width:576px) and (max-width:767.98px) {
.sidebar-content .twitter-timeline{padding-right:3rem!important;padding-left:3rem!important}
}
@media (min-width:768px) and (max-width:991.98px) {
.sidebar-content .twitter-timeline{padding-right:6rem!important;padding-left:6rem!important}
}
</style>
{/literal}

	<!-- Sidebar twitter feed -->
	{if $SocMedTwitterFull neq ''}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="{$SocMedTwitterFull}" title="Tweets by {$SocMedTwitterFull|regex_replace:'/htt\w+\:\/\/twitter\.com\//':''}" rel="noopener noreferrer" target="_blank">@{$SocMedTwitterFull|regex_replace:'/htt\w+\:\/\/twitter\.com\//':''}</a>
		</h5>
		<!-- Twitter timeline feed -->
		<div class="border">
			<a class="twitter-timeline" data-width="" data-height="600" data-theme="light" data-link-color="#00aced" data-lang="en"
			href="https://twitter.com/{$SocMedTwitterFull|regex_replace:'/htt\w+\:\/\/twitter\.com\//':''}?ref_src=twsrc%5Etfw">
			Tweets by {$SocMedTwitterFull|regex_replace:'/htt\w+\:\/\/twitter\.com\//':''}</a>
		</div><!-- /.border -->
	</div><!-- /.sidebar-content -->
	<script type="text/javascript" src="https://platform.twitter.com/widgets.js" async charset="utf-8"></script>
	{/if}
{/strip}