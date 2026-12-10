<div class="row" style='margin-bottom:0px;padding-left:35px;'>
	<div class="col-md-12">
		<h3 id='mn-subhd-h3'>Content Search</h3>
	</div>
</div>

<div class="panel " style="">
	
	<form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","Content","outer_content",1,"",0);'>
		<input type='hidden' id='Action' name='Action' value='search' />
		<input type='hidden' id='LimitStart' name='LimitStart' value='{$limitStart}' />
		<input type='hidden' id='LimitEnd' name='LimitEnd' value='{$limitEnd}' />
		<input type='hidden' id='SearchVal' name='SearchVal' value='{$searchVal}'/>
		<input type='hidden' id='SearchVal2' name='SearchVal2' value='{$searchVal2}'/>
		
		<div class="panel-body">

			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
						<label for="SearchBy" class="">By</label>
						<select id='SearchBy' name='SearchBy' class="form-control" onchange='updateContentSearchBy();'>
			            	<option {if $searchBy == ''}SELECTED{/if} value=''>Show All</option>
			            	<option {if $searchBy == 'AssignedTo'}SELECTED{/if} value='AssignedTo'>Assigned To</option>
			                <option {if $searchBy == 'CompanyID'}SELECTED{/if} value='CompanyID'>School</option>
			                <option {if $searchBy == 'IsSubmitted'}SELECTED{/if} value='IsSubmitted'>Is Submitted</option>
			                <option {if $searchBy == 'ContentType'}SELECTED{/if} value='ContentType'>Content Type</option>
			                <option {if $searchBy == 'Status'}SELECTED{/if} value='Status'>Status</option>
			            </select>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
						<label for="SearchVal" class="">Search For</label>
						<select id='selUser' name='SearchUser' class="form-control" onchange="{literal}$('#SearchVal').val($('#selUser').val());{/literal}" {if $searchBy != 'AssignedTo'}style="display:none;"{/if}>
			        		<option value='0'>--Select User--</option>
			        		{foreach $userList as $myUser}
			        			<option {if $searchVal == $myUser.UserID}SELECTED{/if} value='{$myUser.UserID}'>{$myUser.FirstName} {$myUser.LastName}</option>
			        		{/foreach}
			        	</select>
			        	
			        	<select id='selCompany' name='SearchCompany' class="form-control" {if $searchBy != 'CompanyID'}style='display:none;'{/if} onchange="{literal}$('#SearchVal').val($('#selCompany').val());{/literal}">
			        		<option value='0'>--Select Company--</option>
			        		{foreach $companyList as $myCompany}
			        			<option {if $searchVal == $myCompany.CompanyID}SELECTED{/if} value='{$myCompany.CompanyID}'>{$myCompany.CompanyName}</option>
			        		{/foreach}
			        	</select>
			        	
			        	<select id='selSubmitted' name='SearchSubmitted' class="form-control" {if $searchBy != 'IsSubmitted'}style='display:none;'{/if} onchange="{literal}$('#SearchVal').val($('#selSubmitted').val());{/literal}">
			        		<option {if $searchVal == 0}SELECTED{/if} value='0'>No</option>
			        		<option {if $searchVal == 1}SELECTED{/if} value='1'>Yes</option>
			        	</select>
			        	
			        	<select id='selType' name='SearchType' class="form-control" {if $searchBy != 'ContentType'}style='display:none;'{/if} onchange="{literal}$('#SearchVal').val($('#selType').val());{/literal}">
			        		<option {if $searchVal == 'Article'}SELECTED{/if} value='Article'>Article</option>
			        		<option {if $searchVal == 'Blog'}SELECTED{/if} value='Blog'>Blog</option>
			        		<option {if $searchVal == 'Parent Page'}SELECTED{/if} value='Parent Page'>Parent Page</option>
			        		<option {if $searchVal == 'Foundational Page'}SELECTED{/if} value='Foundational Page'>Foundational Page</option>
			        		<option {if $searchVal == 'Landing Page'}SELECTED{/if} value='Landing Page'>Landing Page</option>
			        		<option {if $searchVal == 'Specialty Page'}SELECTED{/if} value='Specialty Page'>Specialty Page</option>
			        	</select>
			        	
			        	<select id='selStatus' name='SearchStatus' class="form-control" {if $searchBy != 'Status'}style='display:none;'{/if} onchange="{literal}$('#SearchVal').val($('#selStatus').val());{/literal}">
			        		<option {if $searchVal == 'Assigned'}SELECTED{/if} value='Assigned'>Assigned</option>
			        		<option {if $searchVal == 'Awaiting Changes'}SELECTED{/if} value='Awaiting Changes'>Awaiting Changes</option>
			        		<option {if $searchVal == 'Completed'}SELECTED{/if} value='Completed'>Completed</option>
			        	</select>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
						<label for="SearchBy2" class="">By</label>
						<select id='SearchBy2' name='SearchBy2' class="form-control" onchange='updateContentSearchBy2();'>
			            	<option {if $searchBy2 == ''}SELECTED{/if} value=''>Show All</option>
			            	<option {if $searchBy2 == 'AssignedTo'}SELECTED{/if} value='AssignedTo'>Assigned To</option>
			                <option {if $searchBy2 == 'CompanyID'}SELECTED{/if} value='CompanyID'>School</option>
			                <option {if $searchBy2 == 'IsSubmitted'}SELECTED{/if} value='IsSubmitted'>Is Submitted</option>
			                <option {if $searchBy2 == 'ContentType'}SELECTED{/if} value='ContentType'>Content Type</option>
			                <option {if $searchBy2 == 'Status'}SELECTED{/if} value='Status'>Status</option>
			            </select>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<div class="form-group">
						<label for="SearchVal2" class="">Search For</label>
						<select id='selUser2' name='SearchUser2' class="form-control" onchange="{literal}$('#SearchVal2').val($('#selUser2').val());{/literal}" {if $searchBy2 != 'AssignedTo'}style="display:none;"{/if}>
			        		<option value='0'>--Select User--</option>
			        		{foreach $userList as $myUser}
			        			<option {if $searchVal2 == $myUser.UserID}SELECTED{/if} value='{$myUser.UserID}'>{$myUser.FirstName} {$myUser.LastName}</option>
			        		{/foreach}
			        	</select>
			        	
			        	<select id='selCompany2' name='SearchCompany2' class="form-control" {if $searchBy2 != 'CompanyID'}style='display:none;'{/if} onchange="{literal}$('#SearchVal2').val($('#selCompany2').val());{/literal}">
			        		<option value='0'>--Select Company--</option>
			        		{foreach $companyList as $myCompany}
			        			<option {if $searchVal2 == $myCompany.CompanyID}SELECTED{/if} value='{$myCompany.CompanyID}'>{$myCompany.CompanyName}</option>
			        		{/foreach}
			        	</select>
			        	
			        	<select id='selSubmitted2' name='SearchSubmitted2' class="form-control" {if $searchBy2 != 'IsSubmitted'}style='display:none;'{/if} onchange="{literal}$('#SearchVal2').val($('#selSubmitted2').val());{/literal}">
			        		<option {if $searchVal2 == 0}SELECTED{/if} value='0'>No</option>
			        		<option {if $searchVal2 == 1}SELECTED{/if} value='1'>Yes</option>
			        	</select>
			        	
			        	<select id='selType2' name='SearchType2' class="form-control" {if $searchBy2 != 'ContentType'}style='display:none;'{/if} onchange="{literal}$('#SearchVal2').val($('#selType2').val());{/literal}">
			        		<option {if $searchVal2 == 'Article'}SELECTED{/if} value='Article'>Article</option>
			        		<option {if $searchVal2 == 'Blog'}SELECTED{/if} value='Blog'>Blog</option>
			        		<option {if $searchVal2 == 'Parent Page'}SELECTED{/if} value='Parent Page'>Parent Page</option>
			        		<option {if $searchVal2 == 'Foundational Page'}SELECTED{/if} value='Foundational Page'>Foundational Page</option>
			        		<option {if $searchVal2 == 'Landing Page'}SELECTED{/if} value='Landing Page'>Landing Page</option>
			        		<option {if $searchVal2 == 'Specialty Page'}SELECTED{/if} value='Specialty Page'>Specialty Page</option>
			        	</select>
			        	
			        	<select id='selStatus2' name='SearchStatus2' class="form-control" {if $searchBy2 != 'Status'}style='display:none;'{/if} onchange="{literal}$('#SearchVal2').val($('#selStatus2').val());{/literal}">
			        		<option {if $searchVal2 == 'Assigned'}SELECTED{/if} value='Assigned'>Assigned</option>
			        		<option {if $searchVal2 == 'Awaiting Changes'}SELECTED{/if} value='Awaiting Changes'>Awaiting Changes</option>
			        		<option {if $searchVal2 == 'Completed'}SELECTED{/if} value='Completed'>Completed</option>
			        	</select>
					</div>
				</div>
			</div>
			 
		</div> 
		
		<div class="panel-footer clearfix"><button type="submit" name="Go" class="btn btn-default form-inline pull-right">Search</button></div>
	</form>
</div>

<div class="row" style='margin-bottom:0px;'>
	<div class="col-md-12" >
		<h3 id='mn-subhd-h3'>Search Results</h3>
	</div>
	
</div>

<div id="main_view" style=''>

	<table id='sorttable' cellspacing='1' class='tablesorter table table-condensed table-striped'>
	    <thead>
	        <tr>
	        	<th>Assigned To</th>
	            <th><a style='color:#000;' href='{$ContentPage}&OrderBy=CompletedDate'>Completed</a> {if $OrderBy == 'CompletedDate'}{if $TheOrder == 'asc'}&#x25BC;{else}&#x25B2;{/if}{/if}</th>
	            <th><a style='color:#000;' href='{$ContentPage}&OrderBy=IsSubmitted'>Submitted?</a> {if $OrderBy == 'IsSubmitted'}{if $TheOrder == 'asc'}&#x25BC;{else}&#x25B2;{/if}{/if}</th>
	            <th><a style='color:#000;' href='{$ContentPage}&OrderBy=ContentType'>Type</a> {if $OrderBy == 'ContentType'}{if $TheOrder == 'asc'}&#x25BC;{else}&#x25B2;{/if}{/if}</th>
	            <th><a style='color:#000;' href='{$ContentPage}&OrderBy=ContentTitle'>Title</a> {if $OrderBy == 'ContentTitle'}{if $TheOrder == 'asc'}&#x25BC;{else}&#x25B2;{/if}{/if}</th>
	            <th>FrontEndURL</th>
	            <th>BackEndURL</th>
	            <th>School</th>
	            <th><a style='color:#000;' href='{$ContentPage}&OrderBy=Status'>Status</a> {if $OrderBy == 'Status'}{if $TheOrder == 'asc'}&#x25BC;{else}&#x25B2;{/if}{/if}</th>
	            <th><a style='color:#000;' href='{$ContentPage}&OrderBy=EnteredDate'>Added</a> {if $OrderBy == 'EnteredDate'}{if $TheOrder == 'asc'}&#x25BC;{else}&#x25B2;{/if}{/if}</th>
	        </tr>
	    </thead>
	    <tbody>
			{foreach from=$contentList item=myContent}
				<tr>
					<td>
						<form id='ViewContent{$myContent.ContentID}' name='ViewContent{$myContent.ContentID}'>
							<input type='hidden' id='Action' name='Action' value='view' />
							<input type='hidden' id='ContentID' name='ContentID' value='{$myContent.ContentID}' />
						</form>
						{foreach $userList as $myUser}
						{if $myContent.AssignedTo == $myUser.UserID}
						<a href='#' onclick='return doHelper("ViewContent{$myContent.ContentID}","Content","outer_content",1,"",0);'>{$myUser.FirstName} {$myUser.LastName}</a>
						{/if}
						
						{/foreach}
						
						
					</td>
					<td><a href='#' onclick='return doHelper("ViewContent{$myContent.ContentID}","Content","outer_content",1,"",0);'>{$myContent.CompletedDate|date_format:"%D"}</a></td>
	                <td><a href='#' onclick='return doHelper("ViewContent{$myContent.ContentID}","Content","outer_content",1,"",0);'>{if $myContent.IsSubmitted == 1}Yes{else}No{/if}</a></td>
	                <td><a href='#' onclick='return doHelper("ViewContent{$myContent.ContentID}","Content","outer_content",1,"",0);'>{$myContent.ContentType}</a></td>
	                <td><a href='#' onclick='return doHelper("ViewContent{$myContent.ContentID}","Content","outer_content",1,"",0);'>{$myContent.ContentTitle}</a></td>
	                <td><a href='{$myContent.FrontEndURL}' target='_blank'>{if $myContent.FrontEndURL != ''}Click Here{/if}</a></td>
	                <td><a href='{$myContent.BackEndURL}' target='_blank'>{if $myContent.BackEndURL != ''}Click Here{/if}</a></td>
	                <td><a href='#' onclick='return doHelper("ViewContent{$myContent.ContentID}","Content","outer_content",1,"",0);'>
	                
	                {foreach $companyList as $myCompany}
	                	{if $myContent.CompanyID == $myCompany.CompanyID}
	                	{$myCompany.CompanyName}
	                	{/if}
	        		{/foreach}
	                
	                
	                
	                </a></td>
	                <td><a href='#' onclick='return doHelper("ViewContent{$myContent.ContentID}","Content","outer_content",1,"",0);'>{$myContent.Status}</a></td>
	                <td><a href='#' onclick='return doHelper("ViewContent{$myContent.ContentID}","Content","outer_content",1,"",0);'>{$myContent.EnteredDate|date_format:"%D"}</a></td>
	            </tr>
	        {/foreach}
	    </tbody>
	</table>
	<div id="pagestuff" class="pagestuff">
		{if $nextLimit != 20}<a onclick='return doContentPrevNext({$prevLimit})' href='#'>Prev</a> &nbsp;&nbsp;{/if} - {$pageNum} - &nbsp;&nbsp; <a onclick='return doContentPrevNext({$nextLimit});' href='#'>Next</a>
		<form id='PagiForm'>
			<input type='hidden' id='Action' name='Action' value='search' />
			<input type='hidden' id='LimitStartPage' name='LimitStart' value='{$limitStart}' />
			<input type='hidden' id='LimitEndPage' name='LimitEnd' value='{$limitEnd}' />
			<input type='hidden' id='SearchValPage' name='SearchVal' value='{$searchVal}'/>
			<input type='hidden' id='SearchByPage' name='SearchBy' value='{$searchBy}'/>
			<input type='hidden' id='SearchValPage2' name='SearchVal2' value='{$searchVal2}'/>
			<input type='hidden' id='SearchByPage2' name='SearchBy2' value='{$searchBy2}'/>
		</form>
	</div>
</div>	