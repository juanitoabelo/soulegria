<div class="content-box row" >
	
	<div class="col-md-12">
		<h3 id='mn-subhd-h3'>Fulfillment List</h3>
	</div>

	<div class="content-box-content col-md-12">

		<div style='position:relative;' id='ServiceList'>

			<table id='sorttable' cellspacing='1' class='tablesorter table table-condensed table-striped'>
		        <thead>
		            <tr>
		            	<th></th>
		                <th>Type</th>
		                <th>URL</th>
		            </tr>
		        </thead>
		        <tbody>
		        {foreach from=$productServiceList item=myService}
		            <tr>
		            	<td>
		            		<a href='#' onclick='return doHelper("ViewService{$myService.ProductServiceID}","ProductService","outer_content",1,"",0);'>View/Edit</a>
		            		<form id='ViewService{$myService.ProductServiceID}' name='ViewService{$myService.ProductServiceID}'>
								<input type='hidden' id='Action' name='Action' value='view' />
								<input type='hidden' id='ProductServiceID' name='ProductServiceID' value='{$myService.ProductServiceID}' />
							</form>
		            	</td>
		                <td>
		                	{if $myService.ServiceType == 'POSTSIGNUP'}
		                		Signup Web Service
		                	{elseif $myService.ServiceType == 'POSTCANCEL'}
		                		Cancel Web Service
		                	{elseif $myService.ServiceType == 'POSTBILLING'}
		                		Billing Web Service
		                	{elseif $myService.ServiceType == 'CSVSIGNUP'}
		                		Signup Nightly Email
		                	{elseif $myService.ServiceType == 'CSVCANCEL'}
		                		Cancel Nightly Email
		                	{elseif $myService.ServiceType == 'CSVBILLING'}
		                		Billing Nightly Email
		                	{else}
		                		{$myService.ServiceType}
		                	{/if}
		                </td>
		                <td>
		                	{$myService.ServiceURL}
		                </td>
		            </tr>
		        {/foreach}
		        </tbody>
		    </table>
		    
		    <form id='AddServiceForm' name='AddServiceForm' onsubmit='return doHelper("AddServiceForm","ProductService","outer_content",1,"",0);'>
				<input type='hidden' id='Action' name='Action' value='add' />
				<input type='hidden' id='ProductID' name='ProductID' value='{$productDetails.ProductID}' />
				
				Type: <select name='ServiceType' class="form-control form-inline" style="width:200px;">
					<option value='POSTSIGNUP'>Signup Web Service</option>
					<option value='POSTCANCEL'>Cancel Web Service</option>
					<option value='POSTBILLING'>Billing Web Service</option>
					<option value='CSVSIGNUP'>Signup Nightly Email</option>
					<option value='CSVCANCEL'>Cancel Nightly Email</option>
					<option value='CSVBILLING'>Billing Nightly Email</option>
				</select>
				<input type='submit' class='button' value='Add' />
			</form>
		    
		</div>

	</div>
</div>