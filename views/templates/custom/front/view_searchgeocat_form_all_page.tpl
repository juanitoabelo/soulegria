{strip}

	<!-- Quick Search form -->
	<div class="card-body">

		<p class="mb-15 font-condensed font-25 font-500 italic text-center line-height-1 text-primary">
			Select your criteria below
		</p>
		<p class="mb-15 font-condensed font-22 font-600 italic text-center line-height-1 text-primary">
			We'll find matching listings!
		</p>
		<p class="mb-40 font-condensed font-22 italic text-center line-height-1 text-primary">
			Or go to our <a class="font-600 text-secondary-s1" href="/SearchCompanyList/">Directory of Listings</a>
		</p>
		<div id="cat-URL" class="d-none">{$THEFULLURL}g/<span id="cat_DK"></span>/<span id="state_DK"></span>/</div>

		<!-- Begin form -->
		<form id="search_form" name="search_form" action="" method="post">
			<div class="row gutters-0 gutters-lg-10">
			
				<div class="form-group col-12 col-lg-6">
					<select id="cat-DK" class="form-control italic" name="myCategory" required>
						<option value="">— Choose category —</option>
						{foreach from=$catGeoList item=catList}
						<option value="{$catList.DomainKey}">{$catList.CategoryName}</option>
						{/foreach}
					</select>
				</div><!-- /.col -->
				
				<div class="form-group col-12 col-lg-6">
					<select id="state-DK" class="form-control italic" name="myRegion" required>
						<option value="">— Choose State —</option>
						<option value="Alabama-AL">Alabama</option>
						<option value="Alaska-AK">Alaska</option>
						<option value="Arizona-AZ">Arizona</option>
						<option value="Arkansas-AR">Arkansas</option>
						<option value="California-CA">California</option>
						<option value="Colorado-CO">Colorado</option>
						<option value="Connecticut-CT">Connecticut</option>
						<option value="Delaware-DE">Delaware</option>
						<option value="Washington-DC">DC Area</option>
						<option value="Florida-FL">Florida</option>
						<option value="Georgia-GA">Georgia</option>
						<option value="Hawaii-HI">Hawaii</option>
						<option value="Idaho-ID">Idaho</option>
						<option value="Illinois-IL">Illinois</option>
						<option value="Indiana-IN">Indiana</option>
						<option value="Iowa-IA">Iowa</option>
						<option value="Kansas-KS">Kansas</option>
						<option value="Kentucky-KY">Kentucky</option>
						<option value="Louisiana-LA">Louisiana</option>
						<option value="Maine-ME">Maine</option>
						<option value="Maryland-MD">Maryland</option>
						<option value="Massachusetts-MA">Massachusetts</option>
						<option value="Michigan-MI">Michigan</option>
						<option value="Minnesota-MN">Minnesota</option>
						<option value="Mississippi-MS">Mississippi</option>
						<option value="Missouri-MO">Missouri</option>
						<option value="Montana-MT">Montana</option>
						<option value="Nebraska-NE">Nebraska</option>
						<option value="Nevada-NV">Nevada</option>
						<option value="New-Hampshire-NH">New Hampshire</option>
						<option value="New-Jersey-NJ">New Jersey</option>
						<option value="New-Mexico-NM">New Mexico</option>
						<option value="New-York-NY">New York</option>
						<option value="North-Carolina-NC">North Carolina</option>
						<option value="North-Dakota-ND">North Dakota</option>
						<option value="Ohio-OH">Ohio</option>
						<option value="Oklahoma-OK">Oklahoma</option>
						<option value="Oregon-OR">Oregon</option>
						<option value="Pennsylvania-PA">Pennsylvania</option>
						<option value="Rhode-Island-RI">Rhode Island</option>
						<option value="South-Carolina-SC">South Carolina</option>
						<option value="South-Dakota-SD">South Dakota</option>
						<option value="Tennessee-TN">Tennessee</option>
						<option value="Texas-TX">Texas</option>
						<option value="Utah-UT">Utah</option>
						<option value="Vermont-VT">Vermont</option>
						<option value="Virginia-VA">Virginia</option>
						<option value="Washington-WA">Washington</option>
						<option value="West-Virginia-WV">West Virginia</option>
						<option value="Wisconsin-WI">Wisconsin</option>
						<option value="Wyoming-WY">Wyoming</option>
					</select>
				</div><!-- /.col -->

				<div class="form-group col-12 offset-lg-3 col-lg-6">
					<i class="d-block d-lg-none opacity-8 font-15 font-600 text-danger">* All fields are required</i>
					<button class="btn btn-md btn-block btn-primary mt-30 font-600 text-shadow" type="submit" name="Submit">
						<i class="far fa-search-location top-1 mr-6 font-18"></i>
						Find Schools
					</button>
				</div><!-- /.col -->

			</div><!-- /.form-row -->
			
		</form><!-- /form -->
		{*
		{literal}
		<script type="text/javascript">
			$(document.body).change(function() {
				var catDK = $('#cat-DK').val();
				var stateDK = $('#state-DK').val();
				$('#cat_DK').text(catDK);
				$('#state_DK').text(stateDK);
				var catURL = $('#cat-URL').text();
				$('#search_form').attr('action', catURL);
			}).trigger('change');
		</script>
		{/literal}
		*}
	</div><!-- /.card-body -->
{/strip}