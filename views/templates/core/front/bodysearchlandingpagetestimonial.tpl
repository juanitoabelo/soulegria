{include file="/custom/front/headerlisting.tpl"}
<div class="mh-el page-sidebar">
	<div class="container pdt50 pdb50">
		<div class="row">
			<div class="col-sm-12">
				<h1 class="title">{$listingDetails.ListingTitle} Reviews</h1>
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
							<a class="btn btn-primary info" href="{$THEFULLURL}Social/{$listingDetails.DomainKey}/">My Social Media</a>
							<a class="btn btn-primary info active" href="{$THEFULLURL}Reviews/{$listingDetails.DomainKey}/">Reviews</a>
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
					<h3 class="insurance">Reviews</h3>
					{if $countTest == 0}
					<div class="col-sm-12 review">Be the first to leave a review for {$listingDetails.ListingTitle}!</div>
					{else}
					{foreach from=$testList item=myTest}
					{if $myTest.IsRejected == 0}
					<div class="col-sm-12 review">
						<div style="margin-bottom: 20px;" class="col-sm-3">
							<h3 class="profile fntsz17 mgt2">{$myTest.TestimonialSubject}:</h3>
              {if $myTest.Stars == 1}
							<i class="fa fa-star"></i>
              {/if}
              {if $myTest.Stars == 2}
							<i class="fa fa-star"></i>
              <i class="fa fa-star"></i>
              {/if}
              {if $myTest.Stars == 3}
							<i class="fa fa-star"></i>
              <i class="fa fa-star"></i>
              <i class="fa fa-star"></i>
              {/if}
              {if $myTest.Stars == 4}
							<i class="fa fa-star"></i>
              <i class="fa fa-star"></i>
              <i class="fa fa-star"></i>
              <i class="fa fa-star"></i>
              {/if}
              {if $myTest.Stars == 5}
							<i class="fa fa-star"></i>
              <i class="fa fa-star"></i>
              <i class="fa fa-star"></i>
              <i class="fa fa-star"></i>
              <i class="fa fa-star"></i>
							{/if}
							{if $myTest.Stars == 0}
              {/if}
						</div>
						<div class="col-sm-9">
							<p>{$myTest.TestimonialText}</p>
						</div>
					</div>
					{/if}
					{/foreach}
					{/if}
				</div>
			</div>
		</div>
		{literal}
		<style>
			.rating > span.active:before,
			.rating > span.active ~ span:before {
			content: "\2605";
			position: absolute;
			}
		</style>
		{/literal}
		<div class="col-sm-12 review">
			<div class="col-xs-12 col-sm-4">
				<h3 class="fntsz32">Leave Your Review</h3>
				<div class="rating">
					<span id='ratestar5' onclick="jQuery('#StarsSet').val('5');jQuery('#ratestar5').addClass('active');jQuery('#ratestar4').removeClass('active');jQuery('#ratestar3').removeClass('active');jQuery('#ratestar2').removeClass('active');jQuery('#ratestar1').removeClass('active');return false;">☆</span>
          <span id='ratestar4' onclick="jQuery('#StarsSet').val('4');jQuery('#ratestar5').removeClass('active');jQuery('#ratestar4').addClass('active');jQuery('#ratestar3').removeClass('active');jQuery('#ratestar2').removeClass('active');jQuery('#ratestar1').removeClass('active');return false;">☆</span>
          <span id='ratestar3' onclick="jQuery('#StarsSet').val('3');jQuery('#ratestar5').removeClass('active');jQuery('#ratestar4').removeClass('active');jQuery('#ratestar3').addClass('active');jQuery('#ratestar2').removeClass('active');jQuery('#ratestar1').removeClass('active');return false;">☆</span>
          <span id='ratestar2' onclick="jQuery('#StarsSet').val('2');jQuery('#ratestar5').removeClass('active');jQuery('#ratestar4').removeClass('active');jQuery('#ratestar3').removeClass('active');jQuery('#ratestar2').addClass('active');jQuery('#ratestar1').removeClass('active');return false;">☆</span>
          <span id='ratestar1' onclick="jQuery('#StarsSet').val('1');jQuery('#ratestar5').removeClass('active');jQuery('#ratestar4').removeClass('active');jQuery('#ratestar3').removeClass('active');jQuery('#ratestar2').removeClass('active');jQuery('#ratestar1').addClass('active');return false;">☆</span>
				</div>
			</div>
			<div class="col-xs-12 col-sm-8">
				<form action="/api/newtestimonial/" method="post" name="prof_register" enctype="multipart/form-data" autocomplete="on">
					<input type="hidden" id="StarsSet" name="Stars" value="0" />
					<input type="hidden" name="SearchListingID" value="{$listingDetails.SearchListingID}" />
					<input type="hidden" name="ReturnURL" value="{$THEFULLURL}Reviews/{$listingDetails.DomainKey}/" />
					<div class="form-group">
						<input type="text" name="Subject" placeholder="Name" class="form-control" />
					</div>
					<div class="form-group">
						<textarea placeholder="Review" name="Testimonial" class="form-control"></textarea>
					</div>
					<div class="col-xs-12 col-sm-9 privacy">This communication is 100% private and protected. <br />Your information will not be shared with anyone. <i class="fa fa-lock"></i> </div>
					<div class="form-group col-xs-12 col-sm-3">
						<input type="submit" value="Submit Review" class="btn btn-primary" />
					</div>
				</form>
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