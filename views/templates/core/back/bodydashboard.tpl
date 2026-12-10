{include file="/core/back/backheader.tpl"}
{strip}

  <!--== Image/Quote Of The Day ==-->
  <div class="profile-wrapper">
    <div class="profile">
      <div class="profile-header">
        <div class="profile-cover">
          <div class="full-section-overlay-color"></div>
          <div class="profile-container">
            <div class="profile-card">
              <div class="profile-overview">

                <h1 class="profile-name fntsz32">
                  <span class="disp-b mgb10">{$smarty.now|date_format:'%B %e'}</span>
                  <span class="disp-b pos-rel fntsz38 texttrans-l mgb15" style="left:-3px">{$smarty.now|date_format:'%l:%M%p'}</span>
									<i>
									<!-- AM Settings -->
									{if ($smarty.now|date_format:'%p' == 'AM') and $smarty.now|date_format:'%l' >= '1' and $smarty.now|date_format:'%l' <= '4'}Good Morning {$userName}, Working Late? or Early?
									
									{elseif ($smarty.now|date_format:'%p' == 'AM') and $smarty.now|date_format:'%l' >= '5'}Good Morning {$userName}
									
									{elseif ($smarty.now|date_format:'%p' == 'AM') and $smarty.now|date_format:'%l' == '12'}Good Morning {$userName}.. Or Evening..??
									<!-- PM Settings -->
									{elseif ($smarty.now|date_format:'%p' == 'PM') and $smarty.now|date_format:'%l' == '12'}Good Afternoon {$userName}
									
									{elseif ($smarty.now|date_format:'%p' == 'PM') and $smarty.now|date_format:'%l' <= '5'}Good Afternoon {$userName}
									
									{elseif ($smarty.now|date_format:'%p' == 'PM') and $smarty.now|date_format:'%l' >= '6' and $smarty.now|date_format:'%l' <= '8'}Good Evening {$userName}
									
									{elseif ($smarty.now|date_format:'%p' == 'PM') and $smarty.now|date_format:'%l' >= '9' and $smarty.now|date_format:'%l' <= '11'}Good Evening {$userName}, Working Late?
									
									{else}Hello {$userName}
									{/if}
									</i>
                </h1>

                <hr />

                <div class="dailyQuote">
                  <script type="text/javascript" src="https://www.brainyquote.com/link/quotebr.js"></script>
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div><!-- /image/quote -->

  <!--== Begin Dashboard Page ==-->
  <div id="outer_content" class="mgb100">

    {include file="/core/back/viewdashwelcome.tpl"}

  </div>
{/strip}
{include file="/core/back/backfooter.tpl"}