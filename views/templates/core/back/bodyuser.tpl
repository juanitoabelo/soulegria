{assign var="devUserLoggedin" value={($userID eq 1) or $userID eq 2 or $userID eq 5 or $userID eq 9 or $userID eq 49}}
{assign var="notDevUserLoggedin" value={($userID neq 1) or $userID neq 2 or $userID neq 5 or $userID neq 9 or $userID neq 49}}
{include file="core/back/backheader.tpl"}
{strip}

	<form id='AddUserForm' name='AddUserForm'>
		<input type='hidden' id='Action' name='Action' value='viewadd' />
	</form>

	<div id='outer_content' class=''>

		<div class='row mgb0'>
			<div class='col-md-12'>
				<h3 id='mn-subhd-h3'>Users</h3>
			</div>
		</div>

		<div class="panel">
			<form id='SearchForm' name='SearchForm' onsubmit='return doHelper("SearchForm","User","main_view",1,"",1);'>
				<input type='hidden' id='Action' name='Action' value='search' />

				<div class="panel-body">
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
								<label for="SearchVal" class="">Search Users</label>
								<input type='text' class='text-input form-control' name='SearchVal' value='' />
							</div>
						</div><!-- /.col -->

						<div class="col-md-6">
							<div class="form-group">
								<label for="SearchBy" class="">Department</label>
								<select class="form-control" name='DepartmentID'>
									<option value="">All</option>
									{foreach from=$departmentList item=myDepartment}
										{assign var="deptID" value=$myDepartment.DepartmentID}
										{assign var="deptName" value=$myDepartment.DepartmentName}
										<option value="{$deptID}">{$deptName}</option>
									{/foreach}
								</select>
							</div>
						</div><!-- /.col -->
					</div><!-- /.row -->
				</div><!-- /.panel-body -->

				<div class="panel-footer clearfix">
					{$ButtonViewO}View Users{$ButtonViewC}
				</div>
			</form>
		</div>

		<div class='row mgb0'>
			<div class='col-md-12'>
				<h3 id='mn-subhd-h3' class='fntsz20'>Results</h3>
			</div>
		</div>

		<div id="main_view"></div>

	</div>
{/strip}
{include file="core/back/backfooter.tpl"}