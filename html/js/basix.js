jQuery(document).ready(function($){

	// Smooth Scroll
	if ( $('body').not('.safari') ) {
		function ssc_init(){if(document.body){var e=document.body,s=document.documentElement,c=window.innerHeight,t=e.scrollHeight;if(ssc_root=document.compatMode.indexOf("CSS")>=0?s:e,ssc_activeElement=e,ssc_initdone=!0,top!=self)ssc_frame=!0;else if(t>c&&(e.offsetHeight<=c||s.offsetHeight<=c)&&(ssc_root.style.height="auto",ssc_root.offsetHeight<=c)){var r=document.createElement("div");r.style.clear="both",e.appendChild(r)}ssc_fixedback||(e.style.backgroundAttachment="scroll",s.style.backgroundAttachment="scroll"),ssc_keyboardsupport&&ssc_addEvent("keydown",ssc_keydown)}}function ssc_scrollArray(e,s,c,t){if(t||(t=1e3),ssc_directionCheck(s,c),ssc_que.push({x:s,y:c,lastX:0>s?.99:-.99,lastY:0>c?.99:-.99,start:+new Date}),!ssc_pending){var r=function(){for(var o=+new Date,n=0,a=0,i=0;i<ssc_que.length;i++){var l=ssc_que[i],_=o-l.start,u=_>=ssc_animtime,d=u?1:_/ssc_animtime;ssc_pulseAlgorithm&&(d=ssc_pulse(d));var f=l.x*d-l.lastX>>0,m=l.y*d-l.lastY>>0;n+=f,a+=m,l.lastX+=f,l.lastY+=m,u&&(ssc_que.splice(i,1),i--)}if(s){var h=e.scrollLeft;e.scrollLeft+=n,n&&e.scrollLeft===h&&(s=0)}if(c){var p=e.scrollTop;e.scrollTop+=a,a&&e.scrollTop===p&&(c=0)}s||c||(ssc_que=[]),ssc_que.length?setTimeout(r,t/ssc_framerate+1):ssc_pending=!1};setTimeout(r,0),ssc_pending=!0}}function ssc_wheel(e){ssc_initdone||ssc_init();var s=e.target,c=ssc_overflowingAncestor(s);if(!c||e.defaultPrevented||ssc_isNodeName(ssc_activeElement,"embed")||ssc_isNodeName(s,"embed")&&/\.pdf/i.test(s.src))return!0;var t=e.wheelDeltaX||0,r=e.wheelDeltaY||0;t||r||(r=e.wheelDelta||0),Math.abs(t)>1.2&&(t*=ssc_stepsize/120),Math.abs(r)>1.2&&(r*=ssc_stepsize/190),ssc_scrollArray(c,-t,-r),e.preventDefault()}function ssc_keydown(e){var s=e.target,c=e.ctrlKey||e.altKey||e.metaKey;if(/input|textarea|embed/i.test(s.nodeName)||s.isContentEditable||e.defaultPrevented||c)return!0;if(ssc_isNodeName(s,"button")&&e.keyCode===ssc_key.spacebar)return!0;var t,r=0,o=0,n=ssc_overflowingAncestor(ssc_activeElement),a=n.clientHeight;switch(n==document.body&&(a=window.innerHeight),e.keyCode){case ssc_key.up:o=-ssc_arrowscroll;break;case ssc_key.down:o=ssc_arrowscroll;break;case ssc_key.spacebar:t=e.shiftKey?1:-1,o=-t*a*.9;break;case ssc_key.pageup:o=.9*-a;break;case ssc_key.pagedown:o=.9*a;break;case ssc_key.home:o=-n.scrollTop;break;case ssc_key.end:var i=n.scrollHeight-n.scrollTop-a;o=i>0?i+10:0;break;case ssc_key.left:r=-ssc_arrowscroll;break;case ssc_key.right:r=ssc_arrowscroll;break;default:return!0}ssc_scrollArray(n,r,o),e.preventDefault()}function ssc_mousedown(e){ssc_activeElement=e.target}function ssc_setCache(e,s){for(var c=e.length;c--;)ssc_cache[ssc_uniqueID(e[c])]=s;return s}function ssc_overflowingAncestor(e){var s=[],c=ssc_root.scrollHeight;do{var t=ssc_cache[ssc_uniqueID(e)];if(t)return ssc_setCache(s,t);if(s.push(e),c===e.scrollHeight){if(!ssc_frame||ssc_root.clientHeight+10<c)return ssc_setCache(s,document.body)}else if(e.clientHeight+10<e.scrollHeight&&(overflow=getComputedStyle(e,"").getPropertyValue("overflow"),"scroll"===overflow||"auto"===overflow))return ssc_setCache(s,e)}while(e=e.parentNode)}function ssc_addEvent(e,s,c){window.addEventListener(e,s,c||!1)}function ssc_removeEvent(e,s,c){window.removeEventListener(e,s,c||!1)}function ssc_isNodeName(e,s){return e.nodeName.toLowerCase()===s.toLowerCase()}function ssc_directionCheck(e,s){e=e>0?1:-1,s=s>0?1:-1,(ssc_direction.x!==e||ssc_direction.y!==s)&&(ssc_direction.x=e,ssc_direction.y=s,ssc_que=[])}function ssc_pulse_(e){var s,c,t;return e*=ssc_pulseScale,1>e?s=e-(1-Math.exp(-e)):(c=Math.exp(-1),e-=1,t=1-Math.exp(-e),s=c+t*(1-c)),s*ssc_pulseNormalize}function ssc_pulse(e){return e>=1?1:0>=e?0:(1==ssc_pulseNormalize&&(ssc_pulseNormalize/=ssc_pulse_(1)),ssc_pulse_(e))}var ssc_framerate=150,ssc_animtime=500,ssc_stepsize=150,ssc_pulseAlgorithm=!0,ssc_pulseScale=6,ssc_pulseNormalize=1,ssc_keyboardsupport=!0,ssc_arrowscroll=50,ssc_frame=!1,ssc_direction={x:0,y:0},ssc_initdone=!1,ssc_fixedback=!0,ssc_root=document.documentElement,ssc_activeElement,ssc_key={left:37,up:38,right:39,down:40,spacebar:32,pageup:33,pagedown:34,end:35,home:36},ssc_que=[],ssc_pending=!1,ssc_cache={};setInterval(function(){ssc_cache={}},1e4);var ssc_uniqueID=function(){var e=0;return function(s){return s.ssc_uniqueID||(s.ssc_uniqueID=e++)}}();$.browser.chrome=/chrome/.test(navigator.userAgent.toLowerCase()),$.browser.chrome&&(ssc_addEvent("mousedown",ssc_mousedown),ssc_addEvent("mousewheel",ssc_wheel),ssc_addEvent("load",ssc_init));
	}

	// Mobile Nav
	$('.mobile-bar ul li').each(function (index, element) {
		if ($(element).children().length === 3) {
			$(this).children('span').addClass('navmob-sub-menu').html('<i class="icon-down-open-mini"></i>');
		}
	});
	$('.mobile-bar ul li .navmob-sub-menu').click(function(){
		$(this).next().next().slideToggle(300);
		if ($(this).children().hasClass('icon-down-open-mini')){
			$(this).children().removeClass('icon-down-open-mini').addClass('icon-up-open-mini');
		} else {
			$(this).children().removeClass('icon-up-open-mini').addClass('icon-down-open-mini');
		}
	});

	// Off Canvas
	var SidebarMenuEffects = (function() {

		function hasParentClass( e, classname ) {
			if(e === document) return false;
			if( classie.has( e, classname ) ) {
				return true;
			}
			return e.parentNode && hasParentClass( e.parentNode, classname );
		}

		// http://coveroverflow.com/a/11381730/989439
		function mobilecheck() {
			var check = false;
			(function(a){if(/(android|ipad|playbook|silk|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino/i.test(a)||/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(a.substr(0,4)))check = true})(navigator.userAgent||navigator.vendor||window.opera);
			return check;
		}

		function init() {

			var container = document.getElementById( 'body-maha' ),
			body = document.body,
			buttons = Array.prototype.slice.call( document.querySelectorAll( '#top-mobile-wrapper ul li a' ) ),
			// event type (if mobile use touch events)
			eventtype = mobilecheck() ? 'touchstart' : 'click',
			resetMenu = function() {
				classie.remove( container, 'st-menu-open' );
				classie.remove( body, 'canvas-on' );
			},
			bodyClickFn = function(evt) {
				if( !hasParentClass( evt.target, 'mobile-bar' ) ) {
					resetMenu();
					document.removeEventListener( eventtype, bodyClickFn );
				}
			};

			buttons.forEach( function( el, i ) {
				var effect ='st-effect-4';

				el.addEventListener( eventtype, function( ev ) {
					ev.stopPropagation();
					ev.preventDefault();
					container.className = 'body-maha'; // clear
					classie.add( container, effect );
					setTimeout( function() {
						classie.add( container, 'st-menu-open' );
						classie.add( body, 'canvas-on' );
					}, 25 );
					document.addEventListener( eventtype, bodyClickFn );
				});
			});

			document.getElementById('close-mobile-bar').onclick=function(){
				resetMenu();
				document.removeEventListener( eventtype, bodyClickFn );
			};
		}

		init();

	})();

	$('body.ie #top-mobile-wrapper ul li a').click( function(){
		$('body.ie').addClass('canvas-on');
		$('body.ie .body-maha').addClass('st-menu-open');
	});

	// Search Header
	$('.open-search-form').click(function(){
		$('.main-nav-bar').addClass('search-form');
		$('#main-search-form').fadeIn(200);
		$('#main-search-form .search-field').focus();
	});
	$('.close-search-form').click(function(){
		$('#main-search-form').fadeOut(200);
		$('.main-nav-bar').removeClass('search-form');
	});

	// Main Menu
	$('.main-ul-nav li .nav-sub-menus').not($('.nav-sub-wrap .nav-sub-menus')).wrap('<div class="nsw" />');
	$('.main-ul-nav li .nav-sub-wrap .nsw').each(function (index, element) {
		if ($(element).children().length === 1) {
			if ($(element).children().attr('class') == 'nav-sub-menus') {
				$(element).parents('li').addClass('ord-nav-offset');
				$(element).parent().addClass('ord-nav').removeClass('container');
				$(element).removeClass('row');
			} else {
				$(element).addClass('mm-full');
			}
		}

		if ($(element).children().length === 0) {$(element).parent().remove();}

		if ($(element).children().length === 2) {
			$(element).find('.nav-sub-posts').addClass('col-sm-9');
			$(element).find('.nav-sub-menus').addClass('col-sm-3').insertBefore( $(element).find('.nav-sub-posts') );
			$(element).find('.nav-sub-menus:not(:first-child)').remove();
		}
	});

	$('.main-ul-nav li').each( function (index, element) {
		var sub_ord_i = 'icon-right-open-mini';
		if ($(element).children('.nav-sub-wrap').length > 0) {
			if ( $(element).parent().parent().hasClass('main-ul-nav') ){
				sub_ord_i = 'icon-down-open-mini';
			} else {
				sub_ord_i = 'icon-right-open-mini';
			}
		$(element).children('a').append('<span class="sub-ord-nav"> <i class="'+sub_ord_i+'"></i> </span>');
		}
	});

	$('.main-ul-nav li').mouseenter(function() {
		$(this).find('> .nav-sub-wrap').show().animate({opacity:1},130);
	}).mouseleave(function() {
		$(this).find('> .nav-sub-wrap').animate({opacity:0},130).hide();
	});

	// Moz Slider
	$('.wrap-moz-item').mouseenter(function(){
		$(this).find('.zoom-it .detail').addClass('zoom-detail').prependTo($(this)).animate({'padding-bottom':23},230);
	}).mouseleave(function(){
		$(this).find('.zoom-detail').animate({'padding-bottom':17},230,function(){
			$(this).appendTo($(this).next('.zoom-it')).removeClass('zoom-detail');
		});
	});

	// Moz Clicked
	var isDragging = false;
	$(".moz-item").mousedown(function(e) {
		// isDragging = false;
		// console.log(e);
		$(window).mousemove(function(e) {
			isDragging = true;
			console.log(isDragging);
			$(window).unbind("mousemove");
		});
	}).mouseup(function(e) {
		console.log(e.which);
		if (e.which === 1) {
			var wasDragging = isDragging;
			isDragging = false;
			$(window).unbind("mousemove");
			if (!wasDragging) {
				window.location.href = $(this).find('.detail a.moz-url').attr('href');
			}
		}
	});

	// Scroll to TOP Action
	var scroll_move = false,
		off_canvas = $('#off-canvas-body'),
		main_nav_bar = $('#main-nav-bar'),
		main_nav_offset = $(main_nav_bar).offset().top,
        main_nav_height = $(main_nav_bar).outerHeight();
        admin_bar = 0;

    if ($('#wpadminbar').length > 0) {  admin_bar = 28; }

	$(document).bind('mousewheel DOMMouseScroll MozMousePixelScroll', function(e){
		if (scroll_move === false) {
			return;
		} else {
			scroll_move = false;
			$("html, body").stop();
		}
	});

	if (document.addEventListener){
		document.addEventListener('touchmove', function(e) {
			if (scroll_move === false) {
				return;
			} else {
				scroll_move = false;
				$("html, body").stop();
			}
		}, false);
	}

	$(window).scroll(function(){

		if ( $(main_nav_bar).css('display') != 'none' ) {
			if (main_nav_offset == 0) {
				main_nav_offset = $('.main-logo-ads-wrap').offset().top + $('.main-logo-ads-wrap').outerHeight();
			}
			if($(this).scrollTop() > main_nav_offset) {
				$(main_nav_bar).addClass('on-stuck');
				$('.on-stuck').css('margin-top' , admin_bar);
				$(off_canvas).css('margin-top', main_nav_height);

			} else { 
				$(main_nav_bar).css('margin-top', 0).removeClass('on-stuck'); 
				$(off_canvas).css('margin-top', 0);    
			}
		}

		if(scroll_move) { return; }

		if ($(this).scrollTop() > 400) {
			$('#scrolltop').addClass('scroll-up');
		} else {
			$('#scrolltop').removeClass('scroll-up');
		}

	});

	$('#scrolltop').click(function(){
		if(scroll_move) { return; }
		scroll_move = true;
		$('#scrolltop').removeClass('scroll-up');
		$("html, body").animate({ scrollTop: 0 }, {
			duration: 1200,
			easing:'easeInOutQuart',
			complete: function(){
				scroll_move = false;
			}
		});
		return false;
	});

	// Loop Blocked Posts Isotope
	var $el_block_2 = $('.el-block-1, .el-block-2, .el-block-4, .el-module-2');
	$el_block_2.imagesLoaded( function () {
		$el_block_2.isotope();

		$(window).smartresize(function() {
			$el_block_2.isotope('reLayout');
		}).trigger("resize");
	});

	// Single Post Layout Parallax
	$('.i-parallax').each(function(){
		var $bgobj = $(this); // assigning the object

		$(window).scroll(function() {

			// Put together our final background position
			if ($bgobj.hasClass('with-fp') ) {
				var yPos = ($(window).scrollTop() * 0.08); 
				var coords = '50% '+ (93-yPos) + '%';
			} else {
				var yPos = ($(window).scrollTop() * 0.13); 
				var coords = '50% '+ (80-yPos) + '%';
			}

			// Move the background
			$bgobj.css({ backgroundPosition: coords });
		}); 
	});

	// Review Circle
	$(".dial").knob();

	// Format Gallery
	if ($('.cover .cf-gallery').length) {

		var cfgallery_num = $('.cover .cf-gallery .cf-item').size();
		var currimg=0;

		function loadimg(){

			$('.cover').animate({ opacity: 1 }, 100,function(){

				//finished animating, minifade out and fade new back in           
				$('.cover').animate({ opacity: 0.2 }, 300,function(){

					currimg++;
					$(this).find('.cf-item').removeClass('active');
					$(this).find('.cf-item:eq('+(currimg-1)+')').addClass('active');

					if(currimg > cfgallery_num-1){ currimg=0; }

					var newimage = $('.cf-item.active img').attr('src');

					$(this).css("background-image", "url("+newimage+")"); 

					$(this).animate({ opacity: 1 }, 400,function(){ setTimeout(loadimg,5000); });

				});

			});

		}
		setTimeout(loadimg,5000);
	}

	// For Post Type Regular
	$('.mini-gallery').royalSlider({
		arrowsNav: true,
		arrowsNavAutoHide: false,
		fadeinLoadedSlide: false,
		controlNavigationSpacing: 0,
		imageScaleMode: 'fill',
		imageAlignCenter:false,
		blockLoop: true,
		loop: true,
		numImagesToPreload: 5,
		autoScaleSlider: true,
		transitionType: 'fade',
		keyboardNavEnabled: true,
		transitionSpeed: 900,
		autoPlay: {
			enabled: true,
			pauseOnHover: true,
			delay: 4700
		},
		block: {
			delay: 2500
		}
	});

	// Review Bar
	$('.maha-progress-bar').each(function(i){

		$(this).appear(function(){

			var percent = $(this).find('.bar').attr('data-width');
			var $that = $(this);

			$(this).find('.bar').animate({
				'width' : percent + '%'
			},1600, 'easeOutCirc' );

		//100% progress bar 
		if(percent == '100'){
			$that.find('.bar').addClass('full');
		}

		});

	});

	// Play the Video Button - Hover
	$('.play-the-media').hover(function(){ $('.cover').animate({opacity:0.7},300); }, function(){ $('.cover').animate({opacity:1},300); });
	$('.play-the-media').click(function(){ 
		var media_url = $(this).attr('data-media');
		$('.cover').animate({'bottom':'-1000px'},500).hide(300).animate({'bottom':'0px'});

		$(this).animate({opacity:0},300).hide(300);

		if ( $(this).hasClass('video') ) {
			$('.player-wrap').show(900).find('.row .col-sm-12').append(media_url.replace(/(?:http:\/\/|https:\/\/)?(?:www\.)?(?:youtube\.com|youtu\.be)\/(?:watch\?v=)?(.+)/g, '<iframe width="1142" height="658" src="http://www.youtube.com/embed/$1" frameborder="0" allowfullscreen></iframe>').replace(/(?:http:\/\/|https:\/\/)?(?:www\.)?(?:vimeo\.com)\/(.+)/g, '<iframe src="//player.vimeo.com/video/$1" width="1142" height="658" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>')).animate({opacity:1},1100);
			$('.player-wrap' ).fitVids();
		} else if ( $(this).hasClass('audio') ) {
			$('.player-wrap').show(900);
			$.getJSON('http://soundcloud.com/oembed?callback=?',
				{format: 'js', url: media_url, iframe: true},
				function(data) {
					$('.player-wrap').find('.row .col-sm-12').append(data['html']);
				}
			)
		}
		$('.player-wrap').animate({opacity:1}, 700);
	});

	// Responsive Video 
	$( '.video-wrapper' ).fitVids();

	// Animate
	if ( $('.off-canvas-body').hasClass('animati-on') ) {
		$('.up-up, .up-up-child > div').data( 'appear-top-offset', 700 ).appear(function(){
			$(this).addClass('animated fadeInUp');
		});
	}

});