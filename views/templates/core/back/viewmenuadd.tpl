{strip}

	<div class="content-box row">

		<div class="col-sm-12">
			<h3 id='mn-subhd-h3'>Add Menu Item</h3>
		</div>

		<div class="col-sm-12">
			<div id='CatDetails' class='pos-rel'>

				<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","menubuilder","outer_content",1,"",0);'>
					<input type='hidden' id='Action' name='Action' value='add' />

					<!-- Item Parent/Dropdown -->
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label for="ParentID" class="mgb10">
									<span class="emph vertalignm">Item Parent/Dropdown</span> <i>*Choose an existing menu item or "Root" for a new item (or dropdown).</i>
								</label>
								<select name="ParentID" class='form-control mgl0' style='max-width:300px'>
									<option value="0">Root</option>
									{foreach from=$menuList item=myItem}
									<option value="{$myItem.MenuBuilderID}">{$myItem.DisplayText}</option>
									{/foreach}
								</select>
							</div>
						</div>
					</div>

					<!-- Display Text -->
					<div class="row">
						<div class="col-sm-12 col-lg-8">
							<div class="form-group">
								<label for="DisplayText" class="mgb10">
									<span class="emph vertalignm">Item Text</span> <i>*For best front-end display, try to keep this at 20 characters or less.</i>
								</label>
								<input type='text' class='textbox form-control' id='DisplayText' name='DisplayText' placeholder='Meet the Team' value='' pattern="[A-Za-z0-9-\s]{ldelim}3,30{rdelim}" title="This field can only contain letters, numbers, hyphens, & spaces (min 3 - max 30 characters)." />
							</div>
						</div>
					</div>

					<!-- Link -->
					<div class="row">
						<div class="col-sm-12 col-lg-8">
							<div class="form-group">
								<label for="Link" class="mgb10">
									<span class="emph vertalignm">Item Link/URL</span>
								</label>
								<input type='text' class='textbox form-control' id='Link' name='Link' value='' placeholder='/f/meet-our-team/' />
							</div>
						</div>
					</div>

					<!-- Save -->
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								{$ButtonSaveNewO}SAVE NEW MENU ITEM{$ButtonClose}
							</div>
						</div>
					</div>

				</form>

			</div><!-- /#CatDetails -->

			{$WordCounterEmbed}
		</div><!-- /.col -->
	</div><!-- /.content-box.row -->
{/strip}