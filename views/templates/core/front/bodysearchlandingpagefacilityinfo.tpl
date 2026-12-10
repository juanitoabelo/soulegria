        <!-- Subtitle -->
				<div class="row facility-info">
					<div class="col-xs-12 col-sm-4 listing-subtitle clearfix">
						<div>
							{$listingDetails.SubTitle}{if $listingDetails.SubTitle != ''},&nbsp;{/if}{$listingDetails.CompanyCity}, {$listingDetails.CompanyState}
						</div>
					</div>
          <!-- Phone -->
					<div class="col-xs-12 col-sm-4 clearfix">
						<p class="tc-phone"><i class="fa fa-phone" aria-hidden="true"></i> {if $phone != ''}{$phone}{/if}</p>
					</div>
          <!-- Logo -->
					<div class="col-xs-12 col-sm-4 clearfix">
            <img class="verified" alt="{$CompanyLogoAlt}" src="{$CompanyLogo}" />
          </div>
				</div>
			</div>
		</div>
		<div class="space-90"></div>
    
		<div class="row">
			<div class="{$Columns12}">
				<div class="col-xs-12 col-sm-4 clearfix">
					<div id="facility-summary">
            <figure>
              <img src="{if $listingDetails.CompanyImage != ''}{$listingDetails.CompanyImage}{else}/img/search/profile-avatar.png{/if}" alt="{$listingDetails.ListingTitle}" class="img_object_fit_landing_profile" />
            </figure>
						<div class="mb mt">
							<a class="btn btn-primary info" href="{$THEFULLURL}LandingPage/{$listingDetails.DomainKey}/">About Me</a>
							<a class="btn btn-primary info" href="{$THEFULLURL}Articles/{$listingDetails.DomainKey}/">My Articles</a>
							<a class="btn btn-primary info" href="{$THEFULLURL}Groups/{$listingDetails.DomainKey}/">Groups</a>
							<a class="btn btn-primary info" href="{$THEFULLURL}Social/{$listingDetails.DomainKey}/">My Social Media</a>
							<a class="btn btn-primary info" href="{$THEFULLURL}Reviews/{$listingDetails.DomainKey}/">Reviews</a>
							<a class="btn btn-primary info" href="{$THEFULLURL}Locations/{$listingDetails.DomainKey}/">Add'l Locations</a>
						</div>
