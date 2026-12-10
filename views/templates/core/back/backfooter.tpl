{strip}

        </div>
      </div>

      <!--=== BEGIN LAYOUT FOOTER ===-->
      <div class="layout-footer">
        <div class="layout-footer-body">
          <div class="row">
            <div class="col-xs-12">

              <!-- Copyright - Edited in /config/backheaderfooter.inc.php -->
              <p>
                <span>{$OurCompanyPlatform}</span>
                <span>
                  &nbsp;-&nbsp;Powered by&nbsp;
                  <a href="{$OurCompanyURL}" title="{$OurCompanyPlatform} | {$OurCompanyName}" target="_blank">
                  {$OurCompanyName}</a>
                  &nbsp;-&nbsp;</span><span class="disp-ib">&copy; 2012 - {$smarty.now|date_format:'%Y'}</span>
              </p>

              <!-- Version - Edited in /config/backheaderfooter.inc.php -->
              <span class="version">{$OurCompanyCDPVersion}</span>
            </div><!-- /col -->
          </div><!-- /row -->
        </div><!-- /layout-footer-body -->
      </div><!-- /layout-footer -->
    </div>

    <div class="theme">
      <div class="theme-panel theme-panel-collapsed">
        <div class="theme-panel-controls"></div>
        <div class="theme-panel-body">
          <div class="custom-scrollbar">
            <div class="custom-scrollbar-inner">
              <ul class="theme-settings">
                <li class="theme-settings-item">
                  <div class="theme-settings-label"></div>
                  <div class="theme-settings-switch">
                    <label class="switch switch-primary">
                      <input class="switch-input" type="checkbox" name="layout-sidebar-fixed" data-sync="true">
                      <span class="switch-track"></span>
                      <span class="switch-thumb"></span>
                    </label>
                  </div>
                </li>
              </ul>
              <hr class="theme-divider">
              <ul class="theme-variants">
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>

    {*$BackFooterJavascript*}<!-- Edited in /config/backheaderfooter.inc.php -->
    <!-- FontAwesome JS -->
    <script src="https://use.fontawesome.com/3effd3ce4e.js"></script>
    <!-- Javascript -->
    <script type="text/javascript" src="/rf-assets/js/vendorfooter.min.js"></script>

    <script type="text/javascript">
      {$footJS}
    </script>

  </body>
</html>
{/strip}