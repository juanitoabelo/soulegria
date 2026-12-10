{strip}

{literal}
<!--=== Listings Widget Styles ===-->
<style type="text/css">
  #page_listings .listingHeading{font-size:20px;font-weight:700;text-align:center;text-transform:uppercase;margin:40px auto 50px}
  #page_listings .listingHeading::before{display:block;border-top:1px solid #eaeaea;margin:auto;padding-top:25px;content:''}
  #page_listings .companyWrap:first-of-type::before{display:block;border-top:1px solid #eaeaea;margin:auto;padding-top:25px;content:''}
  #page_listings .companyWrap::after{display:block;border-bottom:1px solid #eaeaea;margin:auto;padding-bottom:25px;content:''}

  /*=*=* PREMIUM COMPANY LISTINGS *=*=*/
  #page_listings .companyWrap#company_prem{min-height:180px;max-height:180px;-webkit-box-shadow:0 2px 8px rgba(180,180,180,.5);-moz-box-shadow:0 2px 8px rgba(180,180,180,.5);box-shadow:0 2px 8px rgba(180,180,180,.5);margin:10px auto 30px;padding:18px}
  #page_listings #company_prem .listingImg{object-fit:cover;object-position:50% 50%;display:block;position:relative;float:left;width:200px;height:140px;box-shadow:0 0 2px rgba(100,100,100,.3);margin:2px 20px 0 0;padding:0;border:0;z-index:1}
  #page_listings #company_prem .listingTitle a{font-size:20px;text-transform:uppercase;line-height:1.2;cursor:pointer;outline:0}
  #page_listings #company_prem div.listingSubtitle{font-size:16px;font-weight:400;font-style:italic;line-height:1.2;word-wrap:break-word;color:#666;margin:2px auto 8px}
  #page_listings #company_prem div.listingSubtitle::before,#page_listings #company_prem div.listingSubtitle::after{position:relative;display:inline;font-size:16px;font-weight:500;top:-1px}
  #page_listings #company_prem div.listingSubtitle::before{left:-1px;content:'“'}
  #page_listings #company_prem div.listingSubtitle::after{left:0;content:'”'}
  #page_listings #company_prem div.listingLocation{font-size:14px;font-weight:400;font-style:italic;line-height:1.2;word-wrap:break-word;color:#666;margin:8px auto 0}
  #page_listings #company_prem div.listingLocation i,#page_listings #company_prem .listingPhone a i{position:relative;margin-right:4px}
  #page_listings #company_prem div.listingLocation i{font-size:18px;top:1px}
  #page_listings #company_prem .listingPhone{line-height:1.4;word-wrap:break-word;margin:8px auto 0}
  #page_listings #company_prem .listingPhone a,#page_listings #company_prem .listingPhone a i{font-size:15px;color:#666;top:0}
  #page_listings #company_prem a.visit_profile{display:block;float:left;text-transform:uppercase;letter-spacing:.5px;color:#fff;background-color:#666;margin:10px 0 0;padding:4px 18px}

  /*=*=* FREE COMPANY LISTINGS *=*=*/
  #page_listings .companyWrap#company_free{margin:15px auto 25px}
  #page_listings #company_free a.logo_anchor,#page_listings #company_free .listingImg{position:relative;width:160px;height:115px}
  #page_listings #company_free a.logo_anchor{display:block;float:left;margin:0 16px 0 0}
  #page_listings #company_free .listingImg{object-fit:cover;object-position:50% 50%;box-shadow:0 0 2px rgba(100,100,100,.3);padding:0;border:0;z-index:1}
  #page_listings #company_free a.logo_anchor span.co_name{position:absolute;width:100%;font-size:12px;font-weight:400;text-align:center;line-height:1.2;color:#777;top:72%;left:0;margin:auto;z-index:1}
  #page_listings #company_free .listingTitle a{font-size:18px;line-height:1.2;cursor:pointer;outline:0}
  #page_listings #company_free div.listingLocation{font-size:14px;font-weight:500;font-style:italic;line-height:1.4;word-wrap:break-word;color:#777;margin:2px auto 10px}
  #page_listings #company_free div.listingDescrip a.view_more{display:block;text-transform:uppercase;letter-spacing:.5px;padding-top:10px}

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
  @media (max-width: 1199px) and (min-width: 992px) {
    #page_listings #company_free a.logo_anchor,
    #page_listings #company_free .listingImg{width:170px;height:135px}
  }
  @media (max-width: 991px) and (min-width: 768px) {
    #page_listings .listingImg{width:165px;height:90px}
    #page_listings .companyWrap#company_prem{margin-top:-10px}
    #page_listings #company_free div.listingDescrip{min-height:85px;max-height:85px}
    #page_listings #company_free a.logo_anchor,#page_listings #company_free .listingImg{width:170px;height:134px}
    #page_listings #company_free a.logo_anchor span.co_name{top:73%}
    #page_listings .listingWrap{min-height:94px;max-height:94px}
  }
  @media (max-width: 767px) and (min-width: 640px) {
    #page_listings .listingImg{width:200px;height:110px}
    #page_listings .companyWrap#company_prem{min-height:176px;max-height:176px}
    #page_listings #company_prem .listingImg{width:185px;height:138px}
    #page_listings #company_prem .listingTitle a{font-size:16px}
    #page_listings #company_prem div.listingSubtitle{font-size:15px;margin:0 auto}
    #page_listings #company_prem div.listingLocation{font-size:12px;margin:4px auto 0}
    #page_listings #company_prem .listingPhone{margin:6px auto 0}
    #page_listings #company_prem a.visit_profile{font-size:13px}
    #page_listings #company_free div.listingDescrip{min-height:105px;max-height:105px}
    #page_listings #company_free a.logo_anchor,#page_listings #company_free .listingImg{width:200px;height:152px}
    #page_listings #company_free a.logo_anchor span.co_name{top:73%}
  }
  @media (min-width: 640px) {
    #page_listings #external_listing div.listingDescrip a.view_more{display:none}
  }
  @media (max-width: 639px) and (min-width: 560px) {
    #page_listings #company_prem a.visit_profile{width:44%}
  }
  @media (max-width: 639px) and (min-width: 380px) {
    #page_listings .listingTitle a{font-size:19px!important}
    #page_listings #company_prem a.visit_profile{font-size:13px}
  }
  @media (max-width: 639px) {
    #page_listings #company_prem .listingImg,#page_listings #company_free a.logo_anchor,#page_listings #company_free .listingImg,#page_listings .listingImg{float:none;width:100%;height:auto;margin:0 auto 12px}
    #page_listings .companyWrap#company_prem{min-height:unset;max-height:unset;margin:0 auto 30px}
    #page_listings #company_prem .listingImg{margin-bottom:18px}
    #page_listings #company_prem a.visit_profile{float:none}
    #page_listings #company_free a.logo_anchor span.co_name{font-size:14px;top:74%}
    #page_listings #company_free .listingTitle a{font-size:22px!important}
    #page_listings #company_free div.listingLocation{font-size:15px}
    #page_listings cite{font-size:13px;margin-top:0}
    #page_listings div.listingDescrip{margin-top:3px}
    #page_listings div.listingDescrip a.read_more{display:none}
    #page_listings div.listingDescrip > p,#page_listings div.listingDescrip a.view_more{display:block}
    #page_listings div.listingDescrip a.view_more{text-transform:uppercase;letter-spacing:.5px;padding-top:10px}
    #page_listings .listingWrap::after{display:block;width:100%;border-bottom:1px solid #eaeaea;margin:auto;padding-bottom:25px;content:''}
    #geocat #page_listings .listingWrap:last-of-type::after{display:none;width:0}
  }
  @media (max-width: 559px) and (min-width: 480px) {
    #page_listings #company_prem a.visit_profile{width:50%}
  }
  @media (min-width: 480px) {
    #page_listings #company_prem div.listingLocation br.list_location_xs{display:none}
  }
  @media (max-width: 479px) and (min-width: 380px) {
    #page_listings #company_prem a.visit_profile{width:58%}
  }
  @media (max-width: 479px) {
    #page_listings #company_prem div.listingLocation br.list_location_xs{display:block}
  }
  @media (min-width: 380px) {
    #page_listings .listingHeading br.list_heading_xs{display:none}
  }
  @media (max-width: 379px) {
    #page_listings .listingHeading{font-size:23px}
    #page_listings .listingHeading i{display:none}
    #page_listings .listingHeading br.list_heading_xs{display:block}
    #page_listings #company_prem .listingTitle a{font-size:16px}
    #page_listings #company_prem div.listingSubtitle{font-size:15px}
    #page_listings #company_prem a.visit_profile{font-size:12px;margin:10px 12% 0;padding:6px 16px}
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

                <!--=== PREMIUM COMPANY LISTINGS ===-->
                <div class="companyWrap" id="company_prem">
                  <!-- Featured Image -->
                  <a href="{$myResult.ListingURL}" title="{$myResult.ListingTitle}">
                  <img class="listingImg" src="{$myResult.FeedImage|default:'/rfimg/generic-company-logo.png'}" longdesc="{$myResult.ListingURL}" alt="{$myResult.ListingTitle}" title="{$myResult.ListingTitle}" /></a>
                  <!-- Company Title -->
                  <div class="listingTitle">
                    <a href="{$myResult.ListingURL}" title="{$myResult.ListingTitle}">{$myResult.ListingTitle}</a>
                  </div>
                  <!-- Company Slogan -->
                  <div class="listingSubtitle">
                    {$myResult.SubTitle}
                  </div>
                  <!-- Company Location -->
                  <div class="listingLocation">
                    <i class="far fa-map-marker-alt"></i>
                    {$myResult.CompanyAddress}, <br class="list_location_xs" />{$myResult.CompanyCity}, {$myResult.CompanyState} {$myResult.CompanyZip}
                  </div>
                  <!-- Company Phone -->
                  <div class="listingPhone">
                    <a href="{$myResult.ListingURL}" title="{$myResult.ListingTitle}">
                    <i class="fas fa-phone-square"></i>
                    {$myResult.CompanyPhone}
                    </a>
                  </div>
                  <a class="visit_profile" href="{$myResult.ListingURL}" title="{$myResult.ListingTitle}">Visit My Profile</a>
                </div><!-- /premium company listings -->
                
                {else}<!-- #myResult.IsPremium -->

                <!--=== FREE COMPANY LISTINGS ===-->
                <div class="companyWrap" id="company_free">
                  <!-- Featured Image -->
                  <a class="logo_anchor" href="{$myResult.ListingURL}" title="{$myResult.ListingTitle}">
                  <img class="listingImg" src="/rfimg/generic-company-logo.png" longdesc="{$myResult.ListingURL}" alt="{$myResult.ListingTitle}" title="{$myResult.ListingTitle}" />
                  <span class="co_name">{$myResult.ListingTitle}</span></a>
                  <!-- Company Title -->
                  <div class="listingTitle">
                    <a href="{$myResult.ListingURL}" title="{$myResult.ListingTitle}">{$myResult.ListingTitle}</a>
                  </div>
                  <!-- Company Location -->
                  <div class="listingLocation">
                    {$myResult.CompanyCity}, {$myResult.CompanyState}
                  </div>
                  <!-- Company Description -->
                  <div class="listingDescrip">
                    {$myResult.ListingDesc|wordwrap|truncate:180}
                    <a class="view_more" href="{$myResult.ListingURL}" title="{$myResult.ListingTitle}">View more</a>
                  </div>
                </div><!-- /free company listing -->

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