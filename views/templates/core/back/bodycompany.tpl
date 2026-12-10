{include file="/core/back/backheader.tpl"}
	{strip}
	
	<form id='AddCompanyForm' name='AddCompanyForm'>
		<input type='hidden' id='Action' name='Action' value='viewadd' />
	</form>
	
	<div id='outer_content' style="margin-left:35px;">
		
		<div class="row" style='margin-bottom:0px;'>
			<div class="col-md-12">
				<h3 id='mn-subhd-h3'>Company Search</h3>
			</div>
		</div>
	
		<div class="panel " >
			
			<form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","Company","main_view",1,"",1);'>
				<input type='hidden' id='Action' name='Action' value='dosearch' />
				
				<div class="panel-body">

					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="SearchVal" class="">
				            	Search For
				            	</label>
				            	<input type='text' class='text-input form-control' name='SearchVal' value='' />
							</div>
						</div>
					</div>
					 
				</div> 
				
				<div class="panel-footer clearfix"><button type="submit" name="Go" class="btn btn-default form-inline pull-right">Search</button></div>
			</form>
		</div>
	
		<div class="row" style='margin-bottom:0px;'>
			<div class="col-md-12" >
				<h3 id='mn-subhd-h3'>Search Results</h3>
			</div>
			
		</div>
		
		<div id="main_view" style=''>
		
		</div>	
	</div>
	
    {/strip}
{include file="/core/back/backfooter.tpl"}