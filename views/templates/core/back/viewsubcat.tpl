<div class="content-box row" style=''>
	<div class="col-md-12">
		<h3 id='mn-subhd-h3'>Edit SubCategory Topic</h3>
	</div>
	<div class="content-box-content col-md-12" style='height:700px;'>
		<div style='position:relative;' id='SubCategoryDetails'>
			<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","SearchSubCategory","outer_content",1,"",0);'>
				<input type='hidden' id='SubCategoryID' name='SubCategoryID' value='{$subCatDetails.SubCategoryID}' />
				<input type='hidden' id='Action' name='Action' value='edit' />
        
        <!--SUBCATEGORY NAME/TOPIC-->
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
              <hr class="mgt10 mgb20" />
							<label for="SubCategoryName" class=""><span class="emph vertalignm">SubCategory Name/Topic:</span>
              
              </label>
							<input type='text' class='textbox form-control' id='SubCategoryName' name='SubCategoryName' value='{$subCatDetails.SubCategoryName}' />
						</div>
					</div>
				</div><!--/SubCategory Name/Topic-->
        
        <!--SUBCATEGORY TEXT/CONTENT (BOX 1)-->
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
              <hr class="mgt15 mgb10" />
							<label for="SubCategoryName" class="mgb10"><span class="fntsz16 lnhgt8 fntwgt5 vertalignm">SubCategory Text/Content (Box 1):</span>
              
              </label>
							<textarea name='Par1' id='Par1' class='tinymce form-control' >{$subCatDetails.Par1}</textarea>
						</div>
					</div>
				</div><!--/SubCategory Text/Content (Box 1)-->
        
        <!--SUBCATEGORY TEXT/CONTENT (BOX 2)-->
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
              <hr class="mgt15 mgb10" />
							<label for="SubCategoryName" class="mgb10"><span class="fntsz16 lnhgt8 fntwgt5 vertalignm">SubCategory Text/Content (Box 2):</span>
              
              </label>
							<textarea name='Par2' id='Par2' class='tinymce form-control' >{$subCatDetails.Par2}</textarea>
						</div>
					</div>
				</div><!--SubCategory Text/Content (Box 2)-->
        
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<button type="submit" name="Go" class="btn btn-primary form-inline pull-left mgt10 fntwgt5 ltrsp1">SAVE</button>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>