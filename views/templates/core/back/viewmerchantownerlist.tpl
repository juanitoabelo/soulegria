<table id='sorttable' cellspacing='1' class='tablesorter table table-condensed table-striped'>
    <thead>
        <tr>
        	<th></th>
            <th>Owner Name</th>
            <th>Email Address</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
		{foreach from=$merchantOwnerList item=myOwner}
			<tr>
            	<td>
            		<a href='#' onclick='return doHelper("ViewOwner{$myOwner.MerchantOwnerID}","MerchantOwner","outer_content",1,"",0);'>View/Edit</a>
            		<form id='ViewOwner{$myOwner.MerchantOwnerID}' name='ViewOwner{$myOwner.MerchantOwnerID}'>
						<input type='hidden' id='Action' name='Action' value='view' />
						<input type='hidden' id='MerchantOwnerID' name='MerchantOwnerID' value='{$myOwner.MerchantOwnerID}' />
					</form>
            	</td>
            	<td>{$myOwner.FirstName} {$myOwner.LastName}</td>
            	<td>{$myOwner.EmailAddress}</td>
                <td>{$myOwner.Status}</td>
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