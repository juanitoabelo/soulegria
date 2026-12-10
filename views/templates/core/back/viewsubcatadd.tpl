<div class="content-box row" style=''>
	<div class="col-md-12">
		<h3 id='mn-subhd-h3'>Add New SubCategory Topic</h3>
	</div>
	<div class="col-md-12 hgt600">
		<div class='pos-rel' id='SubCategoryDetails'>
			<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","SearchSubCategory","outer_content",1,"",0);'>
				<input type='hidden' id='Action' name='Action' value='add' />
        <!--ADD NEW SUBCATEGORY NAME/TOPIC-->
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
              <hr class="mgt10 mgb20" />
							<label for="SubCategoryName" class=""><span class="emph vertalignm">SubCategory Name/Topic:</span>
              </label>
							<input type='text' class='textbox form-control' id='SubCategoryName' name='SubCategoryName' value='' />
						</div>
					</div>
				</div><!--/Add New SubCategory Name/Topic-->
        <!--SUBCATEGORY TEXT/CONTENT (BOX 1)-->
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
              <hr class="mgt15 mgb10" />
							<label for="Par1" class="mgb10"><span class="fntsz16 lnhgt8 fntwgt5 vertalignm">SubCategory Text/Content (Box 1):</span>
              </label>
							<textarea name='Par1' id='Par1' class='tinymce form-control' ></textarea>
						</div>
					</div>
				</div><!--/SubCategory Text/Content (Box 1)-->
        <!--SUBCATEGORY TEXT/CONTENT (BOX 2)-->
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
              <hr class="mgt15 mgb10" />
							<label for="Par2" class="mgb10"><span class="fntsz16 lnhgt8 fntwgt5 vertalignm">SubCategory Text/Content (Box 2):</span>
              </label>
							<textarea name='Par2' id='Par2' class='tinymce form-control' ></textarea>
						</div>
					</div>
				</div><!--/SubCategory Text/Content (Box 2)-->
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<button class='btn btn-warning mgt10 pull-left' type='submit' name='Go' value='Save'>SAVE</button>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>