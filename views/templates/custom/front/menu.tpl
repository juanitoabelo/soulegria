{strip}

	<!-- Begin navbar -->
	<ul class="navbar-nav mr-auto">

		{foreach from=$menuData|sortby:'#Sort' item=menuItem}
			{assign var="rootID" value=$menuItem.Details.MenuBuilderID}

			{if $menuItem.HasChildren}
				<!-- nav-item dropdown -->
				<li class="nav-item dropdown">
					<a id="dropdown-{$rootID}" class="nav-link dropdown-toggle" href="#" title="navigation dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" role="button">{$menuItem.Details.DisplayText}</a>
					<!-- dropdown-menu -->
					<div class="dropdown-menu" aria-labelledby="dropdown-{$rootID}">

						{foreach from=$menuItem.Children|sortby:'#Sort' item=menuItemChild}
							<!-- dropdown-item -->
							<a class="dropdown-item" href="{$menuItemChild.Details.Link}" title="navigation link">
								{$menuItemChild.Details.DisplayText}
							</a>
						{/foreach}<!-- /$menuItem.Children menuItemChild -->

					</div><!-- /.dropdown-menu -->
				</li><!-- /.nav-item.dropdown -->

			{else}{*!-- $menuItem.HasChildren eq false --!*}

				<!-- nav-item -->
				<li class="nav-item">
					<a class="nav-link" href="{$menuItem.Details.Link}" title="navigation link">{$menuItem.Details.DisplayText}</a>
				</li>

			{/if}{*!-- /$menuItem.HasChildren --!*}
		{/foreach}<!-- /$menuData menuItem -->

	</ul><!-- /.navbar-nav -->


{* # Backup of generic/placeholder menu navigation #
	<!-- nav-item -->
	<li class="nav-item">
		<a class="nav-link" href="#" title="navigation link">Home</a>
	</li>

	<!-- nav-item dropdown -->
	<li class="nav-item dropdown">
		<a id="dropdown-4-1" class="nav-link dropdown-toggle" href="#" title="navigation dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" role="button">Dropdown1</a>
		<!-- dropdown-menu -->
		<div class="dropdown-menu" aria-labelledby="dropdown-4-1">
			<!-- dropdown-item -->
			<a class="dropdown-item" href="#" title="navigation link">Action</a>
			<!-- dropdown-item -->
			<a class="dropdown-item" href="#" title="navigation link">Another action</a>
			<!-- dropdown-item -->
			<a class="dropdown-item" href="#" title="navigation link">Something else here</a>
		</div><!-- /.dropdown-menu -->
	</li><!-- /.nav-item.dropdown -->

	<!-- nav-item dropdown -->
	<li class="nav-item dropdown">
		<a id="dropdown-4-2" class="nav-link dropdown-toggle" href="#" title="navigation dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" role="button">Dropdown2</a>
		<!-- dropdown-menu -->
		<div class="dropdown-menu" aria-labelledby="dropdown-4-2">
			<!-- dropdown-item -->
			<a class="dropdown-item" href="#" title="navigation link">Action</a>
			<!-- dropdown-item -->
			<a class="dropdown-item" href="#" title="navigation link">Another action</a>
			<!-- dropdown-item -->
			<a class="dropdown-item" href="#" title="navigation link">Something else here</a>
		</div><!-- /.dropdown-menu -->
	</li><!-- /.nav-item.dropdown -->

	<!-- nav-item -->
	<li class="nav-item">
		<a class="nav-link" href="/contact/" title="navigation link">Contact</a>
	</li>
*}

{/strip}