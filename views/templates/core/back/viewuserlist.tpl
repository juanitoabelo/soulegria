{assign var="devUserLoggedin" value={($userID eq 1) or $userID eq 2 or $userID eq 5 or $userID eq 9 or $userID eq 49}}
{assign var="notDevUserLoggedin" value={($userID neq 1) or $userID neq 2 or $userID neq 5 or $userID neq 9 or $userID neq 49}}
{strip}

	<table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>

		<thead class='thead-default'>
			<tr class='fntsz14'>
				<th>Edit User</th>
				<th>User Name</th>
				<th>Department</th>
				<th>User Page</th>
				<th>User Articles</th>
				<th>Staff Page?</th>
				<th>ID#</th>
			</tr>
		</thead>

		{literal}<style type="text/css">.table>tbody.view_list>tr.darker>td{background-color:#e7e8e9}</style>{/literal}
		
		<tbody class="view_list">
			{foreach from=$userList item=myUser}
			{assign var="userDept" value=$myUser.Department}
			<tr {if $userID eq {$myUser.UserID}} class="darker"{/if}>
			
				<!-- edit user -->
				<td>
					<a href='#' onclick='return doHelper("ViewUser{$myUser.UserID}","User","outer_content",1,"",0);'>
					<img src='{if $myUser.ImageURL neq ''}{$myUser.ImageURL}{else}/rfimg/profile-avatar.png{/if}' {if $myUser.ImageURL eq ''}style='border:1px solid #bcbcbc'{/if} alt='profile image' />
					<span class="edit"><i class="fa fa-pencil-square-o"></i> Edit</span></a>
					<form id='ViewUser{$myUser.UserID}' name='ViewUser{$myUser.UserID}'>
					<input type='hidden' id='Action' name='Action' value='view' />
					<input type='hidden' id='UserID' name='UserID' value='{$myUser.UserID}' />
					</form>
				</td>

				<!-- name -->
				<td {if $userID eq {$myUser.UserID}}class="fntwgt5"{/if}>{$myUser.FirstName} {$myUser.LastName}</td>

				<!-- department -->
				<td>
					{if $userDept eq 1}Administrators
					{elseif $userDept eq 2}Executive
					{elseif $userDept eq 3}Marketing
					{elseif $userDept eq 4}Sales
					{elseif $userDept eq 5}Clinical
					{elseif $userDept eq 6}Academics
					{elseif $userDept eq 7}Admissions
					{elseif $userDept eq 8}Office
					{elseif $userDept eq 9}Other
					{else}{/if}
				</td>

				<!-- user page -->
				<td><a href='{$myUser.AuthorURL}' title="View {$myUser.FirstName}'s Profile (front-end)" target='_blank'>Profile <i class="fa fa-external-link"></i></a></td>
				
				<!-- user articles -->
				<td><a href='{$myUser.AuthorURL}Articles/' title="View {$myUser.FirstName}'s Articles (front-end)" target='_blank'>Articles <i class="fa fa-external-link"></i></a></td>
				
				<!-- Staff Page? -->
				<td>{if $myUser.StaffPage eq 1}<span class="clr-success">Yes</span>{else}No{/if}</td>
				
				<!-- ID# -->
				<td>{$myUser.UserID}</td>

			</tr>
			{/foreach}
		</tbody>

	</table>

	<div id='pager' class='pager'>
		<form class='form-inline'>
			<img src='{$THEFULLURL}img/pager/first.png' class='first' />
			<img src='{$THEFULLURL}img/pager/prev.png' class='prev' />
			<input type='text' class='pagedisplay form-control wdt100' />
			<img src='{$THEFULLURL}img/pager/next.png' class='next' />
			<img src='{$THEFULLURL}img/pager/last.png' class='last' />
			<select class='pagesize form-control wdt100'>
				<option selected='selected'  value='10'>10</option>
				<option value='20'>20</option>
				<option value='30'>30</option>
				<option  value='40'>40</option>
			</select>
		</form>
	</div>
{/strip}

{*!----- blocked content -------
	<!-- social media -->
	<td>
		{if $myUser.FacebookURL neq ''}<a href='{$myUser.FacebookURL}' target='_blank' class='fa fa-facebook-square'></a>{else}{/if}
		{if $myUser.TwitterURL neq ''}<a href='{$myUser.TwitterURL}' target='_blank' class='fa fa-twitter-square'></a>{else}{/if}
		{if $myUser.InstaURL neq ''}<a href='{$myUser.InstaURL}' target='_blank' class='fa fa-instagram'></a>{else}{/if}
		{if $myUser.LinkedURL neq ''}<a href='{$myUser.LinkedURL}' target='_blank' class='fa fa-linkedin-square'></a>{else}{/if}
	</td>
	<!-- company -->
	<td>
		{foreach from=$companyList item=myCompany}
		{if $myUser.CompanyID eq $myCompany.CompanyID}
		{$myCompany.CompanyName}
		{/if}
		{/foreach}
	</td>
	<!-- status -->
	<td>{$myUser.UserStatus}</td>
-------------------------------------!*}
