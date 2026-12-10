{include file="/core/back/backheader.tpl"}
	{strip}
	<div class='mid_left'>
		<div class='left_head'>
			<div style='position:relative;top:20px;left:25px;'>Publisher Search</div>
		</div>
		<div class='left_control'>
			<form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","publisher","main_view",1,"",1);'>
				<input type='hidden' id='Action' name='Action' value='search' />
				
				Search For: <br /><input type='text' class='textbox' name='SearchVal' value='' /><br /><br />
                By: <br />
                <select name='SearchBy'>
                	<option value='PubName'>Publisher Name</option>
                    <option value='EmailAddress'>Email Address</option>
                </select><br /><br />
                
                <input type='submit' class='button' name='Go' value='Go' />
				
			</form>
			
		</div>
		<div class='left_foot'></div>
		<div class='left_shadow'></div>
	</div>
	<div id='main_view' class='mid_right'>
		<div class='page_head'>Publisher Search - <input type='button' class='button' onclick='return doHelper("AddForm","publisher","main_view",1,"",0);' value='Add Publisher' /></div>
		<form id='AddForm' name='AddForm'>
			<input type='hidden' id='Action' name='Action' value='viewadd' />
		</form>
		</div>
	</div>
    {/strip}
{include file="/core/back/backfooter.tpl"}