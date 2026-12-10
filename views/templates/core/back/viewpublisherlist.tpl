<div class='page_head'>Publisher Search - <input type='button' class='button' onclick='return doHelper("AddForm","publisher","main_view",1,"",0);' value='Add Publisher' /></div>
<form id='AddForm' name='AddForm'>
	<input type='hidden' id='Action' name='Action' value='viewadd' />
</form>
</div>

<table id='sorttable' cellspacing='1' class='tablesorter'>
    <thead>
        <tr>
        	<th></th>
            <th>Publisher Name</th>
            <th>Company</th>
            <th>Email Address</th>
            <th>Created</th>
        </tr>
    </thead>
    <tbody>
		{foreach from=$publisherList item=myPublisher}
			<tr>
            	<td>
            		<a href='#' onclick='return doHelper("ViewPublisher{$myPublisher.PublisherID}","publisher","main_view",1,"",0);'>View/Edit</a> - {$myPublisher.PublisherID}
            		<form id='ViewPublisher{$myPublisher.PublisherID}' name='ViewPublisher{$myPublisher.PublisherID}'>
						<input type='hidden' id='Action' name='Action' value='view' />
						<input type='hidden' id='PublisherID' name='PublisherID' value='{$myPublisher.PublisherID}' />
					</form>
            	</td>
            	<td>{$myPublisher.PubName}</td>
            	<td>
            		{foreach from=$companyList item=myCompany}
                		{if $myPublisher.CompanyID == $myCompany.CompanyID}
                			{$myCompany.CompanyName}
                		{/if}
                	{/foreach}
            	</td>
            	<td>{$myPublisher.EmailAddress}</td>
                <td>{$myPublisher.CreatedDate}</td>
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
		<select class="pagesize">
			<option selected="selected"  value="10">10</option>
			<option value="20">20</option>
			<option value="30">30</option>
			<option  value="40">40</option>
		</select>
	</form>
</div>