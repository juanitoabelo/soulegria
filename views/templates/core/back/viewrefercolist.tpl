<div class="row">
	<div class="col-md-12">
		<div class="form-group">
    	<label class="">Company</label>

		<table id='sorttable' cellspacing='1' class='tablesorter table table-condensed table-striped'>
	    <thead>
	        <tr>
	            <th>Company Name</th>
	            <th>Referals This Month</th>
	            <th>Select Service</th>
	            <th>Send</th>
	        </tr>
	    </thead>
	    <tbody>
		
			{foreach from=$companyList item=myCo}
				
				<tr>
					<td>{$myCo.CompanyName}</td>
					<td>{$myCo.LeadCount}</td>
					<td>
						<select class="form-control" id='ProductID{$myCo.CompanyID}' name='ProductID{$myCo.CompanyID}'>
							<option value='0'>--Select Service--</option>
							{foreach from=$myCo.ProductList item=myProduct}
								<option value='{$myProduct.ProductID}'>{$myProduct.ProductName}</option>
							{/foreach}
						</select>
					</td>
					<td>
						<input type='submit' onclick='return doRefer({$myCo.CompanyID});' class='button' name='save' value='Send' />
					</td>
				</tr>
						
			{/foreach}
		
		</tbody>
		</table>
	
		</div>
	</div>
</div>