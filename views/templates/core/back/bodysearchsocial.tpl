{include file="/core/back/backheader.tpl"}
	{strip}
	
	<div class="row" style='margin-bottom:0px;padding-left:35px;'>
		<div class="col-md-12">
			<h3 id='mn-subhd-h3'>
				{if $subPage == 'links'}
					Social Networking Links
				{elseif $subPage == 'facebook'}
					Click Post to Update Facebook Status
				{elseif $subPage == 'twitter'}
					Send Tweet
				{elseif $subPage == 'youtube'}
					Upload to Youtube
				{else}
					Social Networking
				{/if}
			</h3>
		</div>
		<div class="col-md-11" style='font-size:13px;'>
		You're too busy and social media is complicated. Therapy Insider allows you to consolidate and publish to all of your social media from one place in a way that will allow you to get out in front of the people who need you.
		</div>
	</div>
	
	
	<div id="outer_2" style='padding:35px;'>
	
	
		{literal}
				
				
		<script style='text/javascript'>
		//fbinit
		var appId = {/literal}'{$facebookKeys.appId}'{literal};
		var channelUrl = {/literal}'{$facebookKeys.channelUrl}'{literal};
		//fb post
		var name="";
		var link = "";
		var picture = "";
		var caption = "";
		var description = "";
		</script>
		
		{/literal}
	
		{if $subPage == 'links'}
		
		<form id='EditListing' name='EditListing' onsubmit='return doHelper("EditListing","SearchListing","",0,"",0);'>
    		<input type='hidden' id='Action' name='Action' value='editprofile' />
    		<input type='hidden' name='SearchListingID' value='{$listingDetails.SearchListingID}' />
		
			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
		        		<label for="EditFBURL" class="">Facebook URL</label>
		        		<input type='text' class='text-input form-control' name='EditFBURL' value='{$listingDetails.FBURL}' />
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
		        		<label for="EditTWURL" class="">Twitter URL</label>
		        		<input type='text' class='text-input form-control' name='EditTWURL' value='{$listingDetails.TWURL}' />
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
		        		<label for="EditYTURL" class="">Youtube URL</label>
		        		<input type='text' class='text-input form-control' name='EditYTURL' value='{$listingDetails.YTURL}' />
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
		        		<label for="EditLIURL" class="">LinkedIn URL</label>
		        		<input type='text' class='text-input form-control' name='EditLIURL' value='{$listingDetails.LIURL}' />
					</div>
				</div>
			</div>
    		<div class="row">
				<div class="col-md-12">
					<div class="form-group">
		        		<label for="EditGPURL" class="">Google Plus URL</label>
		        		<input type='text' class='text-input form-control' name='EditGPURL' value='{$listingDetails.GPURL}' />
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
		        		<label for="EditPinterestURL" class="">Pinterest URL</label>
		        		<input type='text' class='text-input form-control' name='EditPinterestURL' value='{$listingDetails.PinterestURL}' />
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
		        		<label for="EditQuoraURL" class="">Quora URL</label>
		        		<input type='text' class='text-input form-control' name='EditQuoraURL' value='{$listingDetails.QuoraURL}' />
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
					<button type="submit" name="Go" class="btn btn-default btn-warning form-inline pull-right">Save</button>
					</div>
				</div>
			</div>		
		</form>		
		
		
		
		{elseif $subPage == 'facebook'}
		
			
			
			<a class="postItToFacebook" href=""><img width=300 src='{$THEFULLURL}img/post_to_fb.jpg' /></a>
			
		{elseif $subPage == 'twitter'}
			{literal}
			<form action="{/literal}{$THEFULLURL}{literal}protected/searchsocial/twitter/" method="post">
			<textarea name='tweet' style='padding: 9px;  border: solid 1px #E5E5E5;  outline: 0;  font: normal 13px/100% Verdana, Tahoma, sans-serif;  width: 690px !important; height:100px;  background: #FFFFFF; -moz-border-radius: 4px;-webkit-border-radius: 4px;-khtml-border-radius: 4px;border-radius: 4px;margin-bottom: 0px;box-shadow: rgba(0,0,0, 0.1) 0px 0px 8px;  -moz-box-shadow: rgba(0,0,0, 0.1) 0px 0px 8px;  -webkit-box-shadow: rgba(0,0,0, 0.1) 0px 0px 8px;   '></textarea><br /><br />
			<input type="submit" class='button' name="submitTwitter" value="Tweet"/>
			</form>
			{/literal}
		{elseif $subPage == 'youtube'}
			<div id="authStatus">Authentication status:
			{$yt_authstatus}
			</div>
			
			{$yt_action}		
		{/if}	
	
	</div>	
	
    {/strip}
{include file="/core/back/backfooter.tpl"}