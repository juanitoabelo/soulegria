{include file="/core/back/backheader.tpl"}
	{strip}
	
	<form id='AddEmailForm' name='AddEmailForm'>
		<input type='hidden' id='Action' name='Action' value='viewadd' />
	</form>
	
	<div id='outer_content' style="margin-left:35px;">
		
		<div class="row" style='margin-bottom:0px;'>
			<div class="col-md-12">
				<h3 id='mn-subhd-h3'>Email Search</h3>
			</div>
		</div>
	
		<div class="panel " >
			
			<form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","EmailResponder","main_view",1,"",1);'>
				<input type='hidden' id='Action' name='Action' value='search' />
				
				<div class="panel-body">
					
					
					 
				</div> 
				
				<div class="panel-footer clearfix"><button type="submit" name="Go" class="btn btn-default form-inline pull-right">Search</button></div>
			</form>
		</div>
	
		<div class="row" style='margin-bottom:0px;'>
			<div class="col-md-12" >
				<h3 id='mn-subhd-h3'>Search Results</h3>
			</div>
			
		</div>
		
		<div id="main_view" >
		
		</div>	
	</div>

    {/strip}
{include file="/core/back/backfooter.tpl"}