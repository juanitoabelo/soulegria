{include file="/core/back/backheader.tpl"}
	{strip}
	
	<div class="ja-megamenu clearfix" id="ja-megamenu" style="background-image: url({$THEFULLURL}templates/ja_nex/themes/blue/css/menu/bg_back_c.png);background-repeat: repeat-x;margin-bottom: 6px;padding-bottom: 0px;">
		<ul class="megamenu level0">
			<li  class="mega first ">
				<a onclick='return doHelper("SearchAdForm","Ad","outer_content",1,"",0);' href="#"  class="mega first " id="menu435" title="Search Ads"><span class="menu-title">Search Ads</span></a>
			</li>
			<li  class="mega ">
				<a onclick='return doHelper("AddAdForm","Ad","outer_content",1,"",0);' href="#"  class="mega" id="menu506" title="Add Ad"><span class="menu-title">Add Ad</span></a>
			</li>
			<li style="float:right;" class="mega last ">
				<a href="{$THEFULLURL}login/&logout=1" class="mega last " style="border-left: 1px solid #769ed4;border-right:none;" id="menu675" title="Login"><span class="menu-title">Logout</span></a>
			</li>
		</ul>
	</div>
	
	<form id='AddAdForm' name='AddAdForm'>
		<input type='hidden' id='Action' name='Action' value='viewadd' />
	</form>
	<form id='SearchAdForm' name='SearchAdForm'>
		<input type='hidden' id='Action' name='Action' value='viewsearch' />
	</form>

	<div style='padding-left:20px;'>
	
		<div class="clear"></div>
		
		<div id='outer_content'>
		
			{include file="/core/back/viewsearchads.tpl"}
		
		</div>
		<br /><br />
	
	</div>
    {/strip}
{include file="/core/back/backfooter.tpl"}