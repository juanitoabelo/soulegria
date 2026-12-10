{strip}
      {if $showStates == true}
        {*<!-- ===== GEOCAT PARENT SIDEBAR WIDGETS ===== -->
        <!-- *ALL edited in /config/dev/widget.inc.php* -->*}
        {if $GeoCatPSidebarForm != ''}
          {include file=$GeoCatPSidebarForm}
        {/if}
        {if $GeoCatPSidebarDisplayOne != ''}
          {include file=$GeoCatPSidebarDisplayOne}
        {/if}
        {if $GeoCatPSidebarDisplayTwo != ''}
          {include file=$GeoCatPSidebarDisplayTwo}
        {/if}
        {if $GeoCatPSidebarDisplayThree != ''}
          {include file=$GeoCatPSidebarDisplayThree}
        {/if}
      {/if}
      {if $showCities == true}
      
        {*<!-- ===== GEOCAT STATE SIDEBAR WIDGETS ===== -->
        <!-- *ALL edited in /config/dev/widget.inc.php* -->*}
        {if $GeoCatSSidebarForm != ''}
          {include file=$GeoCatSSidebarForm}
        {/if}
        {if $GeoCatSSidebarDisplayOne != ''}
          {include file=$GeoCatSSidebarDisplayOne}
        {/if}
        {if $GeoCatSSidebarDisplayTwo != ''}
          {include file=$GeoCatSSidebarDisplayTwo}
        {/if}
        {if $GeoCatSSidebarDisplayThree != ''}
          {include file=$GeoCatSSidebarDisplayThree}
        {/if}
      {/if}
      {if $showStates == false}
        {if $showCities == false}
        
          {*<!-- ===== GEOCAT CITY SIDEBAR WIDGETS ===== -->
          <!-- *ALL edited in /config/dev/widget.inc.php* -->*}
          {if $GeoCatCSidebarForm != ''}
            {include file=$GeoCatCSidebarForm}
          {/if}
          {if $GeoCatCSidebarDisplayOne != ''}
            {include file=$GeoCatCSidebarDisplayOne}
          {/if}
          {if $GeoCatCSidebarDisplayTwo != ''}
            {include file=$GeoCatCSidebarDisplayTwo}
          {/if}
          {if $GeoCatCSidebarDisplayThree != ''}
            {include file=$GeoCatCSidebarDisplayThree}
          {/if}
        {/if}
      {/if}
{/strip}