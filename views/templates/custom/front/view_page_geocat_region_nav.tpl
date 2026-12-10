{strip}

	{if $parentPage}
	<!-- Navigation for state page links -->
	<h4 class="title region-nav mt-40">For local resources, <br class="d-sm-none" />choose a state page below:</h4>
	<nav id="stateNav" class="nav-regions shadow-sm" itemscope="" itemtype="https://schema.org/SiteNavigationElement">
		<meta itemprop="name" content="State directory navigation" />
		<!-- Begin nav -->
		<div class="nav nav-tabs nav-justified" title="state directory navigation" role="tablist">
			<a class="nav-item nav-link active" href="#state_tab_1" id="state-tab-1"
			data-toggle="tab" aria-controls="state tab 1" aria-selected="true" role="tab">AK-FL</a>
			<a class="nav-item nav-link" href="#state_tab_2" id="state-tab-2"
			data-toggle="tab" aria-controls="state tab 2" aria-selected="false" role="tab">GA-LA</a>
			<a class="nav-item nav-link" href="#state_tab_3" id="state-tab-3"
			data-toggle="tab" aria-controls="state tab 3" aria-selected="false" role="tab">MA-MT</a>
			<a class="nav-item nav-link" href="#state_tab_4" id="state-tab-4"
			data-toggle="tab" aria-controls="state tab 4" aria-selected="false" role="tab">NC-PA</a>
			<a class="nav-item nav-link" href="#state_tab_5" id="state-tab-5"
			data-toggle="tab" aria-controls="state tab 5" aria-selected="false" role="tab">RI-WY</a>
		</div><!-- /.nav-tabs -->
		<!-- #stateList results -->
		<div id="stateList" class="tab-content">
			<!-- Tab pane A-F -->
			<div class="tab-pane fade show active" id="state_tab_1" aria-labelledby="state-tab-1" role="tabpanel">
				<ul class="row">
					{foreach from=$regionList item=myRegion}
						{if ($myRegion.RegionState neq '') and $domainKey neq '' and 
						$myRegion.FullState|substring:0:1 eq 'A' or 
						$myRegion.FullState|substring:0:1 eq 'C' or 
						$myRegion.FullState|substring:0:1 eq 'D' or 
						$myRegion.FullState|substring:0:1 eq 'F'}
						<li class="col-12 col-sm-6 col-md-4">
							<a href="/g/{$domainKey}/{$myRegion.DomainKey}/">{$myRegion.FullState} ({$myRegion.RegionState})</a>
						</li><!-- /.col -->
						{/if}
					{/foreach}
				</ul><!-- /.row -->
			</div><!-- /.tab-pane -->
			<!-- Tab pane G-L -->
			<div class="tab-pane fade" id="state_tab_2" aria-labelledby="state-tab-2" role="tabpanel">
				<ul class="row">
					{foreach from=$regionList item=myRegion}
						{if ($myRegion.RegionState neq '') and $domainKey neq '' and 
						$myRegion.FullState|substring:0:1 eq 'G' or 
						$myRegion.FullState|substring:0:1 eq 'H' or 
						$myRegion.FullState|substring:0:1 eq 'I' or 
						$myRegion.FullState|substring:0:1 eq 'K' or 
						$myRegion.FullState|substring:0:1 eq 'L'}
						<li class="col-12 col-sm-6 col-md-4">
							<a href="/g/{$domainKey}/{$myRegion.DomainKey}/">{$myRegion.FullState} ({$myRegion.RegionState})</a>
						</li><!-- /.col -->
						{/if}
					{/foreach}
				</ul><!-- /.row -->
			</div><!-- /.tab-pane -->
			<!-- Tab pane M -->
			<div class="tab-pane fade" id="state_tab_3" aria-labelledby="state-tab-3" role="tabpanel">
				<ul class="row">
					{foreach from=$regionList item=myRegion}
						{if ($myRegion.RegionState neq '') and $domainKey neq '' and 
						$myRegion.FullState|substring:0:1 eq 'M'}
						<li class="col-12 col-sm-6 col-md-4">
							<a href="/g/{$domainKey}/{$myRegion.DomainKey}/">{$myRegion.FullState} ({$myRegion.RegionState})</a>
						</li><!-- /.col -->
						{/if}
					{/foreach}
				</ul><!-- /.row -->
			</div><!-- /.tab-pane -->
			<!-- Tab pane N-P -->
			<div class="tab-pane fade" id="state_tab_4" aria-labelledby="state-tab-4" role="tabpanel">
				<ul class="row">
					{foreach from=$regionList item=myRegion}
						{if ($myRegion.RegionState neq '') and $domainKey neq '' and 
						$myRegion.FullState|substring:0:1 eq 'N' or 
						$myRegion.FullState|substring:0:1 eq 'O' or 
						$myRegion.FullState|substring:0:1 eq 'P'}
						<li class="col-12 col-sm-6 col-md-4">
							<a href="/g/{$domainKey}/{$myRegion.DomainKey}/">{$myRegion.FullState} ({$myRegion.RegionState})</a>
						</li><!-- /.col -->
						{/if}
					{/foreach}
				</ul><!-- /.row -->
			</div><!-- /.tab-pane -->
			<!-- Tab pane R-W -->
			<div class="tab-pane fade" id="state_tab_5" aria-labelledby="state-tab-5" role="tabpanel">
				<ul class="row">
					{foreach from=$regionList item=myRegion}
						{if ($myRegion.RegionState neq '') and $domainKey neq '' and 
						$myRegion.FullState|substring:0:1 eq 'R' or 
						$myRegion.FullState|substring:0:1 eq 'S' or 
						$myRegion.FullState|substring:0:1 eq 'T' or 
						$myRegion.FullState|substring:0:1 eq 'U' or 
						$myRegion.FullState|substring:0:1 eq 'V' or 
						$myRegion.FullState|substring:0:1 eq 'W'}
						<li class="col-12 col-sm-6 col-md-4">
							<a href="/g/{$domainKey}/{$myRegion.DomainKey}/">{$myRegion.FullState} ({$myRegion.RegionState})</a>
						</li><!-- /.col -->
						{/if}
					{/foreach}
				</ul><!-- /.row -->
			</div><!-- /.tab-pane -->
		</div><!-- /#stateList -->
	</nav><!-- /#stateNav -->
	{/if}<!-- /$parentPage -->

	{if $statePage}
	<!-- Navigation for city page links -->
	<h4 class="title region-nav mt-40">For local resources, <br class="d-sm-none" />choose a city page in {$region}:</h4>
	<nav id="cityNav" class="nav-regions shadow-sm" itemscope="" itemtype="https://schema.org/SiteNavigationElement">
		<meta itemprop="name" content="City directory navigation" />
		<!-- Mobile nav -->
		<div class="nav nav-tabs nav-justified" title="city directory navigation" role="tablist">
			<a class="nav-item nav-link active" href="#city_tab_1" id="city-tab-1"
			data-toggle="tab" aria-controls="city tab 1" aria-selected="true" role="tab">A - C</a>
			<a class="nav-item nav-link" href="#city_tab_2" id="city-tab-2"
			data-toggle="tab" aria-controls="city tab 2" aria-selected="false" role="tab">D - H</a>
			<a class="nav-item nav-link" href="#city_tab_3" id="city-tab-3"
			data-toggle="tab" aria-controls="city tab 3" aria-selected="false" role="tab">I - M</a>
			<a class="nav-item nav-link" href="#city_tab_4" id="city-tab-4"
			data-toggle="tab" aria-controls="city tab 4" aria-selected="false" role="tab">N - R</a>
			<a class="nav-item nav-link" href="#city_tab_5" id="city-tab-5"
			data-toggle="tab" aria-controls="city tab 5" aria-selected="false" role="tab">S - Z</a>
		</div><!-- /.nav-tabs -->
		<!-- #cityList results -->
		<div id="cityList" class="tab-content">
			<!-- Tab pane A-F -->
			<div class="tab-pane fade show active" id="city_tab_1" aria-labelledby="city-tab-1" role="tabpanel">
				<ul class="row gutters-lg-half">
					{foreach from=$regionList item=myRegion}
						{if ($myRegion.RegionCity neq '') and $domainKey neq '' and
						$myRegion.RegionCity|substring:0:1 eq 'A' or
						$myRegion.RegionCity|substring:0:1 eq 'B' or
						$myRegion.RegionCity|substring:0:1 eq 'C'}
						<li class="col-12 col-sm-6 col-md-4">
							<a href="/g/{$domainKey}/{$myRegion.DomainKey}/">{$myRegion.RegionCity}, {$myRegion.RegionState}</a>
						</li><!-- /.col -->
						{/if}
					{/foreach}
				</ul><!-- /.row -->
			</div><!-- /.tab-pane -->
			<!-- Tab pane G-L -->
			<div class="tab-pane fade" id="city_tab_2" aria-labelledby="city-tab-2" role="tabpanel">
				<ul class="row gutters-lg-half">
					{foreach from=$regionList item=myRegion}
						{if ($myRegion.RegionCity neq '') and $domainKey neq '' and
						$myRegion.RegionCity|substring:0:1 eq 'D' or
						$myRegion.RegionCity|substring:0:1 eq 'E' or
						$myRegion.RegionCity|substring:0:1 eq 'F' or
						$myRegion.RegionCity|substring:0:1 eq 'G' or
						$myRegion.RegionCity|substring:0:1 eq 'H'}
						<li class="col-12 col-sm-6 col-md-4">
							<a href="/g/{$domainKey}/{$myRegion.DomainKey}/">{$myRegion.RegionCity}, {$myRegion.RegionState}</a>
						</li><!-- /.col -->
						{/if}
					{/foreach}
				</ul><!-- /.row -->
			</div><!-- /.tab-pane -->
			<!-- Tab pane M -->
			<div class="tab-pane fade" id="city_tab_3" aria-labelledby="city-tab-3" role="tabpanel">
				<ul class="row gutters-lg-half">
					{foreach from=$regionList item=myRegion}
						{if ($myRegion.RegionCity neq '') and $domainKey neq '' and
						$myRegion.RegionCity|substring:0:1 eq 'I' or
						$myRegion.RegionCity|substring:0:1 eq 'J' or
						$myRegion.RegionCity|substring:0:1 eq 'K' or
						$myRegion.RegionCity|substring:0:1 eq 'L' or
						$myRegion.RegionCity|substring:0:1 eq 'M'}
						<li class="col-12 col-sm-6 col-md-4">
							<a href="/g/{$domainKey}/{$myRegion.DomainKey}/">{$myRegion.RegionCity}, {$myRegion.RegionState}</a>
						</li><!-- /.col -->
						{/if}
					{/foreach}
				</ul><!-- /.row -->
			</div><!-- /.tab-pane -->
			<!-- Tab pane N-O -->
			<div class="tab-pane fade" id="city_tab_4" aria-labelledby="city-tab-4" role="tabpanel">
				<ul class="row gutters-lg-half">
					{foreach from=$regionList item=myRegion}
						{if ($myRegion.RegionCity neq '') and $domainKey neq '' and
						$myRegion.RegionCity|substring:0:1 eq 'N' or
						$myRegion.RegionCity|substring:0:1 eq 'O' or
						$myRegion.RegionCity|substring:0:1 eq 'P' or
						$myRegion.RegionCity|substring:0:1 eq 'Q' or
						$myRegion.RegionCity|substring:0:1 eq 'R'}
						<li class="col-12 col-sm-6 col-md-4">
							<a href="/g/{$domainKey}/{$myRegion.DomainKey}/">{$myRegion.RegionCity}, {$myRegion.RegionState}</a>
						</li><!-- /.col -->
						{/if}
					{/foreach}
				</ul><!-- /.row -->
			</div><!-- /.tab-pane -->
			<!-- Tab pane P-W -->
			<div class="tab-pane fade" id="city_tab_5" aria-labelledby="city-tab-5" role="tabpanel">
				<ul class="row gutters-lg-half">
					{foreach from=$regionList item=myRegion}
						{if ($myRegion.RegionCity neq '') and $domainKey neq '' and
						$myRegion.RegionCity|substring:0:1 eq 'S' or
						$myRegion.RegionCity|substring:0:1 eq 'T' or
						$myRegion.RegionCity|substring:0:1 eq 'U' or
						$myRegion.RegionCity|substring:0:1 eq 'V' or
						$myRegion.RegionCity|substring:0:1 eq 'W' or
						$myRegion.RegionCity|substring:0:1 eq 'X' or
						$myRegion.RegionCity|substring:0:1 eq 'Y' or
						$myRegion.RegionCity|substring:0:1 eq 'Z'}
						<li class="col-12 col-sm-6 col-md-4">
							<a href="/g/{$domainKey}/{$myRegion.DomainKey}/">{$myRegion.RegionCity}, {$myRegion.RegionState}</a>
						</li><!-- /.col -->
						{/if}
					{/foreach}
				</ul><!-- /.row -->
			</div><!-- /.tab-pane -->
		</div><!-- /#cityList -->
	</nav><!-- /#cityNav -->
	{/if}<!-- /$statePage -->
{/strip}