{strip}

	<div class="content-box row">

		<div class="col-sm-12">

			<h3 id='mn-subhd-h3' class='fntsz20'>
				Edit Item: <span class='clr-primary'>{$menuDetails.DisplayText}</span>
			</h3>

			{if $permissions.deletelisting == 1}
			<div style='position:absolute;right:15px;top:20px;'>
				<form class="form form-inline" id='DeleteForm' name='DeleteForm' onsubmit='return doHelper("DeleteForm","menubuilder","outer_content",1,"",0);'>
					<input form='DeleteForm' type='hidden' name='MenuBuilderID' value='{$menuDetails.MenuBuilderID}' />
					<input form='DeleteForm' type='password' name='DelPass' class='form-control form-inline mgb0' style='width:230px' placeholder='password = DELETEMENUBUILDER' value='' />
					<input form='DeleteForm' type='hidden' name='Action' value='delete' />
					<input form='DeleteForm' type='submit' class='btn btn-danger' value='Delete' title='password = DELETEMENUBUILDER' />
				</form>
			</div>
			{/if}
		</div><!-- /.col -->

		<div class="content-box-content col-sm-12">
			<form id='EditMenu' name='EditMenu' onsubmit='return doHelper("EditMenu","menubuilder","outer_content",1,"",0);'>
				<input form='EditMenu' type='hidden' name='Action' value='edit' />
				<input form='EditMenu' type='hidden' name='MenuBuilderID' value='{$menuDetails.MenuBuilderID}' />

				<!-- Item Parent/Dropdown -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditMenu' for="EditParentID" class="mgb10">
								<span class="emph vertalignm">Item Parent/Dropdown</span>
							</label>
							<select name="EditParentID" class='form-control mgl0' style='max-width:300px'>
								<option {if $menuDetails.ParentID == 0}selected{/if} value="0">Root (top level)</option>
								{foreach from=$menuList item=myItem}
								<option {if $menuDetails.ParentID == $myItem.MenuBuilderID}selected{/if} value="{$myItem.MenuBuilderID}">{$myItem.DisplayText}</option>
								{/foreach}
							</select>
						</div>
					</div>
				</div>

				<!-- Type -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditMenu' for="EditMenuType" class="mgb10">
							<span class="emph vertalignm">Item Type</span>{if $menuDetails.MenuType neq 'FEED'} <i>*Choose "Feed" if you want automated, dynamic links from an article category/section.</i>{/if}
							</label>
							<select name="EditMenuType" class='form-control mgl0' style='max-width:300px'>
								<option {if $menuDetails.MenuType == 'LINK'}SELECTED{/if} value="LINK">Link</option>
								<option {if $menuDetails.MenuType == 'FEED'}SELECTED{/if} value="FEED">Feed</option>
							</select>
						</div>
					</div>
				</div>

				<!-- Display Text -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditMenu' for="EditDisplayText" class="mgb10">
								<span class="emph vertalignm">Item Text</span> <i class="fntsz13 clr-primary">*For best front-end display, try to keep this at 20 characters or less.</i>
							</label>
							<input form='EditMenu' type='text' class='text-input form-control' id='EditDisplayText' name='EditDisplayText' value='{$menuDetails.DisplayText}' placeholder='Meet the Team' pattern="[A-Za-z0-9-:\s]{ldelim}2,30{rdelim}" title="This field can only contain letters, numbers, hyphens, colons & spaces (min 2 - max 30 characters)." />
						</div>
					</div>
				</div>

				<!-- Link -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditMenu' for="EditLink" class="mgb10">
								<span class="emph vertalignm">Item Link/URL</span>
							</label>
							<input form='EditMenu' type='text' class='text-input form-control' id='EditLink' name='EditLink' value='{$menuDetails.Link}' placeholder='/f/meet-our-team/' />
						</div>
					</div>
				</div>

				<!-- Sort Order -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditMenu' for="EditSort" class="">
								<span class="fntsz16 vertalignm">Sort Order <i class="fntsz13 clr-primary"> Order of display.</i></span>
							</label>
							<input form='EditMenu' type='number' class='text-input form-control mgl0' id='EditSort' name='EditSort' min="0" max="10" placeholder="*numbers 0-10" value='{$menuDetails.Sort}' style="max-width:135px" />
						</div>
					</div>
				</div>

				{if $menuDetails.MenuType == 'FEED'}

				<!-- Section -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditMenu' for="EditFeedID" class="mgb10">
								<span class="emph vertalignm">Article Section/Category</span>
							</label>
							<select name="EditFeedID" class='form-control mgl0' style='max-width:300px'>
								<option {if $menuDetails.FeedID == 0}SELECTED{/if} value="0">None</option>
								{foreach from=$feedList item=myItem}
								<option {if $menuDetails.FeedID == $myItem.FeedID}SELECTED{/if} value="{$myItem.FeedID}">{$myItem.FeedName}</option>
								{/foreach}
							</select>
						</div>
					</div>
				</div>

				<!-- Article Count -->
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label form='EditMenu' for="EditFeedCount" class="mgb10">
								<span class="emph vertalignm">Number of Article Items?</span> <i>*How many automated links to each article would you like? (maximum 5)</i>
							</label>
							<input form='EditMenu' type='number' class='text-input form-control mgl0' id='EditFeedCount' name='EditFeedCount' value='{$menuDetails.FeedCount}' max='5' placeholder='3' style='max-width:300px' />
						</div>
					</div>
				</div>

				{/if}

				<!-- Save -->
				<div class="row mgt10 mgb10">
					<div class="col-sm-12">
						<div class="form-group">
							<button form='EditMenu' class="{$ButtonSaveClasses}" type="submit" name="save" value="Save" onclick=\'$("#submitbtn").val("save");\'>UPDATE/SAVE MENU ITEM</button>
						</div>
					</div>
				</div>
			</form>

			{$WordCounterEmbed}
		</div><!-- /.content-box-content.col -->
	</div><!-- /.content-box.row -->
{/strip}