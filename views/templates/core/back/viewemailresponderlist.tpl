<table id='sorttable' cellspacing='1' class='tablesorter table table-condensed table-striped'>
    <thead>
        <tr>
            <th>Email Type</th>
            <th>Company</th>
            <th>Service</th>
            <th>Subject</th>
        </tr>
    </thead>
    <tbody>
		{foreach from=$emailResponderList item=myEmail}
			<tr>
            	<td>
            		<a href='#' onclick='return doHelper("ViewEmail{$myEmail.EmailResponderID}","EmailResponder","outer_content",1,"",0);'>
            		{$myEmail.EmailType}
            		</a>
            		<form id='ViewEmail{$myEmail.EmailResponderID}' name='ViewEmail{$myEmail.EmailResponderID}'>
						<input type='hidden' id='Action' name='Action' value='view' />
						<input type='hidden' id='EmailResponderID' name='EmailResponderID' value='{$myEmail.EmailResponderID}' />
					</form>
            	</td>
                <td>
                	{if $myEmail.CompanyID == 0}
                		N/A
                	{/if}
                	{foreach from=$companyList item=myCompany}
                		{if $myCompany.CompanyID == $myEmail.CompanyID}
                			{$myCompany.CompanyName}
                		{/if}
                	{/foreach}
               	</td>
               	<td>
               		{if $myEmail.ProductID == 0}
                		N/A
                	{/if}
                	{foreach from=$productList item=myProduct}
                		{if $myProduct.ProductID == $myEmail.ProductID}
                			{$myProduct.ProductName}
                		{/if}
                	{/foreach}
               	</td>
               	<td>
               		<a href='#' onclick='return doHelper("ViewEmail{$myEmail.EmailResponderID}","EmailResponder","outer_content",1,"",0);'>
            		{$myEmail.EmailSubject}
            		</a>
               	</td>
            </tr>
        {/foreach}
    </tbody>
</table>
<div id="pager" class="pager">
	<form>
		<img src="{$THEFULLURL}img/pager/first.png" class="first"/>
		<img src="{$THEFULLURL}img/pager/prev.png" class="prev"/>
		<input type="text" class="pagedisplay form-control" style="width:100px;" />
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
