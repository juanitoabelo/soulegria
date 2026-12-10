<?php /* Smarty version Smarty3-RC3, created on 2019-05-02 15:34:22
         compiled from "/var/www/html/cdp/views/templates//core/back/viewfeedcurateadd.tpl" */ ?>
<?php /*%%SmartyHeaderCode:20708796885ccb625e2bd306-41985069%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0413db01111f7b4d63cf81cdbceb498631328db9' => 
    array (
      0 => '/var/www/html/cdp/views/templates//core/back/viewfeedcurateadd.tpl',
      1 => 1554925899,
    ),
  ),
  'nocache_hash' => '20708796885ccb625e2bd306-41985069',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
<div class="content-box row" style=''>
        				
    <div class="col-md-12">
		<h3 id='mn-subhd-h3'>Add Curate RSS Feed</h3>
	</div>
		
	<div class="content-box-content col-md-12" style='min-height:700px;'>

		<div style='position:relative;' id='RegionDetails'>
			<form id='EditForm' name='EditForm' onsubmit='return doHelper("EditForm","feedcurate","outer_content",1,"",0);'>
				<input type='hidden' id='Action' name='Action' value='add' />
				
				
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="RSSURL" class="">RSS Feed URL:</label>
							<input type='text' class='textbox form-control' id='RSSURL' name='RSSURL' value='' />
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
			        		<label for="Keywords" class="">Keywords (comma separated, blank for no filter):</label>
			        		<input type='text' class="textbox form-control" id='Keywords' name='Keywords' value='' />
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="MinChar" class="">Minimum Characters for Inclusion:</label>
							<input type='text' class='textbox form-control' id='MinChar' name='MinChar' value='0' />
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
			            	<label for="Status" class="">Status</label>
			                <select class="form-control" name='Status'>
			        			<option value='Active' >Active</option>
			        			<option value='InActive' >InActive</option>
			        		</select>
		            	</div>
					</div>
				</div>
				
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
						<button type="submit" name="Go" class="btn btn-primary form-inline pull-right">Save</button>
						</div>
					</div>
				</div>

			</form>
		</div>
	</div>
</div>