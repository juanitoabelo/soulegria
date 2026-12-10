{strip}

<!-- Listings page post/widgets -->
{if $showStates == false}
<div class="post-wrapper-content" id="page_listings">
  <div class="searchboxcontent">
  
    {if $resultList|count == 0}<!---->{else}
	    <!-- Listings Heading -->
	    <h3>Additional Topic Resources</h3>
	    {foreach from=$resultList item=myResult}
		    {if $myResult.ListingTitle != ''}
			    {if $myResult.IsLandingPage == 1}
			    	{if $myResult.IsPremium}
					    
					          <div class="container">
					            <div class="row">
					              <div class="col-md-12">
					                <div class="row facility-info">
					                  <div class="col-12 col-md-6">
					                    <div>
					                      <a class="landing-title" href="{$myResult.ListingURL}" title="{$myResult.ListingTitle}"><h4>{$myResult.ListingTitle|substr:0:60}</h4></a>
					                    </div>
					                  </div>
					                  <div class="right40 col-12 col-md-6"></div>
					                </div>
					              </div>
					            </div>
					            <div class="space-90-listing col-md-12"></div>
					            <div class="row mgl0 mgr0">
					              
					                <div class="col-md-3 pdl0">
					                  <div id="facility-summary">
					                    <div>
					                      <img class="profile-image" src="{if $myResult.FeedImage != ''}{$myResult.FeedImage}{else}{$THEFULLURL}img/profiles/profile-avatar.svg{/if}" alt="profile image of business" title="company profile image" />
					                    </div>
					                  </div>
					                </div>
					                <div class="col-md-9">
					                  <div class="col-md-12 wdtp97-5 fntsz16">
					                    <div class="lnhgt5 mgt-5">{$myResult.SubTitle}</div>
					                    <div class="fntsz16 mgt6 vertalignm lnhgt5">
					                      {$myResult.CompanyAddress}, {$myResult.CompanyCity}, {$myResult.CompanyState} {$myResult.CompanyZip}<br />
					                      <span class="fas fa-phone-square clr-dgry pdrp1 ltrsp2"></span>{if $myResult.CompanyPhone == ''}N/A{/if}{$myResult.CompanyPhone}<br />
					                      <span class="fas fa-external-link-square-alt clr-dgry pdrp1 ltrsp2"></span><span class="textdec-n clr-lochmara">{if $myResult.CompanyURL == ''}N/A{else}{$myResult.CompanyURL|substr:0:50}{/if}</span>
					                    </div>
					                    <div class="mgt20 mgb20"><a href="{$myResult.ListingURL}" class="btn btn-primary claim">Visit My Profile</a></div>
					                  </div>
					                </div>
					              
					            </div>
					          </div>
					      
					{else}
					    
				          <div class="container">
				            <div class="row">
				              <div class="col-md-12">
				                <div class="row facility-info">
				                  <div class="col-12 col-md-12">
				                    <div><a href="{$myResult.ListingURL}" class="my-result"><h4>{$myResult.ListingTitle|substr:0:60}</h4></a></div>
				                  </div>
				                </div>
				              </div>
				            </div>
				            <div class="space-90-listing col-md-12"></div>
				            <div class="row">
				              
				                <div class="col-md-2">
				                  <div id="facility-summary">
				                    <div><img src="/img/profiles/profile-avatar.svg" class="profile-image" alt="generic avatar" title="avatar image" /></div>
				                  </div>
				                </div>
				                <div class="col-md-9">
				                  
				                    <div class="pos-rel fntsz15">{$myResult.ListingDesc|strip_tags|substr:0:170}...</div>
				                  
				                </div>
				              
				            </div>
				          </div>
					       
					{/if}<!-- /if $myResult.IsPremium -->
				{else}
				    
				    <!-- Free Listings Wrapper -->
				    <div class="subtopWrap">
				      <!-- Listings Featured Image -->
				      {if $myResult.FeedImage != ''}
				      <img class="subtopImg" src="{$myResult.FeedImage}" longdesc="{$myResult.ListingURL}" alt="{$myResult.ListingTitle}" title="{$myResult.ListingTitle}" />
				      {else}
				      <img class="subtopImg" src="/local/rfimg/image-placeholder.png" longdesc="{$myResult.ListingURL}" alt="{$myResult.ListingTitle}" title="{$myResult.ListingTitle}" />
				      {/if}<!-- /if $myResult.FeedImage != '' -->
				      
				      <!-- Listings Title -->
				      <div class="subtopTitle">
				        <a href="{$myResult.ListingURL}" title="{$myResult.ListingTitle}">{$myResult.ListingTitle}</a>
				      </div>
				      <!-- Listings Link -->
				     <cite>{$myResult.ListingURL|replace:'http://':''}<i class="caretDown fa-caret-down"></i></cite>
				      <!-- Listings Description -->
				      <div class="subtopDescrip">{$myResult.ListingDesc|wordwrap|truncate:138}</div>
				      <a class="read_more" href="{$myResult.ListingURL}" title="{$myResult.ListingTitle}">Read more..</a>
				      </div><!-- /free listings wrapper -->
			    {/if}<!-- /if $myResult.IsLandingPage == 1 -->
			    
		    {/if}<!-- /if $myResult.ListingTitle != '' -->
	    {/foreach}
    {/if}<!-- /if $resultList|count == 0 -->
</div></div>
{/if}<!-- /if $showStates == false -->

{/strip}