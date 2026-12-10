{include file="/custom/front/headerlisting.tpl"}

<div class="mh-el page-sidebar">
	<div class="container pdt50 pdb50">
		<div class="row">
			<div class="col-sm-12">
				<h1 class="title">{$listingDetails.ListingTitle} Social Media</h1>
				<div class="row facility-info">
					<div class="col-xs-12 col-sm-6 listing-subtitle">
						<div>
							{$listingDetails.SubTitle}{if $listingDetails.SubTitle != ''},&nbsp;{/if}{$listingDetails.CompanyCity}, {$listingDetails.CompanyState}
						</div>
					</div>
					<div class="col-xs-6 col-sm-3">
						<p class="tc-phone"><i class="fa fa-phone" aria-hidden="true"></i> {if $phone != ''}{$phone}{/if}</p>
					</div>
					<div class="col-xs-6 col-sm-3"><img class="verified" alt="{$CompanyLogoAlt}" src="{$CompanyLogo}" /></div>
				</div>
			</div>
		</div>
		<div class="space-90"></div>
		<div class="row">
			<div class="col-sm-12">
				<div class="col-sm-4">
					<div id="facility-summary">
						{if $listingDetails.CompanyImage != ''}
            <figure>
              <img src="{$listingDetails.CompanyImage}" alt="{$listingDetails.ListingTitle}" class="img_object_fit_landing_profile"/>
            </figure>
						{else}
						<div><img src="/img/search/profile-avatar.png" alt="{$listingDetails.ListingTitle} avatar image" class="img_object_fit_landing_profile"/></div>
						{/if}
						<div class="mb mt">
							<a class="btn btn-primary info" href="{$THEFULLURL}LandingPage/{$listingDetails.DomainKey}/">About Me</a>
							<a class="btn btn-primary info" href="{$THEFULLURL}Articles/{$listingDetails.DomainKey}/">My Articles</a>
							{*<a class="btn btn-primary info" href="{$THEFULLURL}Groups/{$listingDetails.DomainKey}/">Groups</a>*}
							<a class="btn btn-primary info active" href="{$THEFULLURL}Social/{$listingDetails.DomainKey}/">My Social Media</a>
							<a class="btn btn-primary info" href="{$THEFULLURL}Reviews/{$listingDetails.DomainKey}/">Reviews</a>
							<a class="btn btn-primary info" href="{$THEFULLURL}Locations/{$listingDetails.DomainKey}/">Add'l Locations</a>
						</div>
						<div class="mb mt">
							<!-- AddThis Button BEGIN -->
							<a class="btn btn-info info addthis_button" href="https://www.addthis.com/bookmark.php?v=300&amp;pubid=xa-51416432529359d9">Share This Page</a>
							<script type="text/javascript" src="//s7.addthis.com/js/300/addthis_widget.js#pubid=xa-51416432529359d9"></script>
							<!-- AddThis Button END -->
							{if $listingDetails.CompanyURL != ''}<a class="btn btn-info info" href="{$listingDetails.CompanyURL}">Visit My Website</a>{/if}
						</div>
					</div>
				</div>
        
				<div class="col-sm-8">
					<div class="col-sm-12">
						<h3 class="insurance">My Social Media</h3>
						<div class="lp_main_div">
							<div style="position:relative;top:40px;">
								<p data-plugin="cr-tracking-ext" class="meta clearfix">
									<a href="{if $listingDetails.FBURL != ''}{$listingDetails.FBURL}{else}http://www.facebook.com{/if}" target="_blank"><i class="social-icon sicon-facebook"></i></a>
									<a href="{if $listingDetails.TWURL != ''}{$listingDetails.TWURL}{else}http://www.twitter.com{/if}" target="_blank"><i class="social-icon sicon-twitter"></i></a>
									<a href="{if $listingDetails.GPURL != ''}{$listingDetails.GPURL}{else}http://plus.google.com{/if}" target="_blank"><i class="social-icon sicon-gplus"></i></a>
									<a href="{if $listingDetails.YTURL != ''}{$listingDetails.YTURL}{else}http://www.youtube.com{/if}" target="_blank"><i class="social-icon sicon-play"></i></a>
									{*<a href="https://www.instagram.com/" target="_blank"><i class="social-icon icon-instagrem"></i></a>*}
									<a href="{if $listingDetails.LIURL != ''}{$listingDetails.LIURL}{else}http://www.linkedin.com{/if}" target="_blank"><i class="social-icon sicon-linkedin"></i></a>
								</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
    
    <!--**REQUIRED FOR RED FROG CDP FUNCTIONALITY**
    **Auto Structured Data Markup**-->
    <div style="display:none">
      {$ScriptSchemaLandingPrem}
    </div><!--/structured data markup-->
	</div>
</div>
</div>

{include file="/custom/front/footerlisting.tpl"}