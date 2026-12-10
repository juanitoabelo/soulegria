{strip}

	<div class="content-box row">

		<div class="col-sm-12">
			<h3 id='mn-subhd-h3'>Administrative Permissions List</h3>
		</div>

		<div class="content-box-content col-sm-12">
			<div style='position:relative;' id='MerchantList'>
				<form id='AddPForm' name='AddPForm' onsubmit='return doHelper("AddPForm","UserPermission","outer_content",1,"",0);'>
					<input form='AddPForm' type='hidden' id='Action' name='Action' value='add' />
					<input form='AddPForm' type='hidden' id='UserID' name='UserID' value='{$userDetails.UserID}' />

					<span class='disp-b fntsz16 mgb20'>
						Select Permissions (content or pages {$userDetails.FirstName} will be able to view/edit)
						<span class='disp-b fntsz18'>*<small class="fntsty-i"> = feature is currently disabled</small></span>
					</span>

					<select form='AddPForm' id='PermissionID' class='form-control form-inline disp-ib mgb20' name='PermissionID' style="width:200px">
						{foreach from=$permissionList item=permission}
							{assign var="pName" value=$permission.PermissionName}
							<option value='{$permission.PermissionID}'
								{if ($pName eq 'allleads') or $pName eq 'alltodo' or $pName eq 'dashboardpage' or $pName eq 'deletelisting' or $pName eq 'leadpage' or $pName eq 'mycompanypage' or $pName eq 'searchadminpage' or $pName eq 'userpage'} class="fntwgt6"{else} class="fntsty-i"{/if}>{$permission.PermissionName}
								{if ($pName eq 'allleads') or $pName eq 'alltodo' or $pName eq 'dashboardpage' or $pName eq 'deletelisting' or $pName eq 'leadpage' or $pName eq 'mycompanypage' or $pName eq 'searchadminpage' or $pName eq 'userpage'}{else} *{/if}
							</option>
						{/foreach}
						<input form='AddPForm' type='submit' class='btn btn-default disp-ib mgl10 mgb20' value='Add' />
					</select>
				</form>

				<table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>
					<thead class='thead-default'>
						<tr class='fntsz14'>
							<th>Permission Name</th>
							<th>Remove?</th>
						</tr>
					</thead>
					<tbody>
						{foreach from=$userPermissionList item=myPermission}
							{assign var="pid" value=$myPermission.PermissionID}
							<tr class='fntsz14'>
								<td>
									<span class="pname disp-ib mgr5">{$myPermission.PermissionName}</span>
									<span class="pname pos-rel fa fa-info-circle fntsz16 clr-info" style="bottom:3px" data-location="right-top" data-trigger="click"   data-opacity="1" data-backcolor="#000" data-textcolor="#fff" data-padding="15" data-width="350" data-title="
										{if $pid eq 2}A plugin program associated with the lead management system. *<i>Currently disabled</i>
										{elseif $pid eq 3}For administrators who wish to view and interact with welcome/dashboard page.
										{elseif $pid eq 4}For administrators who wish to view and edit user profiles, including their own.
										{elseif $pid eq 5}A plugin program associated with the lead management system. *<i>Currently disabled</i>
										{elseif $pid eq 6}For administrators who will be creating/editing affiliated merchant accounts. *<i>Currently disabled</i>
										{elseif $pid eq 7}For administrators who will be creating/editing company products or services. *<i>Currently disabled</i>
										{elseif $pid eq 8}For administrators who will be viewing, editing and following up with leads acquired through website means (e.g., forms).
										{elseif $pid eq 10}For administrators who will be viewing or editing items/settings associated with 'clientpage' program. *<i>Currently disabled</i>
										{elseif $pid eq 11}For administrators who will be viewing or editing items/settings associated with 'clientpage' program. *<i>Currently disabled</i>
										{elseif $pid eq 12}For administrators who will be viewing or editing items/settings associated with 'clientpage' program. *<i>Currently disabled</i>
										{elseif $pid eq 13}For administrators who will be viewing or editing items/settings associated with 'clientpage' program. *<i>Currently disabled</i>
										{elseif $pid eq 14}For administrators who will be viewing or editing items/settings associated with 'clientpage' program. *<i>Currently disabled</i>
										{elseif $pid eq 15}A plugin program associated with the ad system. *<i>Currently disabled</i>
										{elseif $pid eq 16}A plugin program associated with the lead management system. *<i>Currently disabled</i>
										{elseif $pid eq 17}For administrators who have the training to handle/respond to support tickets. *<i>Currently disabled</i>
										{elseif $pid eq 18}For administrators who wish to add new company for ad campaigns. *<i>Currently disabled</i>
										{elseif $pid eq 19}For administrators who will be contributing to or editing the company info for site data and display.
										{elseif $pid eq 20}For administrators trained to create and edit site content, including: navigation menu, webpages, article posts, section categories, topic pages, geocategory pages, widget builder, company listings, etc..
										{elseif $pid eq 21}For administrators who wish to view and edit backlink campaigns. *<i>Currently disabled</i>
										{elseif $pid eq 22}For administrators who will be viewing, editing and following up with leads acquired through the website.
										{elseif $pid eq 23}For administrators who will be assigning follow-up tasks to sales staff for leads acquired through the website.
										{elseif $pid eq 24}A plugin program associated with the learning management system. *<i>Currently disabled</i>
										{elseif $pid eq 25}A plugin 'task' program allowing administrators to assign copy/articles to writers. *<i>Currently disabled</i>
										{elseif $pid eq 26}For administrators who will be viewing or editing items/settings associated with 'contentpage' program. *<i>Currently disabled</i>
										{elseif $pid eq 27}For administrators who wish to have the ability to delete pages and/or listings.
										{elseif $pid eq 28}Associated with 'searchprofilepage' (individual business entities with a profile page/micro-site). *<i>Currently disabled</i>
										{elseif $pid eq 29}Associated with 'searchprofilepage' (individual business entities with a profile page/micro-site). *<i>Currently disabled</i>
										{elseif $pid eq 30}Associated with 'searchprofilepage' (individual business entities with a profile page/micro-site). *<i>Currently disabled</i>
										{elseif $pid eq 31}For individual business entities who have signed up for a profile page/micro-site. *<i>Currently disabled</i>
										{elseif $pid eq 32}Associated with 'searchprofilepage' (individual business entities with a profile page/micro-site). *<i>Currently disabled</i>
										{elseif $pid eq 33}A plugin program associated with the lead management system. *<i>Currently disabled</i>
										{else}
										{/if}
									"></span>
								</td>
								<td>
									<form id='Remove{$myPermission.PermissionID}' name='Remove{$myPermission.PermissionID}' onsubmit='return doHelper("Remove{$myPermission.PermissionID}","UserPermission","outer_content",1,"",0);'>
										<input form='Remove{$myPermission.PermissionID}' type='hidden' id='Action' name='Action' value='remove' />
										<input form='Remove{$myPermission.PermissionID}' type='hidden' id='PermissionID' name='PermissionID' value='{$myPermission.PermissionID}' />
										<input form='Remove{$myPermission.PermissionID}' type='hidden' id='UserID' name='UserID' value='{$userDetails.UserID}' />
										<input form='Remove{$myPermission.PermissionID}' type='submit' class='btn btn-danger removeButton' value='delete'
										{if $devUserLoggedin}{else}{if $devUserProfile} disabled{/if}{/if} />
									</form>
								</td>
							</tr>
						{/foreach}
					</tbody>
				</table>
			</div>
		</div>
	</div>
	<script type="text/javascript">$("span.pname").LiteTooltip();</script>
{/strip}