{strip}

{literal}
<!--=== Listings Widget Styles ===-->
<style type="text/css">
  #page_listings .listingHeading{font-size:20px;font-weight:700;text-align:center;text-transform:uppercase;margin:40px auto 50px}
  #page_listings .listingHeading::before{display:block;border-top:1px solid #eaeaea;margin:auto;padding-top:25px;content:''}
  #page_listings .companyWrap:first-of-type::before{display:block;border-top:1px solid #eaeaea;margin:auto;padding-top:25px;content:''}
  #page_listings .companyWrap::after{display:block;border-bottom:1px solid #eaeaea;margin:auto;padding-bottom:25px;content:''}

  /*=*=* EXTERNAL LISTINGS *=*=*/
  #geocat #page_listings .listingWrap:last-of-type{margin:15px auto 40px}
  #subtopic #page_listings .listingWrap:last-of-type::after{display:block;border-bottom:1px solid #eaeaea;margin:auto;padding-bottom:35px;content:''}
  #page_listings .listingWrap{margin:15px auto 30px}
  #page_listings .listingTitle{display:block}
  #page_listings .listingTitle a,#page_listings .listingTitle a:active,#page_listings .listingTitle a:hover,#page_listings .listingTitle a:visited{font-size:16px;line-height:1.2;cursor:pointer;outline:0}
  #page_listings .listingTitle a,#page_listings .listingTitle a:hover{color:#1a0dab;font-weight:500}
  #page_listings .listingTitle a:visited{color:#609}
  #page_listings .listingTitle a:hover{text-decoration:underline}
  #page_listings .listingImg{object-fit:cover;object-position:50% 50%;display:block;position:relative;float:left;width:125px;height:72px;box-shadow:0 0 2px rgba(100,100,100,.3);margin:2px 16px 0 0;padding:0;border:0;z-index:1}
  #page_listings cite{display:block;font-size:12.5px;color:#006621;margin-top:-1px}
  #page_listings .caretDown{font-weight:100;font-stretch:condensed;font-style:normal;font-variant-ligatures:inherit;font-variant-caps:inherit;font-variant-numeric:inherit;text-rendering:optimizeSpeed;line-height:1;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;margin:0;padding-left:5px;bottom:1px;vertical-align:middle;position:relative}
  #page_listings div.listingDescrip{line-height:1.4;word-wrap:break-word;color:#525252;margin-top:2px}
  #page_listings .caretDown,#page_listings div.listingDescrip>p,#page_listings div.listingDescrip a.read_more{display:inline;font-size:14px}
  #page_listings div.listingDescrip>p:first-of-type{margin:0!important}
  #page_listings div.listingDescrip a.read_more{position:relative;font-weight:500;color:#1a0dab;padding-left:8px}
  #page_listings div.listingDescrip a.read_more:hover{margin-left:0}
  #page_listings div.listingDescrip a.read_more::after{position:relative;top:-1px;font-size:12px;margin-left:-7px;opacity:0;content:"\f061"}
  #page_listings div.listingDescrip a.read_more:hover::after{opacity:1;margin-left:1px}

  /*=*=* RESPONSIVE LISTINGS STYLES *=*=*/
  @media (max-width: 991px) and (min-width: 768px) {
    #page_listings .listingImg{width:165px;height:90px}
    #page_listings .listingWrap{min-height:94px;max-height:94px}
  }
  @media (max-width: 767px) and (min-width: 640px) {
    #page_listings .listingImg{width:200px;height:110px}
  }
  @media (min-width: 640px) {
    #page_listings #external_listing div.listingDescrip a.view_more{display:none}
  }
  @media (max-width: 639px) and (min-width: 380px) {
    #page_listings .listingTitle a{font-size:19px!important}
  }
  @media (max-width: 639px) {
    #page_listings .listingImg{float:none;width:100%;height:auto;margin:0 auto 12px}
    #page_listings cite{font-size:13px;margin-top:0}
    #page_listings div.listingDescrip{margin-top:3px}
    #page_listings div.listingDescrip a.read_more{display:none}
    #page_listings div.listingDescrip > p,#page_listings div.listingDescrip a.view_more{display:block}
    #page_listings div.listingDescrip a.view_more{text-transform:uppercase;letter-spacing:.5px;padding-top:10px}
    #page_listings .listingWrap::after{display:block;width:100%;border-bottom:1px solid #eaeaea;margin:auto;padding-bottom:25px;content:''}
    #geocat #page_listings .listingWrap:last-of-type::after{display:none;width:0}
  }
  @media (min-width: 380px) {
    #page_listings .listingHeading br.list_heading_xs{display:none}
  }
  @media (max-width: 379px) {
    #page_listings .listingHeading{font-size:23px}
    #page_listings .listingHeading i{display:none}
    #page_listings .listingHeading br.list_heading_xs{display:block}
    #page_listings div.listingLocation,#page_listings .listingTitle,#page_listings .listingSubtitle,#page_listings cite,#page_listings .listingPhone,#page_listings div.listingDescrip,#page_listings div.listingDescrip a,#page_listings a.visit_profile{text-align:center}
    #page_listings .listingTitle a{font-size:18px!important}
  }
</style>
{/literal}

<!-- display on any page other than parent geopages -->
{if $showStates == false}

<!--=== BEGIN LISTINGS ===-->
<div class="post-wrapper-content" id="page_listings">
  <div class="searchboxcontent">

    <!-- display only if any listings/companies exist -->
    {if $resultList|count >= 1}

      <!-- Listings Heading -->
      <div class="listingHeading">
        Additional <br class="list_heading_xs" />Topic Resources
      </div>

        <!-- display loop for each applicable listing/company -->
        {foreach from=$resultList item=myResult}
            <!-- display only company page (vs listing) -->
            {if $myResult.IsLandingPage == 1}
                <!-- display only 'premium' company page -->
                {if $myResult.IsPremium}
                {else}<!-- #myResult.IsPremium -->
                {/if}<!-- else/not #myResult.IsPremium -->
            {else}<!-- #myResult.IsLandingPage == 1 -->

            <!--=== FREE EXTERNAL LISTINGS ===-->
            <div class="listingWrap" id="external_listing">
              <!-- Featured Image -->
              <img class="listingImg" src="{$myResult.FeedImage|default:'/rfimg/generic-company-logo.png'}" longdesc="{$myResult.ListingURL}" alt="{$myResult.ListingTitle}" title="{$myResult.ListingTitle}" />
              <!-- Listing Title -->
              <div class="listingTitle">
                <a href="{$myResult.ListingURL}" title="{$myResult.ListingTitle}">{$myResult.ListingTitle}</a>
              </div>
              <!-- Listing Link -->
             <cite>{$myResult.ListingURL|replace:'https://':''}<i class="caretDown fa-caret-down"></i></cite>
              <!-- Listing Description -->
              <div class="listingDescrip">
                {$myResult.ListingDesc|wordwrap|truncate:160}
                <a class="read_more" href="{$myResult.ListingURL}" title="{$myResult.ListingTitle}">Read more..</a>
                <a class="view_more" href="{$myResult.ListingURL}" title="{$myResult.ListingTitle}">View more</a>
              </div>
            </div><!-- /free external listing -->

            {/if}<!-- else/not #myResult.IsLandingPage == 1 -->
        {/foreach}<!-- #resultList item=myResult -->
    {else}{/if}<!-- #resultList|count >= 1 -->

  </div><!-- /searchboxcontent -->
</div><!-- /page_listings -->
{/if}<!-- #showStates == false -->
{/strip}