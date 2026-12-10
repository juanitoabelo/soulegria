{include file="custom/back/view_lead_assigned_variables.tpl"}
{strip}

	<!--=== LEAD SEARCH RESULTS LIST ===-->
	<table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
		<thead class='thead-default'>
			<tr>
				<th>View <br class="vis_md" />Lead</th>
				<th><span class="hide_md">Disposition</span><span class="vis_md">Dispo-<br />sition</span></th>
				<th>First <br class="vis_md" />Name</th>
				<th>Last <br class="vis_md" />Name</th>
				<th>Email</th>
				<th>Phone</th>
				<th class="created">Created</th>
				<th>Modified</th>
			</tr>
		</thead>
		
		<tbody>
			{foreach from=$leadList item=myLead}
			{assign var="leadDisposition" value=$myLead.Disposition scope=root}
			<tr>
			
				<!-- View Lead -->
				<td>
					<a style='color:#337ab7' href='#' onclick='return doLeadHelper("ViewLead{$myLead.LeadID}","Lead","outer_content",1,"",0);'>
					View/Edit
					</a>
				</td>
				<!-- Disposition -->
				<td>
					{if $leadDisposition eq 1}<span class="">{$leadDisposition1}</span>
					{elseif $leadDisposition eq 2}<span class="">{$leadDisposition2}</span>
					{elseif $leadDisposition eq 3}<span class="">{$leadDisposition3}</span>
					{elseif $leadDisposition eq 4}<span class="">{$leadDisposition4}</span>
					{elseif $leadDisposition eq 5}<span class="">{$leadDisposition5}</span>
					{elseif $leadDisposition eq 6}<span class="">{$leadDisposition6}</span>
					{elseif $leadDisposition eq 7}<span class="">{$leadDisposition7}</span>
					{elseif $leadDisposition eq 8}<span class="">{$leadDisposition8}</span>
					{else}<span class="clr-dgry">X</span>
					{/if}
				</td>
				<!-- First Name -->
				<td>
					{$myLead.FirstName}
					<form id='ViewLead{$myLead.LeadID}' name='ViewLead{$myLead.LeadID}'>
						<input type='hidden' id='Action' name='Action' value='view' />
						<input type='hidden' id='LeadID' name='LeadID' value='{$myLead.LeadID}' />
					</form>
				</td>
				<!-- Last Name -->
				<td>
					{$myLead.LastName}
				</td>
				<!-- Email -->
				<td>
					{$myLead.EmailAddress}
				</td>
				<!-- Phone -->
				<td>
					{$myLead.HomePhone}
				</td>
				<!-- Created -->
				<td class="created">
					{$myLead.CreatedDate|date_format:"%D"}
				</td>
				<!-- Modified -->
				<td>
					{$myLead.LastModifiedDate|date_format:"%D"}
				</td>
			</tr>
			{/foreach}
		</tbody>
	</table>

	<div id='pager' class='pager'>
		<form class='form-inline'>
			<img src='/img/pager/first.png' class='first' title='Go to first page' />
			<img src='/img/pager/prev.png' class='prev' title='Go to previous page' />
			<input type='text' class='pagedisplay form-control wdt100' />
			<img src='/img/pager/next.png' class='next' title='Go to next page' />
			<img src='/img/pager/last.png' class='last' title='Go to last page' />
			<select class='pagesize form-control wdt100'>
				<option selected='selected'  value='10'>10</option>
				<option value='20'>20</option>
				<option value='30'>30</option>
				<option  value='40'>40</option>
			</select>
		</form>
	</div>
{/strip}