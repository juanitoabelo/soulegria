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

	<!-- sidebar twitter feed -->
	{if $authorDetails.TwitterURL neq ''}
	<div class="sidebar-content">
		<h5 class="title">
			<a href="{$authorDetails.TwitterURL}" title="Tweets by {$authorDetails.TwitterURL|regex_replace:'/htt\w+\:\/\/twitter\.com\//':''}" rel="noopener noreferrer" target="_blank">@{$authorDetails.TwitterURL|regex_replace:'/htt\w+\:\/\/twitter\.com\//':''}</a>
		</h5>
		<!-- Twitter timeline feed -->
		<div class="border">
			<a class="twitter-timeline" data-width="" data-height="400" data-theme="light" data-link-color="#00aced" data-lang="en"
			href="https://twitter.com/{$authorDetails.TwitterURL|regex_replace:'/htt\w+\:\/\/twitter\.com\//':''}?ref_src=twsrc%5Etfw">
			Tweets by {$authorDetails.TwitterURL|regex_replace:'/htt\w+\:\/\/twitter\.com\//':''}</a>
		</div><!-- /.border -->
	</div><!-- /.sidebar-content -->
	<!-- twitter feed script -->
	<script type="text/javascript" src="https://platform.twitter.com/widgets.js" async charset="utf-8"></script>
	{/if}
{/strip}