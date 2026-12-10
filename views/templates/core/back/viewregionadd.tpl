{strip}

	<div class="content-box row mgt20">

		<div class="{$Columns12}">
			<h3 id='mn-subhd-h3'>Add New Region {$TipAdminRegionAdd}{$TipLinkSEOTips}</h3>
		</div>

		<div class="{$Columns12}" style='min-height:700px;'>
			<div class='pos-rel' id='RegionDetails'>
				<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","region","outer_content",1,"",0);'>
					<input form='EditForm' type='hidden' id='Action' name='Action' value='add' />

					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group">
								<label form='EditForm' for="State" class="">Choose Region State</label>
								<select form='EditForm' name='State' class="form-control">
									{foreach from=$stateList item=myState}
									<option value='{$myState}'>{$myState}</option>
									{/foreach}
								</select>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group mgt10">
								<label form='EditForm' for="City" class="">Add Region: City, Community, or County <span class='fntsz13 clr-danger'>(Double-check to be sure you spell the new region correctly, as this will generate both the <span class="emph">page title</span> and <span class="emph">page url</span> [web address])</span></label>
								<input form='EditForm' type='text' class='textbox form-control' id='City' name='City' value='' pattern="[A-Za-z-\s]{ldelim}2,30{rdelim}" title="This field can only contain 2-30 characters of letters, hyphens or spaces (periods can be added later, in subsequent page/form)." />
							</div>
						</div>
					</div>

					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group">
								<hr class="mgt20 mgb20" />
								<label form='EditForm' for="Custom1" class="mgb10"><span class="emph vertalignm">Region Content Box 1</span>
									{$TipAdminRegionAddContent1}
								</label>
								<textarea form='EditForm' name='Custom1' id='Custom1' class='tinymce form-control hgt200'></textarea>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group">
								<label form='EditForm' for="Custom2" class="mgb10"><span class="emph vertalignm">Region Content Box 2</span>
									{$TipAdminRegionAddContent2}
								</label>
								<textarea form='EditForm' name='Custom2' id='Custom2' class='tinymce form-control hgt200'></textarea>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group">
								<button form='EditForm' class='{$ButtonSaveClasses}' type='submit' name='save' value='Save'>SAVE NEW REGION</button>
							</div>
						</div>
					</div>

				</form>
				{$WordCounterEmbed}
			</div>
		</div>
	</div>
{/strip}