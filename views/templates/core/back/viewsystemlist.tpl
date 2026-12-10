{strip}

	<table id='sorttable' cellspacing='1' class='table table-striped table-hover table-sm tablesorter'>

		<thead class='thead-default'>
			<tr class='fntsz14'>
				<th>Select Parameter</th>
				<th>Parameter Name</th>
			</tr>
		</thead>

		<tbody>
			{foreach from=$pList item=myParameter}
				<tr>

					<td>
						<a href='#' onclick='return doHelper("ViewP{$myParameter.SystemID}","System","outer_content",1,"",0);'>View/Edit</a>
					</td>

					<td>
						<span class="fntsz14 fntwgt5">{$myParameter.ParameterName}</span>
						<form id='ViewP{$myParameter.SystemID}' name='ViewP{$myParameter.SystemID}'>
							<input type='hidden' id='Action' name='Action' value='view' />
							<input type='hidden' id='SystemID' name='SystemID' value='{$myParameter.SystemID}' />
						</form>
					</td>

				</tr>
			{/foreach}
		</tbody>

	</table>

	<div id='pager' class='pager'>
		<form class='form-inline'>
			<img src='{$THEFULLURL}img/pager/first.png' class='first' />
			<img src='{$THEFULLURL}img/pager/prev.png' class='prev' />
			<input type='text' class='pagedisplay form-control wdt100' />
			<img src='{$THEFULLURL}img/pager/next.png' class='next' />
			<img src='{$THEFULLURL}img/pager/last.png' class='last' />
			<select class='pagesize form-control wdt100'>
				<option selected='selected'  value='10'>10</option>
				<option value='20'>20</option>
				<option value='30'>30</option>
				<option  value='40'>40</option>
			</select>
		</form>
	</div>
{/strip}