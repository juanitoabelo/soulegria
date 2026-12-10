<?php /* Smarty version Smarty3-RC3, created on 2020-10-02 13:53:49
         compiled from "/var/www/html/canopy/views/templates/custom/front/footerdemo.tpl" */ ?>
<?php /*%%SmartyHeaderCode:14967154865f77854d29a362-66560007%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '790aac2dd05b0882bf371edc686b2890b2f84b1f' => 
    array (
      0 => '/var/www/html/canopy/views/templates/custom/front/footerdemo.tpl',
      1 => 1601668425,
    ),
  ),
  'nocache_hash' => '14967154865f77854d29a362-66560007',
  'function' => 
  array (
  ),
  'has_nocache_code' => false,
)); /*/%%SmartyHeaderCode%%*/?>
</main><!-- /#main-container --><!-- #scroll-up button --><a id="scroll-up" class="" href="javascript:void(0)" name="scroll-up button"><i class="fal fa-angle-up"></i></a><!-- Linked javascript -->    <script type="text/javascript" src="/assets/js/vendor.bundle.min.js" async></script><script type="text/javascript" src="https://kit.fontawesome.com/a811e8ed39.js" async></script><script type="text/javascript" src="https://www.google.com/recaptcha/api.js" async defer></script><!-- Inline javascript -->
		<script type="text/javascript">
			// go back button - add onclick="goBack()" to link element
			function goBack(){window.history.back();}
		</script>
		<script type="text/javascript">
			// #scroll-up button
			function show_hide_scroll_top(){if($(window).scrollTop()>$(window).height()*2){$("#scroll-up").addClass("show")}else{$("#scroll-up").removeClass("show")}}$("#scroll-up").click(function(){$("html, body").animate({scrollTop:0},800)});$(document).ready(function(){show_hide_scroll_top()});$(window).scroll(function(){show_hide_scroll_top()});
		</script>
		<script type="text/javascript">
			// Script for smooth scroll
			$('a[href*="#"]').not('[href="#"]').not('a.nav-link').not('[data-toggle]').not('[data-dismiss]').not('[data-slide]').click(function(event) {
			if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
			var target = $(this.hash); target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
			if (target.length) {event.preventDefault(); $('html,body').animate( {scrollTop: target.offset().top -60}, 1000, 'swing', function() {
			var $target = $(target); $target.focus(); if ($target.is(":focus")) {return false;} else {$target.attr('tabindex','-1'); $target.focus();};});}}});
		</script>
    <script type="text/javascript">
      // Script for lazyloading backround image
      document.addEventListener("DOMContentLoaded", function() {var lazyBackgrounds = [].slice.call(document.querySelectorAll(".lazyback"));if ("IntersectionObserver" in window) {let lazyBackgroundObserver = new IntersectionObserver(function(entries, observer) {entries.forEach(function(entry) {if (entry.isIntersecting) {entry.target.classList.add("visible");lazyBackgroundObserver.unobserve(entry.target);}});}); lazyBackgrounds.forEach(function(lazyBackground) {lazyBackgroundObserver.observe(lazyBackground);});}});
    </script>
    <script type="text/javascript">
      // Script for lazyloading local video
      document.addEventListener("DOMContentLoaded", function() {var lazyVideos = [].slice.call(document.querySelectorAll("video.lazyVid"));
      if ("IntersectionObserver" in window) {var lazyVideoObserver = new IntersectionObserver(function(entries, observer) {
      entries.forEach(function(video) {if (video.isIntersecting) {for (var source in video.target.children) {var videoSource = video.target.children[source]; if (typeof videoSource.tagName === "string" && videoSource.tagName === "SOURCE") {videoSource.src = videoSource.dataset.src;}} video.target.load();video.target.classList.remove("lazyVid");lazyVideoObserver.unobserve(video.target);}});});
      lazyVideos.forEach(function(lazyVideo) {lazyVideoObserver.observe(lazyVideo);});}});
    </script>
		<script type="text/javascript">
			// script for alert popup and same page refresh on form submit
			$('form.return_stay').submit(function(){var c = confirm('Your input will be submitted, thank you!');return c;});
		</script>
		<script type="text/javascript">
			// Script for phone# form input format
			$('input[type="tel"]').keyup(function(){$(this).val(function(a,b){return b.replace(/^(\+1-)|(\+1)/,"")});$(this).val(function(a,b){return b.replace(/\((\d{3})\)\s+(\d{3})-(\d{4})/,"$1-$2-$3")});$(this).val(function(a,b){return b.replace(/\((\d{3})\)(\d{3})-(\d{4})/,"$1-$2-$3")});$(this).val(function(a,b){return b.replace(/\((\d{3})\)(\d{3})(\d{4})/,"$1-$2-$3")});$(this).val(function(a,b){return b.replace(/(\d{3})-(\d{3})(\d{4})/,"$1-$2-$3")});$(this).val(function(a,b){return b.replace(/(\d{3})(\d{3})(\d{4})/,"$1-$2-$3")})}).trigger("keyup");
		</script>
		<script type="text/javascript">
			// script for required attribute on form fields
			$(function(){
				$('input:required').each(function(){var inputPlaceholder = $(this).attr('placeholder');var inputMaxlength = $(this).attr('maxlength');$(this).attr('placeholder', inputPlaceholder + ' *');if (inputMaxlength != undefined){$(this).attr('title', 'The ' + inputPlaceholder + ' field is required and has max of ' + inputMaxlength + ' characters');}else{$(this).attr('title', 'The ' + inputPlaceholder + ' field is required');}});
				$('select:required').each(function(){var selectName = $(this).attr('name');$(this).attr('title', 'The ' + selectName + ' field is required');});
				$('textarea').each(function(){var textareaMaxlength = $(this).attr('maxlength');if (textareaMaxlength != undefined) {$(this).attr('title', 'This field has max of ' + textareaMaxlength + ' characters');}});
			});
		</script>
    </body></html>