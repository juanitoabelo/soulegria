{strip}

	<div class="content-box row mgb40">
		<div class="col-sm-12">
			<h3 id='mn-subhd-h3'>Add User {$TipAdminUserAdd}</h3>
		</div>

		<div id='main_view' class="col-sm-12">
			<div class='pos-rel' id='UserDetails'>
				<form id='EditUser' name='EditUser' onsubmit='return doHelper("EditUser","User","outer_content",1,"",0);' autocomplete='on'>
					<input form='EditUser' type='hidden' id='Action' name='Action' value='add' />

					<div class="row">
						<div class="col-sm-12 col-lg-6">
							<div class="form-group">
								<label form='EditUser' for="FirstName" class="">First Name</label>
								<input required='' form='EditUser' type='text' class='text-input form-control' name='FirstName' value='' pattern="[A-Za-z0-9-\s]{ldelim}1,15{rdelim}" title="This field can only contain letters, numbers, hyphens, & spaces (15 characters or less)." />
							</div>
						</div>
						<div class="col-sm-12 col-lg-6">
							<div class="form-group">
								<label form='EditUser' for="LastName" class="">Last Name</label>
								<input required='' form='EditUser' type='text' class='text-input form-control' name='LastName' value='' pattern="[A-Za-z0-9-\s]{ldelim}1,20{rdelim}" title="This field can only contain letters, numbers, hyphens, & spaces (20 characters or less)." />
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-12 col-lg-6">
							<div class="form-group">
								<label form='EditUser' for="EmailAddress" class="">Email Address</label>
								<input required='' form='EditUser' type='email' class='text-input form-control' name='EmailAddress' value='' />
							</div>
						</div>
						<div class="col-sm-12 col-lg-6">
							<div class="form-group">
								<label form='EditUser' for="Password" class="">Password</label>
								<input required='' form='EditUser' type='password' class='text-input form-control' name='Password' value='' minlength='4' title="Password must be at least 4 characters." />
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-12 col-lg-6">
							<div class="form-group">
								<label form='EditUser' for="CompanyID" class="">Company</label>
								<select form='EditUser' class="form-control" name='CompanyID'>
									{foreach from=$companyList item=myCompany}
									<option value='{$myCompany.CompanyID}'>{$myCompany.CompanyName}</option>
									{/foreach}
								</select>
							</div>
						</div>
						<div class="col-sm-12 col-lg-6">
							<div class="form-group mgb20">
								<label for="DepartmentID" class="">Department</label>
								<select class="form-control" name="Department">
									{foreach from=$departmentList item=myDepartment}
										{assign var="deptID" value=$myDepartment.DepartmentID}
										{assign var="deptName" value=$myDepartment.DepartmentName}
										<option value="{$deptID}">{$deptName}</option>
									{/foreach}
								</select>
							</div>
						</div>
					</div>

					<div class="row mgb20">
						<div class="col-sm-12">
							<div class="form-group">
								<button form='EditUser' class="{$ButtonSaveClasses}" type="submit" name="save" value="Save">SAVE NEW USER</button>
							</div>
						</div>
					</div>
				</form>
			</div>

			<div class='pos-rel clearboth'></div>

		</div>
	</div>
{/strip}