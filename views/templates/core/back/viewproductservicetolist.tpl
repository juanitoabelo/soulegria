<div class="content-box row" >
	
	<div class="col-md-12">
		<h3 id='mn-subhd-h3'>Send To List</h3>
	</div>

	<div class="content-box-content col-md-12">

		<div style='position:relative;' id='ToList'>

			<table id='sorttable' cellspacing='1' class='tablesorter table table-condensed table-striped'>
		        <thead>
		            <tr>
		                <th>Email Address</th>
		                <th></th>
		            </tr>
		        </thead>
		        <tbody>
		        {foreach from=$productServiceToList item=myTo}
		            <tr>
		                <td>{$myTo.EmailAddress}</td>
		                <td>
		                	<form id='Remove{$myTo.ProductServiceToID}' name='Remove{$myArg.ProductServiceToID}' onsubmit=''>
		                		<input type='hidden' id='Action' name='Action' value='remove' />
		                		<input type='hidden' id='ProductServiceID' name='ProductServiceID' value='{$productServiceDetails.ProductServiceID}' />
								<input type='hidden' id='ProductServiceToID' name='ProductServiceToID' value='{$myTo.ProductServiceToID}' />
								<a onclick='return doHelper("Remove{$myTo.ProductServiceToID}","ProductServiceTo","outer_content",1,"",0);' href='#'>Remove</a><!--<input type='submit' class='button' value='Remove' />-->
		                	</form>
		                </td>
		            </tr>
		        {/foreach}
		        </tbody>
		    </table>
		    
		    <form id='AddToForm' name='AddToForm' onsubmit='return doHelper("AddToForm","ProductServiceTo","outer_content",1,"",0);'>
				<input type='hidden' id='Action' name='Action' value='add' />
				<input type='hidden' id='ProductServiceID' name='ProductServiceID' value='{$productServiceDetails.ProductServiceID}' />
				
				Email: <input type='text' class='text-input form-control form-inline' style="width: 200px;" name='EmailAddress' value='' />
				<input type='submit' class='button' value='Add' />
			</form>
		    
		</div>
	</div>
</div>