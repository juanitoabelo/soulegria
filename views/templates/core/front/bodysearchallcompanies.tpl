{include file="/custom/front/header.tpl"}
				

				<section id="top-a" class="grid-block "><div class="grid-box width100 grid-h"><div class="module mod-box  deepest">
					<div id="searchboxwrap">

<div class="searchboxcontent">
<div id="searchbreadcrumbs">
<a style='color:#333;' href='{$THEFULLURL}'>Home</a> - All Companies
</div>
<hr style="border:0; width:100&; color:#E8E9EA; background-color:#E8E9EA; height:1px; margin:0 0 10px; 0;">

{foreach from=$resultList item=myResult}

<div class="box1">
	{if $myResult.IsLandingPage == 1}
		<a href="{$myResult.ListingURL}" style="font-size:18px; color:#485073;">
		{$myResult.ListingTitle}
		</a>
		<div style="margin:4px 0;">
		{$myResult.CompanyAddress} <br />
		{$myResult.CompanyCity}, {$myResult.CompanyState} {$myResult.CompanyZip}
		</div>
		<a href="{$myResult.ListingURL}" class="bottomlinks">More Info</a>
		<a href="#" class="bottomlinks">Is this your business?</a>
	{else}
		<a href="{$myResult.ListingURL}" style="font-size:18px; color:#485073;">{$myResult.ListingTitle}</a>
		<div style="margin:4px 0;">
			{$myResult.ListingDesc}
		</div>
	{/if}

	
</div>

{/foreach}

</div>
        
     
</div>	

</div>
	
	</article>

</div></section>
				</div>
					<!-- maininner end -->
					
										
										
							
				</div>
								<!-- main end -->
							
								<footer id="footer" class="grid-block">
		
										<a id="totop-scroller" href="#page"></a>
							
							
				</footer>
						
			</div>
			
		</div>
	
	</div>
	
{include file="/custom/front/footer.tpl"}