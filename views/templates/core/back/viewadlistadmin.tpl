<table id='sorttable' cellspacing='1' class='tablesorter'>
    <thead>
        <tr>
        	<th></th>
            <th>URL</th>
            <th>Company</th>
        </tr>
    </thead>
    <tbody>
		{foreach from=$adList item=myAd}
			<tr>
            	<td>
            		<a href='#' onclick='return doHelper("ViewAd{$myAd.AdID}","Ad","outer_content",1,"",0);'>View/Edit</a>
            		<form id='ViewAd{$myAd.AdID}' name='ViewAd{$myAd.AdID}'>
						<input type='hidden' id='Action' name='Action' value='view' />
						<input type='hidden' id='AdID' name='AdID' value='{$myAd.AdID}' />
					</form>
            	</td>
                <td style='font-size:9px;'>{$myAd.AdLinkURL}</td>
                <td>
                	{foreach from=$companyList item=myCompany}
                		{if $myCompany.CompanyID == $myAd.AdCompanyID}{$myCompany.CompanyName}{/if}
                	{/foreach}
                </td>
            </tr>
        {/foreach}
    </tbody>
</table>
<div id="pager" class="pager">
	<form>
		<img src="{$THEFULLURL}img/pager/first.png" class="first"/>
		<img src="{$THEFULLURL}img/pager/prev.png" class="prev"/>
		<input type="text" class="pagedisplay"/>
		<img src="{$THEFULLURL}img/pager/next.png" class="next"/>
		<img src="{$THEFULLURL}img/pager/last.png" class="last"/>
		<select class="pagesize" style='width:100px !important;'>
			<option selected="selected"  value="10">10</option>
			<option value="20">20</option>
			<option value="30">30</option>
			<option  value="40">40</option>
		</select>
	</form>
</div>