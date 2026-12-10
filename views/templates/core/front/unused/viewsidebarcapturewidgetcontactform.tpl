<div class='main-sidebar widgetSide-form col-xs-12 col-sm-12 col-md-3 col-lg-3 wow fadeInLeft' data-wow-delay='0.2s' itemscope='' itemtype='https://schema.org/WebPageElement'>
  <div class='widget widget-categories'>
    <h6 itemprop="name" class='heading-alt-style12 widget-title'>{$WidgFormTitle}</h6>
    <form novalidate="novalidate" class="{$Columns12}" action="/api/newleadform/" method="post" role="form">
      <div class="disp-n">
        <input name="CampaignID" type="hidden" value="1" />
        <input name="PublisherID" type="hidden" value="0" />
        <input name="SubID" type="hidden" value="formpage" />
        <input name="LandingPageID" type="hidden" value="0" />
        <input name="ReturnURL" type="hidden" value="{$WidgFormThanksURL}" />
        <input name="DoRecaptcha" type="hidden" value="{$WidgFormRecaptchaKey}" />
      </div>
      
      <!--Form input fields-->
      <p class="wpcf-Pname">Your First Name (required)<br />
        <span class="wpcf7-form-control-wrap your-name">
        <input class="wpcfWidth-name wpcf7-form-control wpcf7-text wpcf7-validates-as-required" type="text" autocomplete="on" name="FirstName" required />
        </span>
      </p>
      <p class="wpcf-Pname">Your Last Name (required)<br />
        <span class="wpcf7-form-control-wrap your-name">
        <input class="wpcfWidth-name wpcf7-form-control wpcf7-text wpcf7-validates-as-required" type="text" autocomplete="on" name="LastName" required />
        </span>
      </p>
      <p class="wpcf-Pemail">Your Email (required)<br />
        <span class="wpcf7-form-control-wrap your-email">
        <input class="wpcfWidth-email wpcf7-form-control wpcf7-text wpcf7-email wpcf7-validates-as-required wpcf7-validates-as-email" type="email" autocomplete="on" name="EmailAddress" required />
        </span>
      </p>
      <p class="wpcf-Pphone">Phone (required)<br />
        <span class="wpcf7-form-control-wrap your-name">
        <input class="wpcfWidth-phone wpcf7-form-control wpcf7-text wpcf7-validates-as-required" type="text" autocomplete="on" name="HomePhone" required />
        </span>
      </p>
      <p class="wpcf-Pmessage">Message<br />
        <span class="wpcf7-form-control-wrap your-message">
        <textarea class="wpcfWidth-message wpcf7-form-control wpcf7-textarea" type="text" name="comment" placeholder="Message..." rows="5" cols=""></textarea>
        </span>
      </p>
      <!--Google reCAPTCHA-->
      <div class="{$Columns12} pdl0 pdr0">
        <div class="recaptchaOuter">
          <div class="recaptchaInner">
            <div data-sitekey="{$WidgFormRecaptchaKey}" data-size="normal" data-theme="light" class="g-recaptcha" style="transform:scale(0.86);-webkit-transform:scale(0.86);transform-origin:0 0;-webkit-transform-origin:0 0;"></div>
          </div>
        </div>
      </div>
      <!--Submit button-->
      <p class="{$Columns4} wpcf-Pbutton">
        <input class="wpcfButton wpcf7-form-control wpcf7-submit" type="submit" value="send message" size="" />
        <img class="ajax-loader hidden" src="/img/ajax-loader.gif" alt="Sending ..." />
      </p><!--#Form input fields-->
      
      <div class="wpcf7-response-output wpcf7-display-none"></div>
    </form>
  </div>
</div>
<script type='text/javascript' src='https://www.google.com/recaptcha/api.js' async='async' defer='defer'></script>
