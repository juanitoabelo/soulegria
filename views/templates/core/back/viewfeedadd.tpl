{strip}

	<div class="content-box row">

		<div class="col-md-12">
			<h3 id='mn-subhd-h3'>Add New Section/Category {$TipAdminSectionAdd}</h3>
		</div>

		<div class="col-md-12">
			<form id='AddFeed' name='AddFeed' onsubmit='return doHelper("AddFeed","Feed","outer_content",1,"",0);'>
				<input form='AddFeed' type='hidden' id='Action' name='Action' value='add' />

				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label form='AddFeed' for="FeedName"><span class="emph vertalignm">New Section/Category Title: <i class='fntsz14 fntwgt4 clr-dgry pdl2'>See Tooltip before saving!</i></span>
								{$TipAdminSectionAddTitle}
							</label>
							<input form='AddFeed' name='FeedName' required='' type='text' class='text-input form-control' value='' pattern="[A-Za-z0-9-\s]{ldelim}3,25{rdelim}" title="This field can only contain letters, numbers, hyphens, & spaces (min 3 - max 25 characters)." />
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<button form='AddFeed' class="{$ButtonSaveClasses}" type="submit" name="save" value="Save">SAVE NEW SECTION</button>
						</div>
					</div>
				</div>

			</form>
		</div>
	</div>
{/strip}