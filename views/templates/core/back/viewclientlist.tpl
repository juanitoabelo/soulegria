<table id='sorttable' cellspacing='1' class='tablesorter table table-condensed table-striped'>
    <thead>
        <tr>
        	<th>Date</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Home #</th>
            <th>Service</th>
        </tr>
    </thead>
    <tbody>
		{foreach from=$clientList item=myClient}
			<tr>
				<td>{$myClient.CreatedDate|date_format:"%D"}</td>
            	<td style="word-wrap:break-word;max-width:100px;">
            		<a href='#' onclick='return doClientHelper("ViewClient{$myClient.ClientID}","Client","outer_content",1,"",0);'>
            		{$myClient.FirstName}
            		</a>
            		<form id='ViewClient{$myClient.ClientID}' name='ViewClient{$myClient.ClientID}'>
						<input type='hidden' id='Action' name='Action' value='view' />
						<input type='hidden' id='ClientID' name='ClientID' value='{$myClient.ClientID}' />
					</form>
            	</td>
                <td style="word-wrap:break-word;max-width:100px;"><a href='#' onclick='return doClientHelper("ViewClient{$myClient.ClientID}","Client","outer_content",1,"",0);'>{$myClient.LastName}</a></td>
                <td style="word-wrap:break-word;max-width:150px;"><a href='#' onclick='return doClientHelper("ViewClient{$myClient.ClientID}","Client","outer_content",1,"",0);'>{$myClient.EmailAddress}</a></td>
                <td>{$myClient.HomePhone}</td>
                <td>
                	{foreach from=$productList item=myProduct}
                		{if $myProduct.ProductID == $myClient.ProductID}
                			{$myProduct.ProductName}
                		{/if}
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
