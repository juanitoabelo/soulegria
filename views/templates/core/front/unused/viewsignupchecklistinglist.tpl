<div id='ShowResults' style='position:relative;background-color:#f1efec;width:615px;min-height:258px;border:1px solid #e5e5e5;border-radius:10px;-moz-border-radius:10px;-webkit-border-radius:10px;margin:auto;'>
										<div style='position:absolute;width:110px;height:110px;top:-1px;left:0px;background-image:url({$THEFULLURL}img/mn_step2.png);'></div>
										
									

{if $listingCount == 0}


	<div style="font-size: 14pt; color: #254d5f;margin:auto;width:292px;"><p>Sorry, it appears that we do not yet have you in our system.  </p>
	</div>
<div style='position:relative;padding:20px;margin:auto;width:400px;text-align:center;'>
	<form action='https://www.therapyinsider.com/precheckout/' method='post'>
		<input type='hidden' name='SLID' value='0' />
		<label>Please choose a title for your listing below:</label><br />
		<input type='text' name='ListingTitle' style='width:300px;' /><br /><br />
		<input type='submit' class='getstartedbtn' value='' />
	</form>
</div>
{else}

<div style="font-size: 14pt; color: #254d5f;margin:auto;width:400px;text-align:center;"><p>Woohoo!  Looks like we may have a match.  </p><p style='font-size:15px;'>If you see your name below please select it.</p>
	</div>

<br />
<form action='https://www.therapyinsider.com/precheckout/' method='post'>
<table id='sorttable' cellspacing='1' class='tablesorter' style='margin:auto;'>
    <tbody>
		{foreach from=$listingList item=myListing}
			<tr>
            	<td>
            		<input type='radio' value='{$myListing.SearchListingID}' name='SLID' />
            		{*<a href='https://www.therapyinsider.com/checkout/&SLID={$myListing.SearchListingID}' class='button'>Select</a>*}
            	</td>
            	<td>{$myListing.ListingTitle}</td>
            	<td>{$myListing.CompanyCity}, {$myListing.CompanyState}</td>
            </tr>
        {/foreach}
    </tbody>
</table><br />
<div style='margin:auto;width:300px;text-align:center;'>
<input type='submit' class='becomeamemberbtn' value='' />
</div>
</form><br />
{/if}


</div>