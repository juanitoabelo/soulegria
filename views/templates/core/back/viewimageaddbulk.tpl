{strip}

	<div class="content-box row mgt20">
		<div class="{$Columns12}">
			<h3 id='mn-subhd-h3'>Add Images in Bulk {$TipAdminImagesAddBulk}</h3>
		</div>

		<div class="content-box-content {$Columns12}">
			{$FreeStockImages}

			<hr class='mgt15 mgb25' />

			<div class='pos-rel' id='CatDetails'>
				<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","seoimage","outer_content",1,"",0);'>
					<input form='EditForm' type='hidden' id='Action' name='Action' value='addbulk' />

					<div class="row">
						<div class="{$Columns12}">
							<div class="form-group mgb20">
								<label form='EditForm' for="CategoryID" class="">For Which GeoCategory Topic?</label>
								<select form='EditForm' class="form-control" name='CategoryID'>
									<option value='0'>None</option>
									{foreach from=$categoryList item=myCat}
									<option value='{$myCat.SearchCategoryID}'>{$myCat.CategoryName}</option>
									{/foreach}
								</select>
							</div>
						</div>
					</div>

					<!--State Images - Bulk Add-->
					<div class="row">
						<div class="{$Columns12}">
							<h3 class='fntsz21 disp-ib'>Images for GeoCategory State Pages {$TipAdminImagesAddClassBulk1}</h3>
						</div>
					</div>

					{for $inc=1 to $addCount}
					<div class="row">

						<div class="{$FormColumns}">
							<div class="form-group">
								<label form='EditForm' for="ImageURLState{$inc}" class="">Image URL</label>
								<input form='EditForm' type='url' name='ImageURLState{$inc}' id='ImageURLState{$inc}' placeholder='http://www.example.com/my-state-page-image.jpg' class='form-control' autocomplete='on' required='' />
							</div>
						</div>

						<div class="{$FormColumns}">
							<div class="form-group">
								<label form='EditForm' for="DescriptionState{$inc}" class="">Title/Alt Description</label>
								<input form='EditForm' type='text' name='DescriptionState{$inc}' id='DescriptionState{$inc}' placeholder='Image for my geocategory state page' class='form-control' required='' />
							</div>
						</div>

						<div class="{$FormColumns}">
							<div class="form-group">
								<label form='EditForm' for="StyleState{$inc}" class="">Class<i class='fntsz12'> - Use image class: <span class='emph'>img-full</span>, <span class='emph'>img-right</span>, or <span class='emph'>img-left</span> *See info tooltip</i></label>
								<input form='EditForm' type='text' name='StyleState{$inc}' id='StyleState{$inc}' placeholder='img-full' class='form-control' required='' />
							</div>
						</div>

					</div>
					{/for}

					<hr class="mgt30 mgb10" />

					<!--City Images - Bulk Add-->
					<div class="row">
						<div class="{$Columns12}">
							<h3 class='fntsz21 disp-ib'>Images for GeoCategory City Pages {$TipAdminImagesAddClassBulk2}</h3>
						</div>
					</div>

					{for $inc=1 to $addCount}
					<div class="row">

						<div class="{$FormColumns}">
							<div class="form-group">
								<label form='EditForm' for="ImageURLCity{$inc}" class="">Image URL</label>
								<input form='EditForm' type='url' name='ImageURLCity{$inc}' id='ImageURLCity{$inc}' placeholder='http://www.example.com/my-city-page-image.jpg' class='form-control' autocomplete='on' required='' />
							</div>
						</div>

						<div class="{$FormColumns}">
							<div class="form-group">
								<label form='EditForm' for="DescriptionCity{$inc}" class="">Title/Alt Description</label>
								<input form='EditForm' type='text' name='DescriptionCity{$inc}' id='DescriptionCity{$inc}' placeholder='Image for my geocategory city page' class='form-control' required='' />
							</div>
						</div>

						<div class="{$FormColumns}">
							<div class="form-group">
								<label form='EditForm' for="StyleCity{$inc}" class="">Class<i class='fntsz12'> - Use image class: <span class='emph'>img-full</span>, <span class='emph'>img-right</span>, or <span class='emph'>img-left</span> *See info tooltip</i></label>
								<input form='EditForm' type='text' name='StyleCity{$inc}' id='StyleCity{$inc}' placeholder='img-right' class='form-control' required='' />
							</div>
						</div>

					</div>
					{/for}

					<div class="row mgb40">
						<div class="{$Columns12}">
							<div class="form-group">
								<button form='EditForm' class='{$ButtonSaveClasses}' type='submit' name='save' value='Save'>PROCESS BULK IMAGES</button>
							</div>
						</div>
					</div>

				</form>
			</div>
		</div>
	</div>
{/strip}