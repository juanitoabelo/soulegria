{literal}
<style type="text/css">
.sidebar-content .card.card-lg{margin-bottom:1.5rem}
@media (min-width:768px) and (max-width:991.98px) {
.sidebar-content .date{left:-.1rem;bottom:-.1rem}
.sidebar-content .card.card-lg .card-title{font-size:calc(var(--heading_font_size) - 14px)}
.sidebar-content .card.card-lg .card-text{font-size:calc(var(--body_font_size) - 2px)}
}
@media (min-width:992px) {
.sidebar-content .card.card-lg .card-title{font-size:calc(var(--heading_font_size) - 13px)}
.sidebar-content .card.card-lg .card-text{font-size:calc(var(--body_font_size) - 1px)}
}
.sidebar-content .sidebar-cta .card{background-color:var(--light)}
.sidebar-content .sidebar-cta .social:not(:hover) .btn{border-color:var(--light)}
.sidebar-content .sidebar-cta .social>.btn:nth-child(6){display:none}
@media (min-width:992px) {
.sidebar-content .sidebar-cta .social .btn{padding:1rem 1.2rem}
.sidebar-content .sidebar-cta .social .btn[class*="facebook"]:hover{border-color:var(--facebook)}
.sidebar-content .sidebar-cta .social .btn[class*="twitter"]:hover{border-color:var(--twitter)}
.sidebar-content .sidebar-cta .social .btn[class*="instagram"]:hover{border-color:var(--gray_t6)}
.sidebar-content .sidebar-cta .social .btn[class*="youtube"]:hover{border-color:var(--youtube)}
.sidebar-content .sidebar-cta .social .btn[class*="pinterest"]:hover{border-color:var(--pinterest)}
.sidebar-content .sidebar-cta .social .btn[class*="linkedin"]:hover{border-color:var(--linkedin)}
.sidebar-content .sidebar-cta .social .btn:hover i{color:var(--white)}
}
</style>
{/literal}

	<!-- Sidebar cta widget -->
	<div class="sidebar-content">
		<div class="sidebar-cta">
			<div class="flex-column">
				{foreach from=$sectionLists.3.articleList|@array_slice:0:1 item=ctaWidget}
				{if $ctaWidget.SearchListingID eq 1}
				<div class="card card-lg">
					<div class="row gutters-0">
						<div class="col-12 col-md-6 col-lg-12">
							<a class="position-relative d-block" href="{$ctaWidget.ListingURL}" name="{$ctaWidget.ListingTitle}">
								<img class="lazyload cover cover-p-ct card-img-top h-350px h-lg-275px" src="/img/1px.png" data-src="{$ctaWidget.FeedImage|default:{$ImgPlaceholder}}" alt="{$ctaWidget.ListingTitle}" />
							</a>
						</div><!-- /.col -->
						<div class="col-12 col-md-6 col-lg-12">
							<div class="card-body pb-30 pb-md-10 pb-lg-30 text-center">
								{if $ctaWidget.Summary neq ''}
								<p class="card-text mb-10 italic font-body-3 font-body-md-1">{$ctaWidget.Summary|strip|truncate:92}</p>
								{/if}
								{if $ctaWidget.Misc1 neq ''}
								<p class="card-text mb-10 font-heading font-body-1 font-body-md-0">{$ctaWidget.Misc1|strip|truncate:62}</p>
								{/if}
								{if $ctaWidget.Misc2 neq ''}
								<p class="card-text mb-10 font-heading font-body-1 font-body-md-0">{$ctaWidget.Misc2|strip|truncate:62}</p>
								{/if}
								<p class="card-text mt-30 mb-0 mt-md-0 mt-lg-30">
									<a class="btn btn-primary font-body--1 font-body-md--2" name="{$ctaWidget.ListingTitle}" href="{if $ctaWidget.FreePhone eq 1}
										tel:{$ctaWidget.CompanyPhone|default:{$CompanyPhoneLink}}{else}{$ctaWidget.ListingURL}{/if}">
										{$ctaWidget.ListingContent}
									</a>
								</p>
								{if $ctaWidget.FreePhone eq 0}
								<p class="card-text mt-15 mb-0">
									Or call us at <a href="tel:{$ctaWidget.CompanyPhone|default:{$CompanyPhoneLink}}" name="Phone call link"> {$ctaWidget.CompanyPhone|default:{$CompanyPhone}}</a>
								</p>
								{/if}

								<!-- social icons -->
								{if ($ctaWidget.FBURL neq '') or $ctaWidget.TWURL neq '' or $ctaWidget.IGURL neq '' or $ctaWidget.YTURL neq '' or $ctaWidget.PinterestURL neq '' or $ctaWidget.LIURL neq ''}
								<div class="btn-group social mt-10" aria-label="social media icons" role="group">
									{if $ctaWidget.FBURL neq ''}
									<a class="btn bg-facebook-hover" href="{$ctaWidget.FBURL}" name="facebook link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook"></i></a>
									{/if}
									{if $ctaWidget.TWURL neq ''}
									<a class="btn bg-twitter-hover" href="{$ctaWidget.TWURL}" name="twitter link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter"></i></a>
									{/if}
									{if $ctaWidget.IGURL neq ''}
									<a class="btn bg-instagram-gradient-hover" href="{$ctaWidget.IGURL}" name="instagram link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a>
									{/if}
									{if $ctaWidget.YTURL neq ''}
									<a class="btn bg-youtube-hover" href="{$ctaWidget.YTURL}" name="youtube link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-youtube"></i></a>
									{/if}
									{if $ctaWidget.PinterestURL neq ''}
									<a class="btn bg-pinterest-hover" href="{$ctaWidget.PinterestURL}" name="pinterest link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-pinterest"></i></a>
									{/if}
									{if $ctaWidget.LIURL neq ''}
									<a class="btn bg-linkedin-hover" href="{$ctaWidget.LIURL}" name="linkedin link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a>
									{/if}
								</div><!-- /.btn-group.social -->
								{/if}

							</div><!-- /.card-body -->
						</div><!-- /.col -->
					</div><!-- /.row -->
				</div><!-- /.card.card-lg -->
				{/if}
				{/foreach}
			</div><!-- /.card-deck -->
		</div><!-- /.sidebar-cta -->
	</div><!-- /.sidebar-content -->