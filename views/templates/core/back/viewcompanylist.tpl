<table id='sorttable' cellspacing='1' class='tablesorter table table-condensed table-striped'>
    <thead>
        <tr>
            <th>Company Name</th>
            <th>Company Type</th>
            <th>Influencer or Advocate</th>
        </tr>
    </thead>
    <tbody>
		{foreach from=$companyList item=myCompany}
			<tr>
            	<td>
            		<a href='#' onclick='return doHelper("ViewCompany{$myCompany.CompanyID}","Company","outer_content",1,"",0);'>
            		{$myCompany.CompanyName}
            		</a>
            		<form id='ViewCompany{$myCompany.CompanyID}' name='ViewCompany{$myCompany.CompanyID}'>
						<input type='hidden' id='Action' name='Action' value='view' />
						<input type='hidden' id='CompanyID' name='CompanyID' value='{$myCompany.CompanyID}' />
					</form>
            	</td>
                <td>
                	{foreach from=$typeList item=myType}
                		{if $myType.CompanyTypeID == $myCompany.CompanyType}
                			{$myType.CompanyTypeDesc}
                		{/if}
                	{/foreach}
               	</td>
               	<td>
               		{$myCompany.InfluencerOrAdvocate}
               	</td>
            </tr>
        {/foreach}
    </tbody>
</table>
<div id="pager" class="pager">
	<form>
		<img src="{$THEFULLURL}img/pager/first.png" class="first"/>
		<img src="{$THEFULLURL}img/pager/prev.png" class="prev"/>
		<input type="text" class="pagedisplay form-control" style="width:100px;"/>
		<img src="{$THEFULLURL}img/pager/next.png" class="next"/>
		<img src="{$THEFULLURL}img/pager/last.png" class="last"/>
		<select class="pagesize form-control" style='width:100px !important;'>
			<option selected="selected"  value="10">10</option>
			<option value="20">20</option>
			<option value="30">30</option>
			<option  value="40">40</option>
		</select>
	</form>
</div>
