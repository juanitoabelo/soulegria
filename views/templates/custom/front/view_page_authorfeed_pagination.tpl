{strip}

	{if $hasNext or $prevPage gte 1}
	<nav class="section bg-light" aria-label="Blog listings page navigation">
		<h6 class="text-uppercase text-center font-600 mb-15">
			{if $hasNext}View More{else}View Previous{/if}
		</h6>
		<ul class="pagination justify-content-center mb-0">

			<!-- page #1 -->
			<!-- prev -->
			{if $hasNext and $prevPage eq 0}
				<li class="page-item disabled">
					<a class="page-link" href="javascript:void(0)" tabindex="-1" aria-disabled="true">
					<i class="fad fa-chevron-double-left mr-5"></i>Prev</a>
				</li>
				<!-- page #'s -->
				<li class="page-item active w-40px">
					<a class="page-link" href="{$authorDetails.AuthorURL}Articles/">1</a>
				</li>
				<li class="page-item w-40px">
					<a class="page-link" href="{$authorDetails.AuthorURL}Articles/page/{$nextPage}/">{$nextPage}</a>
				</li>
				<!-- next -->
				<li class="page-item">
					<a class="page-link" href="{$authorDetails.AuthorURL}Articles/page/{$nextPage}/">
					Next<i class="fad fa-chevron-double-right ml-5"></i></a>
				</li>
			{/if}<!-- /$hasNext and $prevPage eq 0 -->

			<!-- page #2 -->
			{if $prevPage eq 1}
				<!-- prev -->
				<li class="page-item">
					<a class="page-link" href="{$authorDetails.AuthorURL}Articles/">
					<i class="fad fa-chevron-double-left mr-5"></i>Prev</a>
				</li>
				<!-- page #'s -->
				<li class="page-item w-40px">
					<a class="page-link" href="{$authorDetails.AuthorURL}Articles/">{$prevPage}</a>
				</li>
				<li class="page-item active w-40px">
					<a class="page-link" href="{$authorDetails.AuthorURL}Articles/page/{$nextPage - 1}/">{$nextPage - 1}</a>
				</li>
				{if $hasNext eq 0}
				<!-- next -->
				<li class="page-item disabled">
					<a class="page-link" href="javascript:void(0)" tabindex="-1" aria-disabled="true">
					Next<i class="fad fa-chevron-double-right ml-5"></i></a>
				</li>
				{else}
				<li class="page-item w-40px">
					<a class="page-link" href="{$authorDetails.AuthorURL}Articles/page/{$nextPage}/">{$nextPage}</a>
				</li>
				<!-- next -->
				<li class="page-item">
					<a class="page-link" href="{$authorDetails.AuthorURL}Articles/page/{$nextPage}/">
					Next<i class="fad fa-chevron-double-right ml-5"></i></a>
				</li>
				{/if}<!-- /$hasNext eq 0 -->
			{/if}<!-- /$prevPage eq 1 -->

			<!-- page #3+ -->
			{if $prevPage gt 1}
				<!-- prev -->
				<li class="page-item">
					<a class="page-link" href="{$authorDetails.AuthorURL}Articles/page/{$prevPage}/">
					<i class="fad fa-chevron-double-left mr-5"></i>Prev</a>
				</li>
				<!-- page #'s -->
				<li class="page-item w-40px">
					<a class="page-link" href="{$authorDetails.AuthorURL}Articles/{if $prevPage eq 2}{else}page/{$prevPage - 1}/{/if}">
					{$prevPage - 1}</a>
				</li>
				<li class="page-item w-40px">
					<a class="page-link" href="{$authorDetails.AuthorURL}Articles/page/{$prevPage}/">{$prevPage}</a>
				</li>
				<li class="page-item active w-40px">
					<a class="page-link" href="{$authorDetails.AuthorURL}Articles/page/{$nextPage - 1}/">{$nextPage - 1}</a>
				</li>
				{if $hasNext}
				<li class="page-item w-40px">
					<a class="page-link" href="{$authorDetails.AuthorURL}Articles/page/{$nextPage}/">{$nextPage}</a>
				</li>
				<!-- next -->
				<li class="page-item">
					<a class="page-link" href="{$authorDetails.AuthorURL}Articles/page/{$nextPage}/">
					Next<i class="fad fa-chevron-double-right ml-5"></i></a>
				</li>
				{else}
				<!-- next -->
				<li class="page-item disabled">
					<a class="page-link" href="javascript:void(0)" tabindex="-1" aria-disabled="true">
					Next<i class="fad fa-chevron-double-right ml-5"></i></a>
				</li>
				{/if}<!-- /$hasNext -->
			{/if}<!-- /$prevPage gt 1 -->
		</ul>
	</nav>
	{/if}<!-- /$hasNext or $prevPage gte 1 -->
{/strip}