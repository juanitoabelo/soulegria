/*! listnav.js for Geocategory region directory navigation */

(function(){var dep={"jQuery":"http://code.jquery.com/jquery-latest.min.js"};var init=function(){(function(jQuery){jQuery.fn.idTabs=function(){var s={};for(var i=0;i<arguments.length;++i){var a=arguments[i];switch(a.constructor){case Object:jQuery.extend(s,a);break;case Boolean:s.change=a;break;case Number:s.start=a;break;case Function:s.click=a;break;case String:if(a.charAt(0)=='.')s.selected=a;else if(a.charAt(0)=='!')s.event=a;else s.start=a;break;};}if(typeof s['return']=="function")s.change=s['return'];return this.each(function(){jQuery.idTabs(this,s);});}
jQuery.idTabs=function(tabs,options){var meta=(jQuery.metadata)?jQuery(tabs).metadata():{};var s=jQuery.extend({},jQuery.idTabs.settings,meta,options);if(s.selected.charAt(0)=='.')s.selected=s.selected.substr(1);if(s.event.charAt(0)=='!')s.event=s.event.substr(1);if(s.start==null)s.start=-1;var showId=function(){if(jQuery(this).is('.'+s.selected))return s.change;var id="#"+this.href.split('#')[1];var aList=[];var idList=[];jQuery("a",tabs).each(function(){if(this.href.match(/#/)){aList.push(this);idList.push("#"+this.href.split('#')[1]);}});if(s.click&&!s.click.apply(this,[id,idList,tabs,s]))return s.change;for(i in aList)jQuery(aList[i]).removeClass(s.selected);for(i in idList)jQuery(idList[i]).hide();jQuery(this).addClass(s.selected);jQuery(id).show();return s.change;};var list=jQuery("a[href*='#']",tabs).unbind(s.event,showId).bind(s.event,showId);var test=false;if(typeof s.start=="number"&&(test=list.eq(s.start)).length);else if(typeof s.start=="string"&&(test=list.filter("[href*='#"+s.start+"']")).length);else if((test=list.filter(s.selected)).length);if(test)test.removeClass(s.selected.substr(1)).trigger(s.event);return s;};jQuery.idTabs.settings={start:0,change:false,click:null,selected:".selected",event:"!click"};jQuery.idTabs.version="2.0";jQuery(function(){jQuery(".idTabs").idTabs();});})(jQuery);};init();return;var check=function(o,s){s=s.split('.');while(o&&s.length)o=o[s.shift()];return o;};var head=document.getElementsByTagName("head")[0];var add=function(url){var s=document.createElement("script");s.type="text/javascript";s.src=url;head.appendChild(s);};var ok=true;for(d in dep){if(check(this,d))continue;ok=false;add(dep[d]);}if(ok)return init();var s=document.getElementsByTagName('script');add(s[s.length-1].src);})();

/*!
*
* jQuery listnav plugin
* Copyright (c) 2009 iHwy, Inc.
* Author: Jack Killpatrick
*
* Version 2.1 (08/09/2009)
* Requires jQuery 1.3.2, jquery 1.2.6 or jquery 1.2.x plus the jquery dimensions plugin
*
* Visit http://www.ihwy.com/labs/jquery-listnav-plugin.aspx for more information.
*
* Dual licensed under the MIT and GPL licenses:
*   http://www.opensource.org/licenses/mit-license.php
*   http://www.gnu.org/licenses/gpl.html
*
*/

(function(jQuery) {
	jQuery.fn.listnav = function(options) {
		var opts = jQuery.extend({}, jQuery.fn.listnav.defaults, options);
		var letters = ['_', 'a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm', 'n', 'o', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z', '-'];
		var firstClick = false;
		opts.prefixes = jQuery.map(opts.prefixes, function(n) { return n.toLowerCase(); });

		return this.each(function() {
			var jQuerywrapper, list, jQuerylist, jQueryletters, jQueryletterCount, id;
			id = this.id;
			jQuerywrapper = jQuery('#' + id + '-nav'); // user must abide by the convention: <ul id="myList"> for list and <div id="myList-nav"> for nav wrapper
			jQuerylist = jQuery(this);

			var counts = {}, allCount = 0, isAll = true, numCount = 0, prevLetter = '';

			function init() {
				jQuerywrapper.append(createLettersHtml());

				jQueryletters = jQuery('.ln-letters', jQuerywrapper).slice(0, 1); // will always be a single item
				if (opts.showCounts) jQueryletterCount = jQuery('.ln-letter-count', jQuerywrapper).slice(0, 1); // will always be a single item

				addClasses();
				addNoMatchLI();
				if (opts.flagDisabled) addDisabledClass();
				bindHandlers();

				if (!opts.includeAll) jQuerylist.show(); // show the list in case the recommendation for includeAll=false was taken

				// remove nav items we don't need
				//
				if (!opts.includeAll) jQuery('.all', jQueryletters).remove();
				if (!opts.includeNums) jQuery('._', jQueryletters).remove();
				if (!opts.includeOther) jQuery('.-', jQueryletters).remove();

				jQuery(':last', jQueryletters).addClass('ln-last'); // allows for styling a case where last item needs right border set (because items before that only have top, left and bottom so that border between items isn't doubled)
				
				if (jQuery.cookie && (opts.cookieName != null)) {
					var cookieLetter = jQuery.cookie(opts.cookieName);
					if (cookieLetter != null) opts.initLetter = cookieLetter;
				}

				// decide what to show first
				//
				if (opts.initLetter != '') {
					firstClick = true;
					jQuery('.' + opts.initLetter.toLowerCase(), jQueryletters).slice(0, 1).click(); // click the initLetter if there was one
				}
				else {
					if (opts.includeAll) jQuery('.all', jQueryletters).addClass('ln-selected'); // showing all: we don't need to click this: the whole list is already loaded
					else { // ALL link is hidden, click the first letter that will display LI's
						for (var i = ((opts.includeNums) ? 0 : 1); i < letters.length; i++) {
							if (counts[letters[i]] > 0) {
								firstClick = true;
								jQuery('.' + letters[i], jQueryletters).slice(0, 1).click();
								break;
							}
						}
					}
				}
			}

			// positions the letter count div above the letter links (so we only have to do it once: after this we just change it's left position via mouseover)
			//
			function setLetterCountTop() {
				jQueryletterCount.css({ top: jQuery('.a', jQueryletters).slice(0, 1).offset({ margin: false, border: true }).top - jQueryletterCount.outerHeight({ margin: true }) }); // note: don't set top based on '.all': it might not be visible
			}

			// adds a class to each LI that has text content inside of it (ie, inside an <a>, a <div>, nested DOM nodes, etc)
			//
			function addClasses() {
				var str, firstChar, firstWord, spl, jQuerythis, hasPrefixes = (opts.prefixes.length > 0);
				jQuery(jQuerylist).children().each(function() {
					jQuerythis = jQuery(this), firstChar = '', str = jQuery.trim(jQuerythis.text()).toLowerCase();
					if (str != '') {
						if (hasPrefixes) {
							spl = str.split(' ');
							if ((spl.length > 1) && (jQuery.inArray(spl[0], opts.prefixes) > -1)) {
								firstChar = spl[1].charAt(0);
								addLetterClass(firstChar, jQuerythis, true);
							}
						}
						firstChar = str.charAt(0);
						addLetterClass(firstChar, jQuerythis);
					}
				});
			}

			function addLetterClass(firstChar, jQueryel, isPrefix) {
				if (/\W/.test(firstChar)) firstChar = '-'; // not A-Z, a-z or 0-9, so considered "other"
				if (!isNaN(firstChar)) firstChar = '_'; // use '_' if the first char is a number
				jQueryel.addClass('ln-' + firstChar);

				if (counts[firstChar] == undefined) counts[firstChar] = 0;
				counts[firstChar]++;
				if (!isPrefix) allCount++;
			}

			function addDisabledClass() {
				for (var i = 0; i < letters.length; i++) {
					if (counts[letters[i]] == undefined) jQuery('.' + letters[i], jQueryletters).addClass('ln-disabled');
				}
			}

			function addNoMatchLI() {
				jQuerylist.append('<li class="ln-no-match" style="display:none">' + opts.noMatchText + '</li>');
			}

			function getLetterCount(el) {
				if (jQuery(el).hasClass('all')) return allCount;
				else {
					var count = counts[jQuery(el).attr('class').split(' ')[0]];
					return (count != undefined) ? count : 0; // some letters may not have a count in the hash
				}
			}

			function bindHandlers() {

				// sets the top position of the count div in case something above it on the page has resized
				//
				if (opts.showCounts) {
					jQuerywrapper.mouseover(function() {
						setLetterCountTop();
					});
				}

				// mouseover for each letter: shows the count above the letter
				//
				if (opts.showCounts) {
					jQuery('a', jQueryletters).mouseover(function() {
						var left = jQuery(this).position().left;
						var width = (jQuery(this).outerWidth({ margin: true }) - 1) + 'px'; // the -1 is to tweak the width a bit due to a seeming inaccuracy in jquery ui/dimensions outerWidth (same result in FF2 and IE6/7)
						var count = getLetterCount(this);
						jQueryletterCount.css({ left: left, width: width }).text(count).show(); // set left position and width of letter count, set count text and show it
					});

					// mouseout for each letter: hide the count
					//
					jQuery('a', jQueryletters).mouseout(function() {
						jQueryletterCount.hide();
					});
				}

				// click handler for letters: shows/hides relevant LI's
				//
				jQuery('a', jQueryletters).click(function() {
					jQuery('a.ln-selected', jQueryletters).removeClass('ln-selected');

					var letter = jQuery(this).attr('class').split(' ')[0];

					if (letter == 'all') {
						jQuerylist.children().show();
						jQuerylist.children('.ln-no-match').hide();
						isAll = true;
					} else {
						if (isAll) {
							jQuerylist.children().hide();
							isAll = false;
						} else if (prevLetter != '') jQuerylist.children('.ln-' + prevLetter).hide();

						var count = getLetterCount(this);
						if (count > 0) {
							jQuerylist.children('.ln-no-match').hide(); // in case it's showing
							jQuerylist.children('.ln-' + letter).show();
						}
						else jQuerylist.children('.ln-no-match').show();

						prevLetter = letter;
					}

					if (jQuery.cookie && (opts.cookieName != null)) jQuery.cookie(opts.cookieName, letter);


					jQuery(this).addClass('ln-selected');
					jQuery(this).blur();
					if (!firstClick && (opts.onClick != null)) opts.onClick(letter);
					else firstClick = false;
					return false;
				});
			}

			// creates the HTML for the letter links
			//	
			function createLettersHtml() {
				var html = [];
				for (var i = 1; i < letters.length; i++) {
					if (html.length == 0) html.push('<a class="all" href="#">ALL</a><a class="_" href="#">0-9</a>');
					html.push('<a class="' + letters[i] + '" href="#">' + ((letters[i] == '-') ? '...' : letters[i].toUpperCase()) + '</a>');
				}
				return '<div class="ln-letters">' + html.join('') + '</div>' + ((opts.showCounts) ? '<div class="ln-letter-count" style="display:none; position:absolute; top:0; left:0; width:20px;">0</div>' : ''); // the styling for ln-letter-count is to give us a starting point for the element, which will be repositioned when made visible (ie, should not need to be styled by the user)
			}

			init();
		});
	};

	jQuery.fn.listnav.defaults = {
		initLetter: '',
		includeAll: true,
		incudeOther: false,
		includeNums: false,
		flagDisabled: true,
		noMatchText: 'No matching entries',
		showCounts: false,
		cookieName: null,
		onClick: null,
		prefixes: []
	};
})(jQuery);