<div class='page_head'>Publisher Info</div>
<div style='position:relative;float:left;padding:10px;width:500px;' id='PublisherDetails'>
	<form id='AddForm' name='AddForm' onsubmit='return doHelper("AddForm","publisher","main_view",1,"",0);'>
		<input type='hidden' id='Action' name='Action' value='add' />
		
		<div style='position:relative;float:left;width:250px;'>
			<div>Publisher Name:</div>
			<div><input type='text' class='textbox' name='PubName' /></div>
		</div>
		
		<div style='position:relative;float:left;width:250px;'>
			<div>Email Address:</div>
			<div><input type='text' class='textbox' name='EmailAddress' /></div>
		</div>
		
		<div style='position:relative;float:left;width:500px;height:20px;'></div>
		
		<div style='position:relative;float:left;width:250px;'>
			<div>Password:</div>
			<div><input type='password' class='textbox' name='Password' /></div>
		</div>
		
		<div style='position:relative;float:left;width:250px;'>
			<div>Company:</div>
			<div>
				<select name='CompanyID'>
        		{foreach from=$companyList item=myCompany}
        			<option value='{$myCompany.CompanyID}'>{$myCompany.CompanyName}</option>
            	{/foreach}
        		</select>
        	</div>
		</div>
		<div style='position:relative;clear:both;'></div>
        <div style='position:relative;width:500px;height:20px;'></div>
		<input type='submit' class='button' value='Add' />
	</form>
</div>

<div style='position:relative;clear:both;'></div>