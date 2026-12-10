{include file="/core/back/backheader.tpl"}
{strip}
<form id='ViewAddArticle' name='ViewAddArticle' >
	<input type='hidden' id='Action' name='Action' value='viewaddadmin' />
</form>
<form id='ViewPendingArticle' name='ViewPendingArticle' >
	<input type='hidden' id='Action' name='Action' value='searchadminpending' />
</form>
<form id='ViewAppliedArticle' name='ViewAppliedArticle' >
	<input type='hidden' id='Action' name='Action' value='searchadminapplied' />
</form>
<form id='ViewRejectArticle' name='ViewRejectArticle' >
	<input type='hidden' id='Action' name='Action' value='searchadminreject' />
</form>
<div id='outer_content' class=''>
  <div class='row mgb0'>
    <div class='{$Columns12}'>
      <h3 id='mn-subhd-h3'>Articles</h3>
    </div>
  </div>
	<div class="panel " style="">
		<form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","SearchArticle","main_view",1,"",1);'>
			<input type='hidden' id='Action' name='Action' value='searchadmin' />
			<div class="panel-body">
				<div class="row">
					<div class="{$Columns12}">
						<div class="form-group">
            
							<label for="search" class="">Search Articles</label>
							<input type='text' class='textbox form-control mgb25' name='search' />
              
							<label for="AuthorID" class="">Limit to Author</label>
							<select name='AuthorID' class='form-control mgb25'>
								<option value='0'>--Select Author--</option>
								{foreach from=$userList item=myUser}
								<option value='{$myUser.UserID}'>{$myUser.FirstName} {$myUser.LastName}</option>
								{/foreach}
							</select>
              
							<label for="SearchPending" class="">Limit to Pending?</label>
							<select name='SearchPending' class='form-control mgb25'>
								<option value='0'>No</option>
								<option value='1'>Yes</option>
							</select>
						</div>
					</div>
				</div>
			</div>
			<div class="panel-footer clearfix">
      {$ButtonViewO}View Articles{$ButtonViewC}
      </div>
		</form>
	</div>
  <div class='row mgb0'>
    <div class='{$Columns12}'>
      <h3 id='mn-subhd-h3' class='fntsz20'>Results</h3>
    </div>
  </div>
	<div id="main_view" style=''></div>
</div>
{/strip}
{include file="/core/back/backfooter.tpl"}