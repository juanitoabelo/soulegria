<div class="content-box row" >
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>Product List</h3>
	</div>

	<div class="content-box-content col-md-12">

		<div style='position:relative;' id='ProductList'>

			<table id='sorttable' cellspacing='1' class='tablesorter table table-condensed table-striped'>
		        <thead>
		            <tr>
		            	<th>Name</th>
		                <th></th>
		            </tr>
		        </thead>
		        <tbody>
		        {foreach from=$merchantProductList item=myProduct}
		            <tr>
		            	<td>
		            		{$myProduct.Product.ProductName}
		            	</td>
		                <td>
		                	<form id='Remove{$myProduct.ProductID}' name='Remove{$myProduct.ProductID}' onsubmit=''>
		                		<input type='hidden' id='Action' name='Action' value='removeproduct' />
		                		<input type='hidden' id='ProductMerchantID' name='ProductMerchantID' value='{$myProduct.ProductMerchantID}' />
								<input type='hidden' id='MerchantID' name='MerchantID' value='{$merchantDetails.MerchantID}' />
								<a onclick='return doHelper("Remove{$myProduct.ProductID}","ProductMerchant","outer_content",1,"",0);' href='#'>Remove</a><!--<input type='submit' class='button' value='Remove' />-->
		                	</form>
		                </td>
		            </tr>
		        {/foreach}
		        </tbody>
		    </table>
		    
		    <form id='AddProductForm' name='AddProductForm' onsubmit='return doHelper("AddProductForm","ProductMerchant","outer_content",1,"",0);'>
				<input type='hidden' id='Action' name='Action' value='addproduct' />
				<input type='hidden' id='MerchantID' name='MerchantID' value='{$merchantDetails.MerchantID}' />
				
				Product: <select class="form-control form-inline" style="width:200px;"  name='ProductID'>
					{foreach from=$productList item=myProduct}
						<option value='{$myProduct.ProductID}'>{$myProduct.ProductName}</option>
					{/foreach}
				</select>
				<input type='submit' class='button' value='Add' />
			</form>
		    
		</div>
	</div>
</div>