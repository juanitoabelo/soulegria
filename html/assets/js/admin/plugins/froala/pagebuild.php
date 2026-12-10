<?php

// get core include files, this includes all classes and configuration needed to run
require_once("../../../../../../controllers/core/core.class.php");

Yunk::auth();

$tempHash = time();

$yunkToken = '';
if (isset($_SESSION['YunkToken'])) {
	$yunkToken = $_SESSION['YunkToken'];
}

?>

! function(t, e) {
    "object" == typeof exports && "undefined" != typeof module ? module.exports = e() : "function" == typeof define && define.amd ? define(e) : t.FroalaPages = e()
}(this, function() {
    "use strict";
    var r = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function(t) {
            return typeof t
        } : function(t) {
            return t && "function" == typeof Symbol && t.constructor === Symbol && t !== Symbol.prototype ? "symbol" : typeof t
        },
        s = function(t, e) {
            if (!(t instanceof e)) throw new TypeError("Cannot call a class as a function")
        },
        n = function(t, e) {
            if ("function" != typeof e && null !== e) throw new TypeError("Super expression must either be null or a function, not " + typeof e);
            t.prototype = Object.create(e && e.prototype, {
                constructor: {
                    value: t,
                    enumerable: !1,
                    writable: !0,
                    configurable: !0
                }
            }), e && (Object.setPrototypeOf ? Object.setPrototypeOf(t, e) : t.__proto__ = e)
        },
        o = function(t, e) {
            if (!t) throw new ReferenceError("this hasn't been initialised - super() hasn't been called");
            return !e || "object" != typeof e && "function" != typeof e ? t : e
        },
        l = function() {
            function t() {
                s(this, t)
            }
            return t.createElement = function(t) {
                var e = document.createElement("DIV");
                return e.innerHTML = t, e.firstChild
            }, t.prepend = function(t, e) {
                t.firstChild ? t.insertBefore(e, t.firstChild) : t.append(e)
            }, t.append = function(t, e) {
                t.appendChild(e)
            }, t.after = function(t, e) {
                t.parentNode.insertBefore(e, t.nextSibling)
            }, t.before = function(t, e) {
                t.parentNode.insertBefore(e, t)
            }, t.remove = function(t) {
                t && t.parentNode && t.parentNode.removeChild(t)
            }, t.offset = function(t) {
                var e = t.getBoundingClientRect();
                return {
                    top: e.top,
                    left: e.left
                }
            }, t.outerHeight = function(t) {
                var e = 1 < arguments.length && void 0 !== arguments[1] && arguments[1],
                    i = t.offsetHeight;
                if (e) {
                    var n = getComputedStyle(t);
                    return i += parseInt(n.marginTop, 10) + parseInt(n.marginBottom, 10)
                }
                return i
            }, t.outerWidth = function(t) {
                var e = 1 < arguments.length && void 0 !== arguments[1] && arguments[1],
                    i = t.offsetWidth;
                if (e) {
                    var n = getComputedStyle(t);
                    return i += parseInt(n.marginLeft, 10) + parseInt(n.marginRight, 10)
                }
                return 0
            }, t.underscores = function(t) {
                return t.toLowerCase().split(" ").join("_")
            }, t.scrollTo = function(t) {
                t.scrollIntoView({
                    behavior: "smooth",
                    block: "end"
                })
            }, t.setDownloadCount = function(e, i) {
                e.pageToolbar.el.querySelectorAll(".fp-download-btn").forEach(function(t) {
                    e.opts.showDownloadCounter && t && (t.querySelector("span").innerText = "Downloads (" + i + ")")
                })
            }, t.setDownloadBtnsStatus = function(t, e, i) {
                t.pageToolbar.el.querySelectorAll(".fp-download-btn").forEach(function(t) {
                    t && (t.style.display = i ? "none" : "flex", e ? t.setAttribute("disabled", "disabled") : t.removeAttribute("disabled"))
                })
            }, t
        }(),
        t = function t(e) {
            s(this, t), this.page = e, this.events = e.events, this.doc = e.doc, this.opts = e.opts;
            for (var i = arguments.length, n = Array(1 < i ? i - 1 : 0), o = 1; o < i; o++) n[o - 1] = arguments[o];
            this.init.apply(this, n)
        },
        a = function(t) {
            function i() {
                return s(this, i), o(this, t.apply(this, arguments))
            }
            return n(i, t), i.prototype.init = function(t) {
                var e = this;
                this.designBlock = t, this.id = ++i.ID, this.el = l.createElement(t.render({
                    imagesDir: this.opts.designsImagesDir
                })), this.el.setAttribute("data-block-type", l.underscores(t.blockType)), this.el.setAttribute("data-id", this.id), this.events.on(this.el, "mouseenter", function() {
                    return e._mouseEnter()
                })
            }, i.prototype._mouseEnter = function() {
                this.events.emit("block.mouseenter", this)
            }, i
        }(t);
    a.ID = 0;
    var c = function(t) {
        function e() {
            return s(this, e), o(this, t.apply(this, arguments))
        }
        return n(e, t), e.prototype.init = function(t, e) {
            var i = this;
            this.el = document.createElement("IMG"), this.el.setAttribute("draggable", !0), this.blockType = t, this.template = e.template, this.image = e.image, this.el.setAttribute("src", "" + (this.opts.designsThumbsDir || "") + this.image), this.events.on(this.el, "click", function() {
                return i.click()
            }), this.events.on(this.el, "dragstart", function(t) {
                return i.dragstart(t)
            })
        }, e.prototype.click = function() {
            this.events.emit("designBlock.click", this)
        }, e.prototype.dragstart = function(t) {
            0 <= navigator.userAgent.search("Firefox") ? this.dragImage = l.createElement('<span><img src="' + this.el.src + '" height="50" /></span>') : this.dragImage = l.createElement('<img src="' + this.el.src + '" height="50" />'), this.dragImage.style.position = "absolute", l.append(this.page.body, this.dragImage), t.dataTransfer.setDragImage(this.dragImage, 0, 0), t.dataTransfer.setData("text/html", ""), this.events.emit("designBlock.willDrag", this)
        }, e.prototype.render = function(i) {
            return this.template.replace(/{{[a-zA-Z_]*}}/g, function(t) {
                var e = t.replace(/{|}/g, "").trim();
                return i[e]
            })
        }, e
    }(t);
    c.BLOCKS = {}, c.HEADER = "Headers", c.FOOTER = "Footers", c.Register = function(t, e, i) {
        c.BLOCKS[t] || (c.BLOCKS[t] = []), c.BLOCKS[t].push({
            template: e,
            image: i
        })
    };
    var p = 1,
        h = 2,
        e = 100,
        i = 1024,
        d = 768,
        f = 375,
        u = function(t) {
            function i() {
                return s(this, i), o(this, t.apply(this, arguments))
            }
            return n(i, t), i.prototype.init = function(t) {
                var e = this;
                if (this.props = i._[t], !this.props) throw new Error("A button with the name " + t + " could not be found");
                this._render(t), this.events.on(this.el, "click", function() {
                    return e._click()
                }), this.events.listen("button.refresh", function() {
                    return e._refresh()
                }), "loadhtml" === t && this.events.on(this.el.querySelector("#load_template"), "change", function(t) {
                    t.target.files.length && (e.page.uploadTemplate(t.target.files[0]), t.target.value = "")
                }), this.props.afterBuild && this.props.afterBuild.apply(this)
            }, i.prototype._refresh = function() {
                this.props.refresh && this.props.refresh.apply(this)
            }, i.prototype._render = function(t) {
                this.el = this.doc.createElement("BUTTON"), this.el.innerHTML = this.props.icon.template, this.el.classList.add("fp-btn", "fp-" + t + "-btn", "fr-btn-type-" + this.props.icon.type), this.el.setAttribute("title", this.props.title)
            }, i.prototype._click = function() {
                this.props.callback.apply(this), this.events.emit("button.refresh")
            }, i
        }(t);

    u.Register = function(t, e) {
        u._ || (u._ = {}), u._[t] = e
    }, u.Register("save", {
        title: "Save progress",
        icon: {
            type: "html",
            template: '<i class="fal fa-save mgr4"></i><span>Update Page Blocks</span>'
        },
        callback: function() {
            var obj = this.page.getHTML();
            obj.then(successCallback, failureCallback);
        }
    }), u.Register("edit", {
        title: "Edit Page Blocks",
        icon: {
            type: "html",
            template: '<i class="fas fa-edit"></i>'
        },
        callback: function() {
            this.page.setView(h), this.page.designsPanel.hide(), this.page.editor.enable()
        },
        refresh: function() {
            this.el.classList.toggle("fp-active", this.page.activeView === h)
        }
    }), u.Register("layout", {
        title: "View Page Blocks",
        icon: {
            type: "html",
            template: '<i class="fad fa-th-large"></i>'
        },
        callback: function() {
            this.page.setView(p), this.page.designsPanel.show()
        },
        refresh: function() {
            this.el.classList.toggle("fp-active", this.page.activeView === p)
        }
    }), u.Register("loadhtml", {
        title: "Upload HTML File",
        icon: {
            type: "html",
            template: '<label for="load_template"><i class="fas fa-upload"></i></label><input type="file" id="load_template" style="display:none" />'
        },
        callback: function() {},
        refresh: function() {
            this.el.classList.toggle("fp-active", !1)
        }
    }), u.Register("desktop", {
        title: "View Desktop Display",
        icon: {
            type: "html",
            template: '<i class="far fa-desktop"></i>'
        },
        callback: function() {
            this.page.screenSize = e, this.page.iframe.style.width = null, this.page.el.classList.remove("fp-view-small"), this.page.refreshIframeSize()
        },
        refresh: function() {
            this.el.classList.toggle("fp-active", this.page.screenSize === e)
        },
        afterBuild: function() {
            this.page.screenSize = e
        }
    }), u.Register("tablet_landscape", {
        title: "View Tablet Display (landscape)",
        icon: {
            type: "html",
            template: '<i class="far fa-tablet"></i>'
        },
        callback: function() {
            this.page.screenSize = i, this.page.iframe.style.width = i + "px", this.page.el.classList.add("fp-view-small"), this.page.refreshIframeSize()
        },
        refresh: function() {
            this.el.classList.toggle("fp-active", this.page.screenSize === i)
        }
    }), u.Register("tablet_portrait", {
        title: "View Tablet Display (portrait)",
        icon: {
            type: "html",
            template: '<i class="fas fa-tablet-alt"></i>'
        },
        callback: function() {
            this.page.screenSize = d, this.page.iframe.style.width = d + "px", this.page.el.classList.add("fp-view-small"), this.page.refreshIframeSize()
        },
        refresh: function() {
            this.el.classList.toggle("fp-active", this.page.screenSize === d)
        }
    }), u.Register("phone", {
        title: "View Mobile Display",
        icon: {
            type: "html",
            template: '<i class="fas fa-mobile-alt"></i>'
        },
        callback: function() {
            this.page.screenSize = f, this.page.iframe.style.width = f + "px", this.page.el.classList.add("fp-view-small"), this.page.refreshIframeSize()
        },
        refresh: function() {
            this.el.classList.toggle("fp-active", this.page.screenSize === f)
        }
    }), u.Register("download", {
        title: "Download HTML File",
        icon: {
            type: "html",
            template: '<span><i class="fas fa-download"></i> <span>Download HTML File</span></span>'
        },
        callback: function() {
            var o = this,
                t = !this.page.iframeBody.querySelector("[data-block-type]");
            t ? l.setDownloadBtnsStatus(this.page, t, !0) : this.page.getHTML().then(function(t) {
                o.page.sharewindow && o.page.sharewindow.show();
                var e = new Blob([t], {
                        type: "text/html"
                    }),
                    i = window.URL.createObjectURL(e),
                    n = document.createElement("a");
                n.href = i, n.download = "froala_design_blocks_website.html", n.click()
            }, function(t) {
                console.log(t)
            })
        }
    }), u.Register("moveUp", {
        title: "Move Up",
        icon: {
            type: "html",
            template: '<i class="fad fa-arrow-alt-from-bottom"></i>'
        },
        callback: function() {
            for (var t = this.page.activeBlock, e = t.el.previousSibling; e && (!e.classList || !e.classList.contains("fdb-block"));) e = e.previousSibling;
            window.a = e, window.b = t.el, e && l.before(e, t.el), this.page.activeView === h && l.scrollTo(t.el), this.page.blockToolbar.hide(), this.page.blockToolbar.refreshPosition()
        },
        refresh: function() {
            if (this.page.activeBlock) {
                this.el.classList.toggle("fp-hidden", 0 <= [c.HEADER, c.FOOTER].indexOf(this.page.activeBlock.designBlock.blockType));
                for (var t = this.page.activeBlock.el.previousSibling; t && (!t.classList || !t.classList.contains("fdb-block"));) t = t.previousSibling;
                t ? (this.el.classList.remove("fp-disabled"), this.el.removeAttribute("disabled")) : (this.el.classList.add("fp-disabled"), this.el.setAttribute("disabled", "disabled"))
            }
        }
    }), u.Register("remove", {
        title: "Remove/Delete",
        icon: {
            type: "html",
            template: '<i class="fas fa-trash-alt"></i>'
					},
					callback: function() {
							if (this.page.activeBlock && confirm("Are you sure you want to remove this design block?")) {
									var e = this.page.activeBlock;
									this.page.blockToolbar.hide(), l.remove(e.el), this.page.editor.FroalaEditor && this.page.editor.FroalaEditor.INSTANCES.forEach(function(t) {
											e.el.contains(t.$oel.get(0)) && t.popups && t.popups.hideAll()
									}), this.page.refreshBlocks()
							}
					},
					afterBuild: function() {
							this.el.classList.add("fp-remove-btn")
					}
			});

    var g = function(t) {
            function e() {
                return s(this, e), o(this, t.apply(this, arguments))
            }
            return n(e, t), e.prototype.init = function() {
                this.el = this.doc.createElement("DIV"), this.el.classList.add("fp-block-toolbar"), l.append(this.page.body, this.el), this._addButtons(), this._initEvents()
            }, e.prototype._initEvents = function() {
                var e = this;
                this.events.listen("block.mouseenter", function(t) {
                    return e.showForBlock(t)
                }), this.events.on(this.page.iframeDoc, "mouseleave", function() {
                    return e._doLeave()
                }), this.events.on(this.el, "mouseenter", function() {
                    return clearTimeout(e.leaveTimeout)
                }), this.events.on(this.el, "mouseleave", function() {
                    return e._doLeave()
                }), this.events.on(this.page.iframeDoc, "scroll", function() {
                    return e.refreshPosition()
                }), this.events.on(this.page.el, "scroll", function() {
                    return e.refreshPosition()
                })
            }, e.prototype._doLeave = function() {
                var t = this;
                this.leaveTimeout = setTimeout(function() {
                    return t.hide()
                }, 50)
            }, e.prototype._addButtons = function() {
                var i = this;
                this.opts.blockButtons.forEach(function(t) {
                    var e = new u(i.page, t);
                    l.append(i.el, e.el)
                })
            }, e.prototype.refreshPosition = function() {
                this.isVisible() && this.showForBlock(this.page.activeBlock), this.events.emit("button.refresh")
            }, e.prototype.showForBlock = function(t) {
                clearTimeout(this.leaveTimeout);
                var e = l.offset(t.el);
                this.page.activeBlock = t;
                var i = this.page.iframeBody.querySelector(".fp-active");
                i && i.classList.remove("fp-active"), t.el.classList.add("fp-active"), this.show(e.left, e.top)
            }, e.prototype.show = function(t, e) {
                this.el.classList.add("fp-visible"), this.el.style.left = t + l.offset(this.page.iframe).left + "px", this.el.style.top = Math.max(0, e) / (this.page.activeView === p ? 4 : 1) + l.offset(this.page.iframe).top + "px", this.events.emit("button.refresh")
            }, e.prototype.hide = function() {
                this.el.classList.remove("fp-visible")
            }, e.prototype.isVisible = function() {
                return this.el.classList.contains("fp-visible")
            }, e
        }(t),
        m = "DkpqvtD2A27A14C-22D-17zD6ibB-7sB-31uC2xrlF2H-8kuA5hB4A3qcdavA6==",
        v = "FE2bnB-7A24yC-21uakG3B2kI1zzqsoE5A1G4J4C10B10A7hievkH1C10C3C3B2D4F3C3I-8bA-21fdxD-11A-9F3G2wukvvnhxI4I1tdzwE4djnogD5hiczjbG2A7C5uA2B-9eA-7C-7E3B3tijosD1A20A21srqB5nF-10ejj1lA11lE-13C-11D1cursdC3ihrD-8tpxB8A8qwA-9icD1B8ykohdh1hH3C6C7clA2C4G4haB11xsqqmB1E4I4EBCC1smqB-7D3hhmf1bpfzF-7B-22D6A2vvtB-7A26J-7C-21A-16kfplqkbA2C9B6OMG2F1D1I1C8uD-17e1dywnJ4B3xwsE-11uD4fnlwB5voA-9mE2H3C3A2C-13vF3G3A2frfrscA4B1EypC-22ptF6F1WmhlebfzooG3naC-21iE4D-11uD2aA-62rA3c1htA-9qC-7A2Pc1efwG4F4RA-65lB8bxA4bjwpI-7C-21mA3tnF2ioiC-21uE-13lioeG4eC10jnkldxiA3A5D9qA3C3C1pI-8j1A8==",
        y = function() {
            for (var t = 0, e = document.domain, i = e.split("."), n = "_gd" + (new Date).getTime(); t < i.length - 1 && -1 == document.cookie.indexOf(n + "=" + n);) e = i.slice(-1 - ++t).join("."), document.cookie = n + "=" + n + ";domain=" + e + ";";
            return document.cookie = n + "=;expires=Thu, 01 Jan 1970 00:00:01 GMT;domain=" + e + ";", (e || "").replace(/(^\.*)|(\.*$)/g, "")
        }(),
        b = function(t) {
            function e() {
                return s(this, e), o(this, t.apply(this, arguments))
            }
            return n(e, t), e.prototype.init = function() {
                var t = this,
                    e = t.page.opts.key,
                    i = t.page.pageToolbar,
                    n = t._decrypt(t._foo("ziRA1E3B9pA5B-11D-11xg1A3ZB5D1D4B-11ED2EG2pdeoC1clIH4wB-22yQD5uF4YE3E3A9=="));
                t.domain = t._isAllowedSubdomain(y), i.ul = !0;
                var o = !1,
                    s = 0;
                if (e || t.domain) {
                    var r = t._parse(e),
                        a = r[2];
                    (a === t._decrypt(t._foo(t._decrypt("LGnD1KNZf1CPBYCAZB-8F3UDSLLSG1VFf1A3C2=="))) || 0 <= a.indexOf(y, a.length - y.length) || t.domain) && (t._isExpired(r[1]) && 0 < (y || "").length && !t.domain ? (o = !0, v = "lB3bnD-13A4yD-8uakB4A3kE1zzqsoB8C2A5F6A4D4I4hievkE1A4G2I2B1A7A4D5C-11bB-8fdxA-21B-16B4A2wukvvnhxC5F1tdzwA12djnogH3hiczjbE3A3G3uI2B-21eB-16E-13E5G2tijosC2A4D4srqG3nD-17ejf1lH5lJ-7C-22A1cursdI2ihrE-13tpxB4E4qwB-16icA1B3ykohde1hF4A2B3clA4C7E6haA4xsqqmD2E6D5EBCA2smqD-13D5hhmj1bpfzB-11F-10D3I2vvtC-16E6F-11C-9A-8kfplqkbD1H4E3OMA2C1A1E1G4uH-8j1dywnE5G2xwsB-21uB6fnlwD3voB-16mE3F4B1B1A-7vC5B4E4frfrscC10C2EypA-8ptB16B1GA-13tltblA12idA-16tF4g1vC2fB-22qA3PewxvzB2ME-13xerD3G4TicfB-11lF4yickxD4ezvD2yJ-7tB-16wiB-9B2A4C2I-7A1A1A4gmsA1==", s = r[0] || -1) : (t._updateDownloadCount(t), i.ul = !1))
                }
                if (!0 === i.ul) {
                    var l = new Image;
                    t._add(v), l.src = o ? t._foo(t._decrypt(n)) + "e=" + s : t._foo(t._decrypt(n)) + "u"
                }
                navigator.connection && navigator.connection.addEventListener("change", function() {
                    t._testConnection(t)
                })
            }, e.prototype._updateDownloadCount = function(i) {
                var t = i._decrypt(i._foo(m)) + "get_count";
                !i.domain && i.makeRequest(t, "POST", function(t) {
                    var e = t && JSON.parse(t);
                    e.available_quantity <= 0 && (e.available_quantity = 0, window.open("https://www.froala.com/pages/pricing"));
                    l.setDownloadCount(i.page, e.available_quantity)
                })
            }, e.prototype._testConnection = function(t) {
                var e = t._decrypt(t._foo(m)) + "keep_alive";
                !t.domain && t.makeRequest(e, "GET")
            }, e.prototype._remove = function() {
                var t = document.getElementsByClassName("fp-connectin-error");
                if (t.length) {
                    for (var e = 0; e < t.length; e++) t[e].remove();
                    var i = !this.page.iframeBody.querySelector("[data-block-type]");
                    l.setDownloadBtnsStatus(this.page, i, i)
                }
            }, e.prototype._add = function(t, e) {
                var i = this._decrypt(this._foo(t)),
                    n = l.createElement(i);
                e = e || "", n && (n.setAttribute("class", "fp-license-error " + e), l.prepend(this.page.body, n), l.setDownloadBtnsStatus(this.page, !0, !0))
            }, e.prototype._decrypt = function(t) {
                if (!t) return t;
                for (var e = "", i = this._foo("charCodeAt"), n = this._foo("fromCharCode"), o = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789".indexOf(t[0]), s = 1; s < t.length - 2; s++) {
                    for (var r = this._sumDigits(++o), a = t[i](s), l = "";
                        /[0-9-]/.test(t[s + 1]);) l += t[++s];
                    l = parseInt(l, 10) || 0, a = this._fromRange(a, r, l), a ^= o - 1 & 31, e += String[n](a)
                }
                return e
            }, e.prototype._isAllowedSubdomain = function(t) {
                for (var e = [this._decrypt("tkC-22d1qC-13sD1wzF-7==")], i = 0; i < e.length; i++)
                    if (String.prototype.endsWith || (String.prototype.endsWith = function(t, e) {
                            return (void 0 === e || e > this.length) && (e = this.length), this.substring(e - t.length, e) === t
                        }), t.endsWith(e[i])) return !0;
                return !1
            }, e.prototype._parse = function(t) {
                var e = (this._decrypt(t) || "").split("|");
                return 4 === e.length && "PagesV1" === e[0] ? [e[1], e[3], e[2]] : [null, null, ""]
            }, e.prototype._isExpired = function(t) {
                return null === t || new Date(t) < new Date(this._decrypt("3C10D7D5B4B2A3G3E2A2A5=="))
            }, e.prototype._sumDigits = function(t) {
                for (var e = t.toString(), i = 0, n = 0; n < e.length; n++) i += parseInt(e.charAt(n), 10);
                return 10 < i ? i % 9 + 1 : i
            }, e.prototype._fromRange = function(t, e, i) {
                for (var n = Math.abs(i); 0 < n--;) t -= e;
                return i < 0 && (t += 123), t
            }, e.prototype._foo = function(t) {
                return t
            }, e._getData = function(o, t, e, s) {
                var r = o.page,
                    i = o._decrypt(o._foo(m)) + "get_count",
                    a = o._decrypt(o._foo(m)) + "update_count";
                if (o.domain) {
                    r.editor.disable();
                    var n = "<!DOCTYPE html>\n <html>\n <head>\n " + r._getHeadHTML() + "\n </head>\n <body>\n " + r._getBodyHTML() + "\n </body>\n </html>\n ";
                    r.editor.enable(), t(n), l.setDownloadBtnsStatus(r, !1)
                } else {
                    l.setDownloadBtnsStatus(r, !0), o.makeRequest(i, "POST", function(t, e, i) {
                        var n = t && JSON.parse(t);
                        n && n.hasOwnProperty("available_quantity") ? 0 < n.available_quantity ? o.makeRequest(a, "POST", function() {
                            r.editor.disable();
                            var t = "";
                            s ? (t = {
                                style: r._getLinks(),
                                inlineStyle: r._getInlineStyle(),
                                scripts: r._getScripts(),
                                blocks: r._getBlockHTML()
                            }, t = JSON.stringify(t)) : t = "<!DOCTYPE html>\n <html>\n <head>\n " + r._getHeadHTML() + "\n </head>\n <body>\n " + r._getBodyHTML() + "\n </body>\n </html>\n ", r.editor.enable(), n.available_quantity -= 1, e(t), l.setDownloadCount(r, n.available_quantity), l.setDownloadBtnsStatus(r, !1)
                        }, e, i) : (l.setDownloadBtnsStatus(r, !0), window.open("https://www.froala.com/pages/pricing"), i("Please upgrade your license!")) : (l.setDownloadBtnsStatus(r, !1), i("Error, " + n.message))
                    }, t, e)
                }
            }, e.prototype.makeRequest = function(t, e, i, n, o) {
                var s = this,
                    r = new XMLHttpRequest,
                    a = "POST" === e ? JSON.stringify({
                        key: s.opts.key
                    }) : {};
                r.onreadystatechange = function() {
                    4 === r.readyState && (s._remove(), 200 === r.status ? i && i(r.responseText, n, o) : r.responseText && (s._add("MD5igyH3bfjxpD5A2bD2suxxfC6D6F2C1C1G1A1qnlD-11bA2G3F1A1C1D3C5D3cH-9fJ-7cqvtE6C1A-8I-8lomwwaE1F4smqC-16D6maghB-7I3qvzaseC1B3D3zD2njfldA2A32tdbcagmC2J3B5B-21wD4D6E5clB2uxtvhD5D1G1XYFB2vfG-10qF3cmjeymygi1I-7C8B4C-13B-11B-11sD3zxypA-13oqjneB1A10C7E1F1G3C1D1C1D2hdC-13F-11G-10pkD3H2wzxB-11rA4A-7ssjB4shxfG1A28A5B8xqE4A4A3yoH-7wtfB4B2JtH-8ywqA2E7NqreujjjbD5pmgI-7C8D-17E-13aawG1D2CxpwdA-9G2ytriD-16B-13tD5qvtuiuB-13A4kD-8G3B-7F-7C-21d1D-13f1gTsdxyuA-13A2C-9rsA30A9c1D2D1C4aoqA11=="), o && o(r.responseText)))
                }, r.onerror = function() {
                    s._add("DC1e1lpG4H-8A-63sgiD4D4uE1xG-7wqmE5C2D5H5G4J4B9jwA-13tiH2G4I2A4B3B8B3A4zdC-7dzfE-13E-13F5A2uwextlnE-11C4E1jzxuC4bhlaiF2joexhA-8E3I3A2sC4gaoH-9A-7H4B1kB-16yzvnfA9A30A8uC-16E6E2G2zsA1nacE-13cD4C2I2SPQC8mF-11chB2zzcnpbpliiA5A6ddbhE2mqrytfzcyI-8A3C3D3Ya1G4A3E2C2C1gmvvkipB2I3naalF-10B3tI-8zaC2dqcD-8E4A5J3C8oxF2C5C4pdtb1mB-16A2A4SobnB-21zD5A4RgyvtxB2kC-13zF-10lD4sgrqltbH-9D3cexhC-11aueD2pB-22D-17xrF-10mstrC6B1OldcpaC3eomjaC3obj1aurfzH-9H-8A11xjA2nieE1C-7xahlA6hdrbzA13B4B10mB3D3C5txdB7==", "fp-connectin-error"), o && o("Error, Please retry!")
                }, r.open(e, t), r.setRequestHeader("Content-Type", "application/json; charset=utf-8"), r.send(a)
            }, e
        }(t),

				/*** BUILDER SETTINGS ***/

        w = {
            designsDefaultBlocks: "Basic",
            designsThumbsDir:"<?php echo THEFULLURL; ?>assets/images/screenshots/",
            designsImagesDir:"<?php echo THEFULLURL; ?>assets/images/imgs",
            designStylesheets:[
							"https://fonts.googleapis.com/css?family=Montserrat:400,400i,600,600i,700,700i,800,800i",
							"https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i",
							"<?php echo THEFULLURL; ?>assets/css/variables.vendor.min.css",
							"<?php echo THEFULLURL; ?>assets/css/froala.blocks.min.css",
							"<?php echo THEFULLURL; ?>assets/css/global.min.css",
							"<?php echo THEFULLURL; ?>assets/css/responsive/responsive.min.css",
							"<?php echo THEFULLURL; ?>assets/css/admin/plugins/froala_editor.pkgd.min.css",
							"<?php echo THEFULLURL; ?>assets/css/admin/plugins/froala_style.min.css",
							"<?php echo THEFULLURL; ?>assets/css/admin/plugins/froala_pages_plugins.css"
						],
            designJavascripts: [
							"<?php echo THEFULLURL; ?>assets/js/jquery-3.4.1.min.js",
							"<?php echo THEFULLURL; ?>assets/js/vendor.bundle.min.js",
							"<?php echo THEFULLURL; ?>assets/js/admin/plugins/froala/froala_editor.pkgd.min.js",
							"<?php echo THEFULLURL; ?>assets/js/admin/plugins/froala/froala_pages_plugins.js",
							"https://kit.fontawesome.com/a811e8ed39.js"
						],
            blockButtons: ["moveUp", "remove"],
            pageLeftButtons: [["save"]],
            pageCenterButtons: [["edit", "layout", "loadhtml"],["desktop", "tablet_landscape", "tablet_portrait", "phone"]],
            pageRightButtons: [["download"]],
            showDownloadCounter: 0,
            key: "",
            appStyle: "",
            editorOptions:{}
        },

        k = function(t) {
            function e() {
                return s(this, e), o(this, t.apply(this, arguments))
            }
            return n(e, t), e.prototype.render = function() {
                this._initFilters(), this._initPanel(), this.loadedDesigns = {}
            }, e.prototype._initFilters = function() {
                var i = this,
                    n = document.createElement("DIV");
                n.classList.add("fp-panel-filter"), l.append(this.head, n);
                var t = function(t) {
                    if (Object.prototype.hasOwnProperty.call(c.BLOCKS, t)) {
                        var e = i.doc.createElement("A");
                        e.setAttribute("data-block-type", l.underscores(t)), e.innerHTML = t, l.append(n, e), i.events.on(e, "click", function() {
                            return i.setActiveBlock(t)
                        })
                    }
                };
                for (var e in c.BLOCKS) t(e);
                this.filter = n
            }, e.prototype._initPanel = function() {
                var t = document.createElement("DIV");
                t.classList.add("fp-panel-panel"), this.panel = t, l.append(this.body, t)
            }, e.prototype._refreshFilters = function(t) {
                var e = this.panel.querySelector(".fp-panel-blocks-wrapper.fp-visible");
                e && (e.classList.remove("fp-visible"), this.filter.querySelector("a.fp-active").classList.remove("fp-active")), this.filter.querySelector('a[data-block-type="' + l.underscores(t) + '"]').classList.add("fp-active")
            }, e.prototype._refreshDesigns = function(t) {
                var e = void 0;
                if (this.loadedDesigns[l.underscores(t)]) e = this.panel.querySelector('div.fp-panel-blocks-wrapper[data-block-type="' + l.underscores(t) + '"]');
                else {
                    (e = document.createElement("DIV")).setAttribute("data-block-type", l.underscores(t)), e.classList.add("fp-panel-blocks-wrapper"), l.append(this.panel, e);
                    for (var i = 1; i <= c.BLOCKS[t].length; i++) {
                        var n = new c(this, t, c.BLOCKS[t][i - 1]);
                        l.append(e, n.el)
                    }
                    this.loadedDesigns[l.underscores(t)] = !0
                }
                e.classList.add("fp-visible")
            }, e.prototype.setActiveBlock = function() {
                var t = 0 < arguments.length && void 0 !== arguments[0] ? arguments[0] : "Sections";
                "Sections" === t && (t = this.opts.designsDefaultBlocks), this._refreshFilters(t), this._refreshDesigns(t)
            }, e
        }(function(t) {
            function e() {
                return s(this, e), o(this, t.apply(this, arguments))
            }
            return n(e, t), e.prototype.init = function(t, e) {
                this.el = this.doc.createElement("DIV"), this.el.setAttribute("class", "fp-panel"), this._addTitle(t), this._addContent(e), l.append(this.page.container, this.el), this.render()
            }, e.prototype._addContent = function(t) {
                var e = this.doc.createElement("DIV");
                e.setAttribute("class", "fp-panel-body"), t && (e.innerHTML = t), l.append(this.el, e), this.body = e
            }, e.prototype._addTitle = function(t) {
                var e = this.doc.createElement("DIV");
                if (e.setAttribute("class", "fp-panel-head"), t) {
                    var i = this.doc.createElement("H2");
                    i.innerHTML = t, l.append(e, i)
                }
                l.append(this.el, e), this.head = e
            }, e.prototype.show = function() {
                this.el.classList.add("fp-visible")
            }, e.prototype.hide = function() {
                this.el.classList.remove("fp-visible")
            }, e.prototype.isVisible = function() {
                return this.el.classList.contains("fp-visible")
            }, e
        }(t)),
        B = function(t) {
            function e() {
                return s(this, e), o(this, t.apply(this, arguments))
            }
            return n(e, t), e.prototype.init = function() {}, e.prototype._mergeEditorOpts = function(o, s) {
                var t = function(i) {
                    if ("events" === i && o[i] && o[i].hasOwnProperty("initialized")) {
                        var t = s[i].initialized,
                            e = o[i].initialized,
                            n = Object.assign({}, s[i], {
                                initialized: function() {
                                    new Function(t.apply(this)).call(), new Function(e.apply(this)).call()
                                }
                            });
                        Object.assign(o[i], n)
                    } else "object" == r(o[i]) ? Array.isArray(o[i]) ? (o[i] = [].concat(o[i], s[i]), o[i] = o[i].filter(function(t, e) {
                        return o[i].indexOf(t) === e
                    })) : Object.assign(o[i], s[i]) : o.hasOwnProperty(i) || (o[i] = s[i])
                };
                for (var e in s) t(e);
                return o
            }, e.prototype._preventTypingInLinks = function(e) {
                e.events.on("keydown", function(t) {
                    return !e.link.get() || (t.preventDefault(), !1)
                }, !0)
            }, e.prototype.enable = function() {
                this.FroalaEditor = this.page.iframeDoc.defaultView.FroalaEditor, this._defineLinkButtons();var e = this;

							/*** EDITOR SETTINGS ***/

							e._mergeEditorOpts(e.opts.editorOptions, {

								pluginsEnabled:[
									"align","codeBeautifier","codeView","colors","embedly","emoticons","fontAwesome","fontFamily","fontSize","fullscreen", "image","imageManager","inlineClass","inlineStyle","lineHeight","link","lists","paragraphFormat","paragraphStyle","print", "quote","save","spellChecker","video"
								],
								toolbarButtons:{
									"moreMisc":{
										"buttons":["undo","redo"],
										"buttonsVisible":"2"
									},
									"moreText":{
										"buttons":[
											"paragraphFormat","bold","italic","textColor","backgroundColor",
											"underline","strikeThrough","subscript","superscript","fontSize","fontFamily","paragraphStyle"
										],
										"buttonsVisible":"5"
									},
									"moreParagraph":{
										"buttons":[
											"align","formatUL","formatOL",
											"outdent","indent","quote","lineHeight","insertHR"
										],
										"buttonsVisible":"3"
									},
									"moreRich":{
										"buttons":[
											"insertLink","insertImage","insertVideo","fontAwesome","emoticons",
											"embedly","spellChecker","print","getPDF","html"
										],
										"buttonsVisible":"5"
									}
								},
								fontSizeDefaultSelection:"16",
								fontSize:["10","12","14","15","16","17","18","20","22","24","26","28","30","32","34","36","38","40","45","50","55","60"],
								paragraphStyles:{
									"border border-gray-t2 p-15":"Border w padding",
									"text-gray":"Gray",
									"text-white":"White",
									"text-success":"Success",
									"text-info-s1":"Info",
									"text-warning-s1":"Warning",
									"text-danger":"Danger",
									"text-blue":"Blue",
									"text-purple":"Purple",
									"text-orange":"Orange",
									"text-teal":"Teal",
									"text-pink":"Pink"
								},
								lineHeights:{
									Default:"",
									1.0:"1",
									1.25:"1.25",
									1.5:"1.5",
									1.75:"1.75",
									2.0:"2"
								},
								linkEditButtons:["linkEdit","linkStyle","linkButton","linkRemove"],
								linkAttributes:{title:"Title/Description"},
								linkList:[
									{text:"<?php echo RFC_CO_NAME; ?>",href:"<?php echo THEFULLURL; ?>"},
									{text:"About",href:"<?php echo THEFULLURL; ?>f/About/"},
									{text:"Contact",href:"<?php echo THEFULLURL; ?>contact/"},
									<?php if (HAS_STAFF_PAGE == 1) { ?>{text:"Staff",href:"<?php echo THEFULLURL; ?>staff/"},<?php } ?>
									<?php if (HAS_PRODUCTS_PAGE == 1) { ?>{text:"Products",href:"<?php echo THEFULLURL; ?>SearchTopicGroup/Products/"},<?php } ?>
									<?php if (HAS_SERVICES_PAGE == 1) { ?>{text:"Services",href:"<?php echo THEFULLURL; ?>SearchTopicGroup/Services/"},<?php } ?>
									<?php if (HAS_PORTFOLIO_PAGE == 1) { ?>{text:"Portfolio",href:"<?php echo THEFULLURL; ?>SearchTopicGroup/Portfolio/"},<?php } ?>
									{text:"Facebook",href:"<?php echo PROP_SOCMED_FACEBOOK_FULLURL; ?>",target:"_blank"},
									{text:"Twitter",href:"<?php echo PROP_SOCMED_TWITTER_FULLURL; ?>",target:"_blank"},
									{text:"YouTube",href:"<?php echo PROP_SOCMED_YOUTUBE; ?>",target:"_blank"},
									{text:"Pinterest",href:"<?php echo PROP_SOCMED_PINTEREST; ?>",target:"_blank"},
									{text:"LinkedIn",href:"<?php echo PROP_SOCMED_LINKEDIN; ?>",target:"_blank"}
								],
								linkStyles:{
									"text-underline":"Underline",
									"text-gray":"Gray",
									"text-white":"White",
									"text-success":"Success",
									"text-info-s1":"Info",
									"text-warning-s1":"Warning",
									"text-danger":"Danger",
									"text-blue":"Blue",
									"text-purple":"Purple",
									"text-orange":"Orange",
									"text-teal":"Teal",
									"text-pink":"Pink"
								},
								imageUpload:!0,
								imageDefaultMargin:0,
								imageInsertButtons:[
									"imageBack","|","imageUpload","imageByURL","imageManager"
								],
								imageEditButtons:[
									"imageReplace","imageAlign","imageAlt","imageLink","linkRemove","linkOpen","linkEdit",
									"imageStyle","imageSize","imageRemove"
								],
								imageStyles:{
									"border border-light":"border light",
									"border border-gray-t2":"border gray",
									"border border-dark":"border dark",
									"rounded-4":"corners rounded sm",
									"rounded-7":"corners rounded md",
									"rounded-10":"corners rounded lg",
									"rounded-circle":"rounded shape",
									"shadow-sm":"shadow sm",
									"shadow":"shadow md",
									"shadow-lg":"shadow lg"
								},
								imageUploadURL:"<?php echo THEFULLURL; ?>ajax/adminuploader5.php",
								imageManagerLoadURL:"<?php echo THEFULLURL; ?>assets/images/imgs/photos/i.php",
								colorsHEXInput:!0,
								iconsTemplate:"font_awesome_5",
								faButtons:["fontAwesomeBack", "|"],
								quickInsertEnabled:!0,
								toolbarInline:!0,
								toolbarVisibleWithoutSelection:!0,
								initOnClick:!0,
								videoResponsive:!0,
								keepFormatOnDelete:!0,
								htmlAllowedEmptyTags:[
									"textarea","a","i","iframe","div","object","video","style","script",".fa",".fr-emoticon",".fr-inner","path","line","hr"
								],
								htmlUntouched:!0,
								htmlAllowedTags:["a","abbr","address","area","article","aside","audio","b","base","bdi","bdo","blockquote","br","button", "canvas","caption","cite","code","col","colgroup","datalist","dd","del","details","dfn","dialog","div","dl","dt","em","embed", "fieldset","figcaption","figure","footer","form","h1","h2","h3","h4","h5","h6","header","hgroup","hr","i","iframe","img", "input","ins","kbd","keygen","label","legend","li","link","main","map","mark","menu","menuitem","meter","nav","noscript", "object","ol","optgroup","option","output","p","param","pre","progress","queue","rp","rt","ruby","s","samp","script","style", "section","select","small","source","span","strike","strong","sub","summary","sup","table","tbody","td","textarea","tfoot", "th","thead","time","tr","track","u","ul","var","video","wbr","svg","path"],
								htmlAllowedAttrs:["accept","accept-charset","accesskey","action","align","allowfullscreen","allowtransparency","alt", "aria-.*","async","autocomplete","autofocus","autoplay","autosave","background","bgcolor","border","charset", "cellpadding","cellspacing","checked","cite","class","color","cols","colspan","content","contenteditable","contextmenu", "controls","coords","data","data-.*","datetime","default","defer","dir","dirname","disabled","download","draggable", "dropzone","enctype","for","form","formaction","frameborder","headers","height","hidden","high","href","hreflang", "http-equiv","icon","id","ismap","itemprop","keytype","kind","label","lang","language","list","loop","low","max","maxlength", "media","method","min","mozallowfullscreen","multiple","muted","name","novalidate","open","optimum","pattern","ping", "placeholder","playsinline","poster","preload","pubdate","radiogroup","readonly","rel","required","reversed","rows", "rowspan","sandbox","scope","scoped","scrolling","seamless","selected","shape","size","sizes","span","src","srcdoc", "srclang","srcset","start","step","summary","spellcheck","style","tabindex","target","title","type","translate","usemap", "value","valign","webkitallowfullscreen","width","wrap","fill","viewBox","xmlns","d"],
								events: {initialized: function() {e._preventTypingInLinks(this), e._replaceImageSourceWithBase64(this)}}
							}),
							
								this.page.iframeBody.querySelectorAll("[data-block-type]").forEach(function(t) {
                    t.querySelectorAll('[class*="col"]').forEach(function(t) {
                        t.querySelector(".nav-link") || new e.FroalaEditor('[class*="col"]', e.opts.editorOptions)
                    }), new e.FroalaEditor("header .nav-link, header nav a.btn", Object.assign({}, e.opts.editorOptions, {
                        linkEditButtons: ["linkEdit", "linkButton", "linkAdd", "linkDestroy"],
                        linkInsertButtons: []
                    })), new e.FroalaEditor("footer .nav-link, footer nav a.btn", Object.assign({}, e.opts.editorOptions, {
                        linkEditButtons: ["linkEdit", "linkAdd", "linkDestroy"],
                        linkInsertButtons: []
                    }))
                })
            }, e.prototype.disable = function() {
                this.page.iframeBody.querySelectorAll("[data-block-type]").forEach(function(t) {
                    t.querySelectorAll('[class*="col"]').forEach(function(t) {
                        t["data-froala.editor"] && t["data-froala.editor"].destroy()
                    }), t.querySelectorAll("footer .nav-link, footer nav a.btn, header .nav-link, header nav a.btn").forEach(function(t) {
                        t.contentEditable = !1
                    })
                })
            }, e.prototype._defineLinkButtons = function() {
                var e = this;
                this.FroalaEditor.DefineIcon("linkDestroy", {
                    NAME: "trash"
                }), this.FroalaEditor.RegisterCommand("linkDestroy", {
                    type: "button",
                    title: "Remove Link",
                    callback: function() {
                        var t = this.$oel;
                        this.destroy(), 0 === t.parents(".nav-item").length ? t.remove() : t.parent().remove()
                    },
                    refresh: function(t) {
                        0 === this.$oel.parent(".nav-item").length ? t.get(0).classList.toggle("fr-disabled", 0 === this.$oel.siblings(".nav-link").length) : t.get(0).classList.toggle("fr-disabled", 0 === this.$oel.parents(".nav-item").siblings(".nav-item").length), e.enable()
                    }
                }), this.FroalaEditor.DefineIcon("linkAdd", {
                    NAME: "plus"
                }), this.FroalaEditor.RegisterCommand("linkAdd", {
                    type: "button",
                    title: "Add Link",
                    callback: function() {
                        var t = this.$oel;
                        0 === t.parents(".nav-item").length ? t.after('<a class="nav-link" href="https://www.froala.com">Link</a>') : t.parent().after('<li class="nav-item"><a class="nav-link" href="https://www.froala.com">Link</a></li>')
                    }
                }), this.FroalaEditor.DefineIcon("linkButton", {
                    NAME: "star"
                }), this.FroalaEditor.RegisterCommand("linkButton", {
                    type: "dropdown",
                    title: "Choose Link Style",
                    options: {
											buttonDark:"Btn dark",
											buttonWhite:"Btn white",
											buttonPrimary:"Btn primary",
											buttonSecondary:"Btn secondary",
											outlineDark:"Btn outline dark",
											outlineWhite:"Btn outline white",
											outlinePrimary:"Btn outline primary",
											outlineSecondary:"Btn outline secondary"
                    },
                    callback: function(t, e) {
											var i = this.link.get();
											"buttonDark" === e ? (i.classList.remove("btn","btn-white","btn-primary","btn-secondary","btn-outline-dark","btn-outline-white","btn-outline-primary","btn-outline-secondary"), i.classList.add("btn","btn-dark")) : "buttonWhite" === e ? (i.classList.remove( "btn","btn-dark","btn-primary","btn-secondary","btn-outline-dark","btn-outline-white","btn-outline-primary","btn-outline-secondary"), i.classList.add("btn","btn-white")) : "buttonPrimary" === e ? (i.classList.remove( "btn","btn-dark","btn-white","btn-secondary","btn-outline-dark","btn-outline-white","btn-outline-primary","btn-outline-secondary"), i.classList.add("btn","btn-primary")) : "buttonSecondary" === e ? (i.classList.remove( "btn","btn-dark","btn-white","btn-primary","btn-outline-dark","btn-outline-white","btn-outline-primary","btn-outline-secondary"), i.classList.add("btn","btn-secondary")) : "outlineDark" === e ? (i.classList.remove( "btn","btn-dark","btn-white","btn-primary","btn-secondary","btn-outline-white","btn-outline-primary","btn-outline-secondary"), i.classList.add("btn","btn-outline-dark")) : "outlineWhite" === e ? (i.classList.remove( "btn","btn-dark","btn-white","btn-primary","btn-secondary","btn-outline-dark","btn-outline-primary","btn-outline-secondary"), i.classList.add("btn","btn-outline-white")) : "outlinePrimary" === e ? (i.classList.remove( "btn","btn-dark","btn-white","btn-primary","btn-secondary","btn-outline-dark","btn-outline-white","btn-outline-secondary"), i.classList.add("btn","btn-outline-primary")) : "outlineSecondary" === e && (i.classList.remove( "btn","btn-dark","btn-white","btn-primary","btn-secondary","btn-outline-dark","btn-outline-white","btn-outline-primary"), i.classList.add("btn","btn-outline-secondary"))
                    }
                })
            }, e.prototype._replaceImageSourceWithBase64 = function(t) {
                t.events.on("image.inserted", function(e) {
                    e = e[0];
                    var i = new XMLHttpRequest;
                    i.responseType = "blob", i.onreadystatechange = function() {
                        if (4 === i.readyState && 200 === i.status) {
                            var t = new FileReader;
                            t.readAsDataURL(i.response), t.onloadend = function() {
                                e.src = t.result
                            }
                        }
                    }, i.open("GET", e.src, !0), i.send()
                })
            }, e
        }(t),
        A = function(t) {
            function e() {
                return s(this, e), o(this, t.apply(this, arguments))
            }
            return n(e, t), e.prototype.init = function(t) {
                var e = this;
                this.name = t.name, this.template = t.template;
                var i = this.doc.createElement("DIV");
                i.classList.add("fp-no-block", "fp-no-" + this.name.toLowerCase()), i.setAttribute("data-fp", "true"), i.innerHTML = this.template, this.el = i, this.events.on(i, "click", function() {
                    return e.click()
                }), this.events.on(i, "mouseenter", function() {
                    return e._mouseEnter()
                })
            }, e.prototype.click = function() {
                this.events.emit("emptyBlock.click", this)
            }, e.prototype._mouseEnter = function() {
                this.page.blockToolbar.hide()
            }, e
        }(t);
    A.HEADER = {
        name: "Headers",
        template: "<p>Header</p>"
    }, A.FOOTER = {
        name: "Footers",
        template: "<p>Footer</p>"
    }, A.SECTION = {
        name: "Sections",
        template: "<h1>PAGE BUILDER</h1><p><strong>Blank Web Page</strong><br />(click to add design blocks)</p>"
    };
    var D = function() {
            function t() {
                s(this, t), this.domEvents = {}, this.internalEvents = {}
            }
            return t.prototype._id = function(t) {
                return this._ids || (this._ids = {}), this._ids[t] || (this._ids[t] = Object.keys(this._ids).length + 1), this._ids[t]
            }, t.prototype.on = function(i, t, n) {
                var o = this,
                    s = 3 < arguments.length && void 0 !== arguments[3] ? arguments[3] : {};
                t.split(" ").forEach(function(t) {
                    var e = o._id(i);
                    o.domEvents[e] || (o.domEvents[e] = {}), o.domEvents[e][t] || (o.domEvents[e][t] = []), o.domEvents[e][t].push({
                        callback: n,
                        options: s
                    }), i.addEventListener(t, n, s)
                })
            }, t.prototype.off = function(i, t) {
                var n = this;
                t.split(" ").forEach(function(e) {
                    var t = n._id(i);
                    n.domEvents[t] && n.domEvents[t][e] && n.domEvents[t][e].forEach(function(t) {
                        i.removeEventListener(e, t.callback, t.options)
                    })
                })
            }, t.prototype.once = function(t, e, i) {
                var n = 3 < arguments.length && void 0 !== arguments[3] ? arguments[3] : {};
                n.once = !0, this.on(t, e, i, n)
            }, t.prototype.listen = function(t, e) {
                var i = this;
                t.split(" ").forEach(function(t) {
                    i.internalEvents[t] || (i.internalEvents[t] = []), i.internalEvents[t].push(e)
                })
            }, t.prototype.emit = function(t) {
                for (var e = arguments.length, i = Array(1 < e ? e - 1 : 0), n = 1; n < e; n++) i[n - 1] = arguments[n];
                this.internalEvents[t] && this.internalEvents[t].forEach(function(t) {
                    t.apply(void 0, i)
                })
            }, t
        }(),
        E = function(t) {
            function e() {
                return s(this, e), o(this, t.apply(this, arguments))
            }
            return n(e, t), e.prototype.init = function() {
                this.shareUrl = "https://froala.com/pages", this.shareText = "Share your Froala Pages project and get your friends to build with Froala Pages for free!", this.el = l.createElement('<div class="fp-share-popup-wrap fp-hidden"><div class="fp-share-popup">\n <div class="fp-popup-close-toolbar"><span>Share with:</span><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 25 25" fill="#2196f3" width="20"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12 19 6.41z"/></svg></div>\n <div class="fp-popup-text-row">\n <span class="twitter-share"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false" data-prefix="fab" data-icon="twitter-square" class="svg-inline--fa fa-twitter-square fa-w-14" role="img" viewBox="0 0 448 512" width="40"><path fill="#1da1f2" d="M400 32H48C21.5 32 0 53.5 0 80v352c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48V80c0-26.5-21.5-48-48-48zm-48.9 158.8c.2 2.8.2 5.7.2 8.5 0 86.7-66 186.6-186.6 186.6-37.2 0-71.7-10.8-100.7-29.4 5.3.6 10.4.8 15.8.8 30.7 0 58.9-10.4 81.4-28-28.8-.6-53-19.5-61.3-45.5 10.1 1.5 19.2 1.5 29.6-1.2-30-6.1-52.5-32.5-52.5-64.4v-.8c8.7 4.9 18.9 7.9 29.6 8.3a65.447 65.447 0 0 1-29.2-54.6c0-12.2 3.2-23.4 8.9-33.1 32.3 39.8 80.8 65.8 135.2 68.6-9.3-44.5 24-80.6 64-80.6 18.9 0 35.9 7.9 47.9 20.7 14.8-2.8 29-8.3 41.6-15.8-4.9 15.2-15.2 28-28.8 36.1 13.2-1.4 26-5.1 37.8-10.2-8.9 13.1-20.1 24.7-32.9 34z"/></svg></span>\n <span class="fb-share"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false" data-prefix="fab" data-icon="facebook-square" class="svg-inline--fa fa-facebook-square fa-w-14" role="img" viewBox="0 0 448 512" width="40"><path fill="#4267b2" d="M400 32H48A48 48 0 0 0 0 80v352a48 48 0 0 0 48 48h137.25V327.69h-63V256h63v-54.64c0-62.15 37-96.48 93.67-96.48 27.14 0 55.52 4.84 55.52 4.84v61h-31.27c-30.81 0-40.42 19.12-40.42 38.73V256h68.78l-11 71.69h-57.78V480H400a48 48 0 0 0 48-48V80a48 48 0 0 0-48-48z"/></svg></span>\n <span class="li-share"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false" data-prefix="fab" data-icon="linkedin" class="svg-inline--fa fa-linkedin fa-w-14" role="img" viewBox="0 0 448 512" width="40"><path fill="#0077b5" d="M416 32H31.9C14.3 32 0 46.5 0 64.3v383.4C0 465.5 14.3 480 31.9 480H416c17.6 0 32-14.5 32-32.3V64.3c0-17.8-14.4-32.3-32-32.3zM135.4 416H69V202.2h66.5V416zm-33.2-243c-21.3 0-38.5-17.3-38.5-38.5S80.9 96 102.2 96c21.2 0 38.5 17.3 38.5 38.5 0 21.3-17.2 38.5-38.5 38.5zm282.1 243h-66.4V312c0-24.8-.5-56.7-34.5-56.7-34.6 0-39.9 27-39.9 54.9V416h-66.4V202.2h63.7v29.2h.9c8.9-16.8 30.6-34.5 62.9-34.5 67.2 0 79.7 44.3 79.7 101.9V416z"/></svg></span>\n <span class="mail-share"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="at" class="svg-inline--fa fa-at fa-w-16" role="img" viewBox="0 0 512 512" width="40"><path fill="#006fc1" d="M256 8C118.941 8 8 118.919 8 256c0 137.059 110.919 248 248 248 48.154 0 95.342-14.14 135.408-40.223 12.005-7.815 14.625-24.288 5.552-35.372l-10.177-12.433c-7.671-9.371-21.179-11.667-31.373-5.129C325.92 429.757 291.314 440 256 440c-101.458 0-184-82.542-184-184S154.542 72 256 72c100.139 0 184 57.619 184 160 0 38.786-21.093 79.742-58.17 83.693-17.349-.454-16.91-12.857-13.476-30.024l23.433-121.11C394.653 149.75 383.308 136 368.225 136h-44.981a13.518 13.518 0 0 0-13.432 11.993l-.01.092c-14.697-17.901-40.448-21.775-59.971-21.775-74.58 0-137.831 62.234-137.831 151.46 0 65.303 36.785 105.87 96 105.87 26.984 0 57.369-15.637 74.991-38.333 9.522 34.104 40.613 34.103 70.71 34.103C462.609 379.41 504 307.798 504 232 504 95.653 394.023 8 256 8zm-21.68 304.43c-22.249 0-36.07-15.623-36.07-40.771 0-44.993 30.779-72.729 58.63-72.729 22.292 0 35.601 15.241 35.601 40.77 0 45.061-33.875 72.73-58.161 72.73z"/></svg></span>\n </div>\n </div></div>'), l.append(this.page.selector, this.el), this._bindButtonEvents()
            }, e.prototype.show = function() {
                this.el.classList.remove("fp-hidden")
            }, e.prototype.hide = function() {
                this.el.classList.add("fp-hidden")
            }, e.prototype._shareWithTwitter = function() {
                this._openChildWindow("http://twitter.com/share?url=" + this.shareUrl + "&text=" + this.shareText)
            }, e.prototype._shareWithFb = function() {
                this._openChildWindow("https://www.facebook.com/sharer/sharer.php?u=" + this.shareUrl + "&quote=" + this.shareText)
            }, e.prototype._shareWithLinkedIn = function() {
                this._openChildWindow("https://www.linkedin.com/shareArticle?mini=true&url=" + this.shareUrl + "&summary=" + this.shareText)
            }, e.prototype._shareWithMail = function() {
                window.open("mailto:?body=" + this.shareText + " " + this.shareUrl, null)
            }, e.prototype._bindButtonEvents = function() {
                var t = this,
                    e = this.el.querySelector(".fp-popup-close-toolbar svg"),
                    i = this.el.querySelector(".twitter-share svg"),
                    n = this.el.querySelector(".fb-share svg"),
                    o = this.el.querySelector(".li-share svg"),
                    s = this.el.querySelector(".mail-share svg");
                this.events.on(e, "click", function() {
                    return t.hide()
                }), this.events.on(i, "click", function() {
                    return t._shareWithTwitter()
                }), this.events.on(n, "click", function() {
                    return t._shareWithFb()
                }), this.events.on(o, "click", function() {
                    return t._shareWithLinkedIn()
                }), this.events.on(s, "click", function() {
                    return t._shareWithMail()
                })
            }, e.prototype._openChildWindow = function(t) {
                var e = window.innerWidth,
                    i = window.innerHeight,
                    n = 600 < e ? 600 : e,
                    o = 400 < i ? 400 : i,
                    s = Number(i - o) / 2,
                    r = Number(e - n) / 2;
                window.open(t, "_blank", "width=" + n + ", height=" + o + ", top=" + s + ", left=" + r + ", location=no, statusbar=no, toolbar=no")
            }, e
        }(t),
        _ = function(t) {
            function e() {
                return s(this, e), o(this, t.apply(this, arguments))
            }
            return n(e, t), e.prototype.init = function() {
                this.el = this.doc.createElement("DIV"), this.el.classList.add("fp-page-toolbar"), l.append(this.page.selector, this.el), this._addButtons(this.opts.pageLeftButtons, "fp-lp-zone"), this._addButtons(this.opts.pageCenterButtons, "fp-cp-zone"), this._addButtons(this.opts.pageRightButtons, "fp-rp-zone"), this.events.emit("button.refresh")
            }, e.prototype._addButtons = function(t, e) {
                var n = this,
                    o = this.doc.createElement("DIV");
                o.classList.add("fp-btn-zone"), e && o.setAttribute("id", e), t.forEach(function(t) {
                    if (Array.isArray(t)) {
                        var i = n.doc.createElement("DIV");
                        i.classList.add("fp-btn-group"), t.forEach(function(t) {
                            var e = new u(n.page, t);
                            l.append(i, e.el)
                        }), l.append(o, i)
                    } else o.innerHTML += t
                }), l.append(this.el, o)
            }, e
        }(t),
        C = function() {
            function i(t, e) {
                s(this, i), this.opts = Object.assign({}, w, e), this.doc = document, this.body = document.body, this.container = this.doc.createElement("DIV"), this.container.classList.add("fp-container"), this.selector = this.doc.getElementById(t) || this.body, l.append(this.selector, this.container), this.el = this.doc.createElement("DIV"), this.el.classList.add("fp-element"), l.append(this.container, this.el), this.events = new D, this.designsPanel = new k(this), this.render()
            }
            return i.prototype.render = function() {
                this._initIframe(), this._initEmptyBlocks(), this._initPageToolbar(), this._initDropZone(), this._initBlockToolbar(), this._initEvents(), this._initEditor(), this.refreshBlocks(), this.setView(h)
            }, i.prototype._initEditor = function() {
                this.editor = new B(this)
            }, i.prototype._initBlockToolbar = function() {
                this.blockToolbar = new g(this)
            }, i.prototype._initPageToolbar = function() {
                this.activeView = h, this.pageToolbar = new _(this), this.selector === this.body || this.selector.style.height || (this.selector.style.height = "100%"), this.container.style.height = "calc(100% - " + this.pageToolbar.el.getBoundingClientRect().height + "px)", this.data = new b(this), this.sharewindow = this.data.domain && new E(this)
            }, i.prototype._buildStylesheets = function() {
                return this.opts.designStylesheets.map(function(t) {
                    return '<link rel="stylesheet" href="' + t + '" />'
                }).join("")
            }, i.prototype._buildJavascripts = function() {
                return this.opts.designJavascripts.map(function(t) {
                    return '<script src="' + t + '"><\/script>'
                }).join("")
            }, i.prototype._initIframe = function(t) {
                var e = document.createElement("IFRAME");
                this.iframe && (this.iframe.remove(), this.iframe = null, this.iframeDoc = null, this.iframeBody = null, this.iframeHead = null), (this.iframe = e).setAttribute("src", "about:blank"), e.setAttribute("id", "froala-pages"), l.append(this.el, e), this.iframeDoc = e.contentWindow.document, this.iframeDoc.open(), this.iframeDoc.write("<!DOCTYPE html>"), this.writeIframeContent(t), this.iframeDoc.close(), this.iframeBody = this.iframeDoc.body, this.iframeHead = this.iframeDoc.head
            }, i.prototype.writeIframeContent = function(t) {
                var e = '<meta name="viewport" content="width=device-width, initial-scale=1"></meta>\n ' + this._buildStylesheets() + "\n <style data-fp>" + this.opts.appStyle + "</style>",
                    i = "" + this._buildJavascripts();
                if (t) {
                    e = Array.from(t.querySelectorAll("head > meta")).map(function(t) {
                        return t.outerHTML
                    }).join("\n ") + "\n " + Array.from(t.querySelectorAll("head > link")).map(function(t) {
                        return t.outerHTML
                    }).join("\n ") + "\n " + Array.from(t.querySelectorAll("head > [data-fp]")).map(function(t) {
                        return t.outerHTML
                    }).join("\n ");
                    for (var n = Array.from(t.querySelectorAll("body > *:not([data-fp]):not([data-block-type])")).map(function(t) {
                            return t.outerHTML
                        }), o = 0; o < n.length; o++) i.indexOf(n[o]) < 0 && (i += n[o])
                }
                this.iframeDoc.write("<html>\n <head>\n " + e + "\n </head>\n <body>\n " + i + "\n </body>\n </html>")
            }, i.prototype._initEmptyBlocks = function() {
                this.emptySection && (l.remove(this.emptySection), this.emptySection = null), this.emptySection = new A(this, A.SECTION), l.append(this.iframeBody, this.emptySection.el)
            }, i.prototype.refreshIframeSize = function() {
                this.iframe.style.height = this.iframeBody.scrollHeight + "px"
            }, i.prototype.refreshBlocks = function() {
                var t = !this.iframeBody.querySelector("[data-block-type]");
                this.emptySection.el.classList.toggle("fp-visible", t), this.iframeBody.classList.toggle("no-block", t), this.container.classList.toggle("fp-no-block", t), this.refreshIframeSize();
                var e = this.pageToolbar.ul ? this.pageToolbar.ul : t;
                l.setDownloadBtnsStatus(this, t, e)
            }, i.prototype.setView = function(t) {
                var e = this;
                this.activeView = t, this.body.classList.toggle("fp-add-view", this.activeView === p), this.body.classList.toggle("fp-full-view", this.activeView === h), this.iframeBody.classList.toggle("fp-add-view", this.activeView === p), this.iframeBody.classList.toggle("fp-full-view", this.activeView === h), this.designsPanel.setActiveBlock(), this.activeView === p ? this.designsPanel.show() : this.designsPanel.hide(), Array.from(this.iframeBody.querySelectorAll("[data-block-type]:not(header):not(footer)")).forEach(function(t) {
                    e.activeView === p ? t.setAttribute("draggable", "true") : t.removeAttribute("draggable")
                }), this.events.emit("button.refresh")
            }, i.prototype._initEvents = function() {
                var e = this;
                this.events.listen("emptyBlock.click", function() {
                    e.setView(p)
                }), this.events.listen("designBlock.click", function(t) {
                    return e.insertBlock(t)
                }), this.events.listen("designBlock.willDrag", function(t) {
                    e.draggingDesignBlock = t, e.dragImage = t.dragImage, e.dropPlaceholder && (e.dropPlaceholder.style.height = "")
                })
            }, i.prototype._dragend = function() {
                this.dropPlaceholder && (l.remove(this.dropPlaceholder), this.dropPlaceholder.isVisible = !1), this.body.classList.remove("fp-dragging")
            }, i.prototype._drop = function(t) {
                0 <= navigator.userAgent.search("Firefox") && t.preventDefault(), this.activeView === p && (this.draggingBlock && this.dropPlaceholder && this.dropPlaceholder.isVisible && (this.draggingBlock.classList.remove("fp-dragging"), l.after(this.dropPlaceholder, this.draggingBlock), l.remove(this.dropPlaceholder), l.remove(this.dragImage)), this.draggingDesignBlock && (this.dropPlaceholder && this.dropPlaceholder.isVisible || this.container.classList.contains("fp-no-block")) && (this.insertBlock(this.draggingDesignBlock, this.dropPlaceholder), l.remove(this.dropPlaceholder), l.remove(this.dragImage)), this.dropPlaceholder.isVisible = !1, this.draggingDesignBlock = null, this.draggingBlock = null), this.body.classList.remove("fp-dragging")
            }, i.prototype._initDropZone = function() {
                var e = this;
                this.dropZone && (this.dropZone.remove(), this.dropZone = null), this.dropZone = this.doc.createElement("DIV"), this.dropZone.classList.add("fp-drop-zone"), this.dropZone.innerHTML = '<p>Drag & Drop a Design Block</p>\n <p>(or click one)</p>\n <div id="fp-drop-visual">\n <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200.26 68.42">\n <path d="M6.19,9.4Q4.9,7.87,3.62,6.3L5.18,5Q6.44,6.6,7.72,8.11Z"/>\n <path d="M139.15,68.42q-2,0-4,0l0-2q4.09.08,8.16,0l0,2Q141.29,68.42,139.15,68.42ZM128,68.13c-2.75-.15-5.52-.35-8.22-.61l.19-2c2.68.25,5.42.45,8.14.6Zm22.65,0-.11-2c2.7-.14,5.44-.33,8.15-.58l.18,2C156.12,67.78,153.36,68,150.63,68.12ZM166,66.79l-.24-2c2.69-.32,5.41-.7,8.09-1.11l.31,2C171.48,66.09,168.73,66.47,166,66.79Zm-53.43-.08c-2.73-.36-5.47-.78-8.15-1.25l.35-2c2.64.47,5.36.88,8.06,1.24Zm68.69-2.25-.37-2c2.66-.49,5.35-1,8-1.62l.43,2C186.68,63.41,184,64,181.28,64.46Zm-83.92-.4c-2.68-.58-5.38-1.24-8-1.94l.52-1.93c2.6.69,5.27,1.34,7.93,1.92Zm-15-3.94c-2.63-.82-5.26-1.71-7.81-2.65l.69-1.88c2.53.93,5.12,1.81,7.72,2.62ZM67.87,54.84c-2.54-1.06-5.07-2.19-7.53-3.37l.86-1.8C63.63,50.83,66.13,52,68.64,53Zm-14-6.62c-2.41-1.29-4.82-2.66-7.17-4.07l1-1.71c2.32,1.4,4.71,2.75,7.08,4ZM40.62,40.27c-2.28-1.52-4.55-3.12-6.74-4.75l1.19-1.6c2.17,1.62,4.41,3.19,6.66,4.69ZM28.19,31.08c-2.11-1.73-4.22-3.54-6.25-5.38l1.34-1.48c2,1.82,4.09,3.61,6.18,5.31ZM16.69,20.75c-1.94-1.91-3.86-3.91-5.73-5.93l1.47-1.35c1.84,2,3.74,4,5.66,5.86Z"/>\n <path d="M196.38,61.16l-.49-1.94q1.94-.49,3.85-1l.52,1.93Q198.33,60.67,196.38,61.16Z"/>\n <polygon points="1.39 9.88 0 0 9.24 3.73 1.39 9.88"/>\n </svg>\n </div>\n ', l.append(this.container, this.dropZone), this.events.on(this.dropZone, "dragover dragenter", function(t) {
                    t.preventDefault(), e.dropZone.classList.add("fp-hover")
                }), this.events.on(this.dropZone, "dragleave dragend", function() {
                    e.dropZone.classList.remove("fp-hover")
                }), this.events.on(this.dropZone, "drop", function(t) {
                    return e._drop(t)
                })
            }, i.prototype._makeBlockDraggable = function(t) {
                var o = this,
                    s = t.el,
                    r = t.designBlock.blockType === c.HEADER,
                    a = t.designBlock.blockType === c.FOOTER;
                this.dropPlaceholder || (this.dropPlaceholder = this.doc.createElement("DIV"), this.dropPlaceholder.classList.add("fp-drop-placeholder"), this.events.on(this.iframeDoc, "drop", function(t) {
                    return o._drop(t)
                }), this.events.on(this.doc, "drop", function(t) {
                    return o._drop(t)
                }), this.events.on(this.iframeDoc, "dragend", function(t) {
                    return o._drop(t)
                }), this.events.on(this.doc, "dragend", function(t) {
                    return o._drop(t)
                }), this.events.on(this.iframeDoc, "dragenter dragover", function(t) {
                    return t.preventDefault()
                }), this.events.on(this.doc, "dragenter dragover", function(t) {
                    return t.preventDefault()
                })), r || a || s.setAttribute("draggable", "true"), this.events.on(s, "dragover dragenter", function(t) {
                    if (t.preventDefault(), o.activeView === p) {
                        var e = t.clientY,
                            i = l.offset(s).top,
                            n = l.outerHeight(s);
                        r && i < e ? l.after(s, o.dropPlaceholder) : a && i < e ? l.before(s, o.dropPlaceholder) : i + n / 2 < e ? l.after(s, o.dropPlaceholder) : l.before(s, o.dropPlaceholder), o.dropPlaceholder.isVisible = !0, o.refreshIframeSize()
                    }
                }), this.events.on(s, "dragstart", function(t) {
                    if (o.activeView === p) {
                        if (r || a) return t.preventDefault(), t.stopPropagation(), !1;
                        o.body.classList.add("fp-dragging"), o.dragImage = o.doc.createElement("IMG"), o.dragImage.src = "data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==", o.dragImage.style.position = "aboslute", l.append(o.body, o.dragImage), t.dataTransfer.setDragImage(o.dragImage, 0, 0), t.dataTransfer.setData("text/html", null), setTimeout(function() {
                            l.after(s, o.dropPlaceholder), o.dropPlaceholder.style.height = l.outerHeight(s, !0) + "px", o.dropPlaceholder.isVisible = !0, s.classList.add("fp-dragging")
                        }), o.draggingBlock = s
                    }
                    return !0
                })
            }, i.prototype.insertBlock = function(t, e) {
                var i = this,
                    n = new a(this, t);
                if (Array.from(n.el.querySelectorAll("img")).forEach(function(t) {
                        i.events.once(t, "load", function() {
                            return i.refreshIframeSize()
                        }), l.scrollTo(n.el)
                    }), t.blockType === c.HEADER) {
                    var o = this.iframeBody.querySelector("header");
                    o && l.remove(o), l.prepend(this.iframeBody, n.el)
                } else if (t.blockType === c.FOOTER) {
                    var s = this.iframeBody.querySelector("footer");
                    s && l.remove(s), l.append(this.iframeBody, n.el)
                } else if (e && e.isVisible) l.after(e, n.el);
                else {
                    var r = this.iframeBody.querySelector("footer");
                    r ? l.before(r, n.el) : l.append(this.iframeBody, n.el)
                }
                this.refreshBlocks(), this._makeBlockDraggable(n), this.events.on(n.el, "click", function(t) {
                    return t.target && "A" === t.target.tagName ? (t.preventDefault(), !1) : !t.target || "A" !== t.target.tagName || (t.preventDefault(), !1)
                }), this.events.emit("block.inserted", n)
            }, i.prototype.setBlockPlaceholder = function(t) {
                this._blockPlaceholder = t
            }, i.prototype._getHeadHTML = function() {
                return Array.from(this.iframeDoc.querySelectorAll("head > *")).map(function(t) {
                    return t.outerHTML
                }).join("\n ")
            }, i.prototype._getBodyHTML = function() {
                return Array.from(this.iframeDoc.querySelectorAll("body > [data-block-type]")).map(function(t) {
                    return t.outerHTML
                }).join("\n") + "\n " + Array.from(this.iframeDoc.querySelectorAll("body > *:not([data-fp]):not([data-block-type])")).map(function(t) {
                    return t.outerHTML
                }).join("\n")
            }, i.prototype.getHTML = function() {
                var i = this;
                return new Promise(function(t, e) {
                    b._getData(i.data, t, e)
                })
            }, i.prototype._getScripts = function() {
                return Array.from(this.iframeDoc.querySelectorAll("body > *:not([data-fp]):not([data-block-type])")).map(function(t) {
                    return t.outerHTML
                })
            }, i.prototype._getLinks = function() {
                return Array.from(this.iframeDoc.querySelectorAll("head > link")).map(function(t) {
                    return t.outerHTML
                })
            }, i.prototype._getBlockHTML = function() {
                return Array.from(this.iframeDoc.querySelectorAll("body > [data-block-type]")).map(function(t) {
                    return t.outerHTML
                })
            }, i.prototype._getInlineStyle = function() {
                return Array.from(this.iframeDoc.querySelectorAll("head > [data-fp]")).map(function(t) {
                    return t.outerHTML
                })
            }, i.prototype.getJSON = function() {
                var i = this;
                return new Promise(function(t, e) {
                    b._getData(i.data, t, e, !0)
                })
            }, i.prototype.setHTML = function(t) {
                var e = (new DOMParser).parseFromString(t, "text/html"),
                    i = e.querySelectorAll("body > [data-block-type]");
                if (i && i.length) {
                    this._initIframe(e), this.setView(h), this._initEmptyBlocks(), this.dropPlaceholder && (this.dropPlaceholder.remove(), this.dropPlaceholder = null);
                    for (var n = 0; n < i.length; n++) {
                        var o = {
                            blockType: i[n].getAttribute("data-block-type"),
                            template: i[n].outerHTML,
                            render: c.prototype.render
                        };
                        this.insertBlock(o)
                    }
                    this._initDropZone(), this.refreshBlocks()
                } else alert("Selected file has no valid design blocks. Please upload a valid template.")
            }, i.prototype.setJSON = function(t) {
                var e = JSON.parse(t),
                    i = "",
                    n = "";
                for (var o in e) "blocks" === o ? n += e[o].join("") : i += e[o].join("");
                if (i && n) {
                    var s = "<!DOCTYPE html>\n <html>\n <head>\n " + i + "\n </head>\n <body>\n " + n + "\n </body>\n </html>";
                    this.setHTML(s)
                } else alert("Please load a valid template.")
            }, i.prototype.uploadTemplate = function(t) {
                var e = this;
                if ("text/html" === t.type) {
                    var i = new FileReader;
                    i.onloadend = function() {
                        e.setHTML(i.result)
                    }, i.readAsText(t)
                } else alert("Only HTML files are supported. Please upload a valid HTML template.")
            }, i
        }();
    return C.Events = D, C.Helpers = l, C.RegisterDesignBlock = c.Register, C.Button = u, C
});

/*
* Froala Pages v1.1.0 (https://github.com/froala-labs/froala-pages#readme)
* Copyright 2017-2020
* Licensed under Froala Pages Terms (https://www.froala.com/pages/terms)
*/


/* BASIC DESIGN BLOCKS */

!function (n, a) {"object" == typeof exports && "undefined" != typeof module ? a(require("FroalaPages")) : "function" == typeof define && define.amd ? define(["FroalaPages"], a) : a(n.FroalaPages)}(this, function (n) {
	"use strict";
	(n = n && n.hasOwnProperty("default") ? n.default : n).RegisterDesignBlock("Basic",'<section class="fdb-block" name="block-1"><div class="container"><div class="row justify-content-center"><div class="col col-md-10 col-lg-8 align-self-center text-center"><h2><?php echo OUR_COMPANY_NAME; ?> Design Blocks</h2></div></div></div></section>',"basic/1.jpg"),
	n.RegisterDesignBlock("Basic", '<section class="fdb-block" name="block-2"><div class="container"><div class="row justify-content-center"><div class="col col-md-10 col-lg-8 align-self-center text-center"><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in <a href="#">Bookmarksgrove</a> right at the coast of the Semantics, a large language ocean.</p></div></div></div></section>', "basic/2.jpg"),
	n.RegisterDesignBlock("Basic", '<section class="fdb-block" name="block-3"><div class="container"><div class="row justify-content-center"><div class="col col-md-10 col-lg-8 align-self-center text-center"><h2><?php echo OUR_COMPANY_NAME; ?> Design Blocks</h2><p class="lead">Even the all-powerful Pointing has no control about the blind texts it is an almost unorthographic life One day however a small line of blind text by the name of Lorem Ipsum decided to leave for the far <a href="#">World of Grammar</a>.</p></div></div></div></section>', "basic/3.jpg"),
	n.RegisterDesignBlock("Basic", '<section class="fdb-block" name="block-4"><div class="container"><div class="row"><div class="col col-md-10 col-lg-8 text-left"><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean.</p></div></div></div></section>', "basic/4.jpg"),
	n.RegisterDesignBlock("Basic", '<section class="fdb-block" name="block-5"><div class="container"><div class="row justify-content-end"><div class="col col-md-10 col-lg-8 text-left"><p class="lead">Even the all-powerful Pointing has no control about the blind texts it is an almost unorthographic life One day however a small line of blind text by the name of Lorem Ipsum decided to leave for the far <a href="#">World of Grammar</a>.</p></div></div></div></section>', "basic/5.jpg"),
	n.RegisterDesignBlock("Basic", '<section class="fdb-block" name="block-6"><div class="container"><div class="row"><div class="col text-left"><h2>Far far away...</h2><p>Far far away, behind the word mountains, far from the countries <a href="#">Vokalia</a> and <a href="#">Consonantia</a>, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean. A small river named Duden flows by their place and supplies it with the necessary regelialia. It is a paradisematic country, in which roasted parts of sentences fly into your mouth.</p><p>On her way she met a copy. The copy warned the Little Blind Text, that where it came from it would have been rewritten a thousand times and everything that was left from its origin would be the word "and" and the <a href="#">Little Blind Text</a> should turn around and return to its own, safe country. But nothing the copy said could convince her and so it didn’t take long until a few insidious Copy Writers ambushed her, made her drunk with Longe and Parole and dragged her into their agency, where they abused her for their.</p></div></div></div></section>', "basic/6.jpg"),
	n.RegisterDesignBlock("Basic", '<section class="fdb-block" name="block-7"><div class="container"><div class="row"><div class="col text-center"><h2><?php echo OUR_COMPANY_NAME; ?> Design Blocks</h2><div class="row text-left pt-15"><div class="col-12 col-md-6 mb-25 mb-md-0"><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean. A small river named Duden flows by their place far far away.</p></div><div class="col-12 col-md-6"><p class="lead">Separated they live in Bookmarksgrove right at the coast of the Semantics, far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast.</p></div></div></div></div></div></section>', "basic/7.jpg"),
	n.RegisterDesignBlock("Basic", '<section class="fdb-block" name="block-8"><div class="container"><div class="row"><div class="col"><div class="row"><div class="col-12 col-md-6 mb-25 mb-md-0"><h2 class="mb-25">Design Block Left</h2><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean. A small river named Duden flows by their place far far away.</p></div><div class="col-12 col-md-6"><h2 class="mb-25">Design Block Right</h2><p class="lead">Separated they live in Bookmarksgrove right at the coast of the Semantics, far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast.</p></div></div></div></div></div></section>', "basic/8.jpg"),
	n.RegisterDesignBlock("Basic", '<section class="fdb-block" name="block-9"><div class="container"><div class="row"><div class="col"><h2 class="mb-25 text-center">Design Blocks for Three</h2><div class="row"><div class="col-12 col-lg-4 mb-25 mb-lg-0"><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean.</p></div><div class="col-12 col-lg-4 mb-25 mb-lg-0"><p class="lead">Separated they live in Bookmarksgrove right at the coast of the Semantics, far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts right at the ocean coast.</p></div><div class="col-12 col-lg-4"><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean.</p></div></div></div></div></div></section>', "basic/9.jpg")
}),

/* CONTENT DESIGN BLOCKS */

function (n, a) {"object" == typeof exports && "undefined" != typeof module ? a(require("FroalaPages")) : "function" == typeof define && define.amd ? define(["FroalaPages"], a) : a(n.FroalaPages)}(this, function (n) {
	"use strict";
	(n = n && n.hasOwnProperty("default") ? n.default : n).RegisterDesignBlock("Content", '<section class="fdb-block" name="block-8"><div class="container"><div class="row"><div class="col text-center mb-40"><h2><?php echo OUR_COMPANY_NAME; ?> Design Blocks</h2><p class="lead text-gray">Subtitle text about launch comes here.</p><p class="lead"> <a href="#" class="mx-10">Learn More <i class="fas fa-angle-right"></i></a> <a href="#" class="mx-10">Buy <i class="fas fa-angle-right"></i></a> </p></div></div><div class="row justify-content-center"><div class="col-8 col-md-6"><img alt="image" class="img-fluid" src="{{imagesDir}}/draws/hosting.svg"></div></div></div></section>', "content/8.jpg"),
	n.RegisterDesignBlock("Content", '<section class="fdb-block" name="block-9"><div class="container"><div class="row"><div class="col text-center mb-40"><h2><?php echo OUR_COMPANY_NAME; ?> Design Blocks</h2></div></div><div class="row justify-content-center align-items-center"><div class="col-5 col-md-4"> <img alt="image" class="img-fluid" src="{{imagesDir}}/draws/developer.svg"> </div><div class="offset-1 col-5 col-md-4"> <img alt="image" class="img-fluid" src="{{imagesDir}}/draws/git.svg"> </div></div></div></section>', "content/9.jpg"),
	n.RegisterDesignBlock("Content", '<section class="fdb-block" name="block-10"><div class="container"><div class="row"><div class="col text-center mb-40"><h2><?php echo OUR_COMPANY_NAME; ?> Design Blocks</h2></div></div><div class="row justify-content-center align-items-center"><div class="col-4 col-md-3-half col-lg-3"> <img alt="image" class="img-fluid" src="{{imagesDir}}/draws/design-life.svg"> </div><div class="col-4 col-md-3-half offset-lg-half col-lg-3"> <img alt="image" class="img-fluid" src="{{imagesDir}}/draws/designer.svg"> </div><div class="col-4 col-md-3-half offset-lg-half col-lg-3"> <img alt="image" class="img-fluid" src="{{imagesDir}}/draws/design-community.svg"> </div></div></div></section>', "content/10.jpg"),
	n.RegisterDesignBlock("Content", '<section class="fdb-block" name="block-11"><div class="container"><div class="row"><div class="col text-center mb-40"><h2><?php echo OUR_COMPANY_NAME; ?> Design Blocks</h2></div></div><div class="row justify-content-center align-items-center"><div class="col-6 col-md-2-half mb-25 mb-md-0"> <img alt="image" class="img-fluid" src="{{imagesDir}}/shapes/1.svg"> </div><div class="col-6 offset-md-half col-md-2-half mb-25 mb-md-0"> <img alt="image" class="img-fluid" src="{{imagesDir}}/shapes/5.svg"> </div><div class="col-6 offset-md-half col-md-2-half"> <img alt="image" class="img-fluid" src="{{imagesDir}}/shapes/7.svg"> </div><div class="col-6 offset-md-half col-md-2-half"> <img alt="image" class="img-fluid" src="{{imagesDir}}/shapes/4.svg"> </div></div></div></section>', "content/11.jpg"),
	n.RegisterDesignBlock("Content", '<section class="fdb-block" name="block-12a"><div class="container"><div class="row align-items-md-center"><div class="col-12 col-md-6 offset-lg-half col-lg-5-half mb-25 mb-md-0"><h2>Design Blocks</h2><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p></div><div class="col-12 col-md-6 offset-lg-half col-lg-5-half"> <img alt="image" class="img-fluid" src="{{imagesDir}}/shapes/2.svg"> </div></div></div></section>', "content/12a.jpg"),
	n.RegisterDesignBlock("Content", '<section class="fdb-block" name="block-12b"><div class="container"><div class="row align-items-md-center"><div class="col-12 col-md-6 offset-lg-half col-lg-5-half mb-25 mb-md-0"><img alt="image" class="img-fluid" src="{{imagesDir}}/shapes/4.svg"> </div><div class="col-12 col-md-6 offset-lg-half col-lg-5-half"><h2>Design Blocks</h2><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p></div></div></div></section>', "content/12b.jpg"),
	n.RegisterDesignBlock("Content", '<section class="fdb-block" name="block-13"><div class="container"><div class="row justify-content-center"><div class="col col-md-8 text-center"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/gift.svg"> <p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean.</p></div></div></div></section>', "content/13.jpg"),
	n.RegisterDesignBlock("Content", '<section class="fdb-block" name="block-14"><div class="container"><div class="row justify-content-center"><div class="col-12 col-md-10 col-lg-8 text-center"><div class="row justify-content-center mb-40"><div class="col-4 col-sm-3 col-md-2"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/layers.svg"></div><div class="col-4 col-sm-3 col-md-2"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/map.svg"></div><div class="col-4 col-sm-3 col-md-2"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/monitor.svg"></div></div><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean.</p></div></div></div></section>', "content/14.jpg"),
	n.RegisterDesignBlock("Content", '<section class="fdb-block" name="block-15"><div class="container"><div class="row align-items-center"><div class="col-12 col-md-6 col-lg-5-half mb-25 mb-md-0"> <img alt="image" class="img-fluid" src="{{imagesDir}}/draws/smile.svg"> </div><div class="col-12 col-md-6 offset-lg-1 col-lg-5-half text-left"><h2><?php echo OUR_COMPANY_NAME; ?> Blocks</h2><p class="lead mb-30">A small river named Duden flows by their place and supplies it with the necessary regelialia. It is a paradisematic country, in which roasted parts of sentences fly into your mouth.</p><p><a class="btn btn-secondary" href="#">Download</a></p></div></div></div></section>', "content/15.jpg"),
	n.RegisterDesignBlock("Content", '<section class="fdb-block" name="block-16" style="background-image: url({{imagesDir}}/shapes/8.svg)"><div class="container"><div class="row align-items-center"><div class="col-12 col-md-6 col-lg-5-half mb-25 mb-md-0"> <img alt="image" class="w-60px" src="{{imagesDir}}/icons/github.svg"><h2>Design Blocks</h2><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p></div><div class="col-10 col-sm-6 offset-lg-1 col-lg-5-half mx-auto"> <img alt="image" class="img-fluid rounded-0" src="{{imagesDir}}/draws/chat.svg"> </div></div></div></section>', "content/16.jpg"),
	n.RegisterDesignBlock("Content", '<section class="fdb-block" name="block-17"><div class="container"><div class="row align-items-center"><div class="col-10 col-sm-6 offset-md-1 col-md-5 mx-auto mb-25 mb-md-0 mr-md-0"> <img alt="image" class="img-fluid rounded-0" src="{{imagesDir}}/draws/chatting.svg"> </div><div class="col-12 col-md-5"><h2>Design Blocks</h2><p class="lead mb-30">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p><p><a class="btn btn-primary" href="#">Download</a></p></div></div></div></section>', "content/17.jpg"),
	n.RegisterDesignBlock("Content", '<section class="fdb-block" name="block-18"><div class="container"><div class="row align-items-center"><div class="col-12 offset-lg-1 col-lg-5 mb-50 mb-lg-0"><h2>Design Blocks</h2><p class="lead mb-40">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p><p><strong>Works in every browser:</strong></p><div class="font-28 text-muted"><a href="#" title="link info"><i class="fa fa-chrome mr-15"></i></a><a href="#" title="link info"><i class="fa fa-safari mr-15"></i></a><a href="#" title="link info"><i class="fa fa-firefox mr-15"></i></a><a href="#" title="link info"><i class="fa fa-edge"></i></a></div></div><div class="col-12 col-md-8 col-lg-5 mx-auto ml-lg-0"> <img alt="image" class="img-fluid" src="{{imagesDir}}/draws/browsers.svg"> </div></div></div></section>', "content/18.jpg"),
	n.RegisterDesignBlock("Content", '<section class="fdb-block" name="block-19"><div class="container"><div class="row"><div class="col-12 col-md-6 mb-50 mb-md-0"> <img alt="image" class="w-60px" src="{{imagesDir}}/icons/gift.svg"><h3><strong>Awesome Things</strong></h3><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Far from the countries Vokalia and Consonantia.</p></div><div class="col-12 col-md-6"> <img alt="image" class="w-60px" src="{{imagesDir}}/icons/cloud.svg"><h3><strong>More Awesomeness</strong></h3><p class="lead">Separated they live in Bookmarksgrove right at the coast of the Semantics, far far away, behind the word mountains, far from the countries <a href="#">Vokalia and Consonantia</a>, there live. </p></div></div></div></section>', "content/19.jpg"),
	n.RegisterDesignBlock("Content", '<section class="fdb-block" name="block-20"><div class="container bg-shape-right bg-position-rc inset-md-1 mr-lg-auto" style="background-image: url({{imagesDir}}/shapes/10.svg);"><div class="row py-40 py-md-60"><div class="col-12 col-sm-10 offset-md-1 col-md-8 offset-lg-2 col-lg-6 offset-xl-2-half col-xl-5 mx-auto"><div class="fdb-box"><div class="row justify-content-center"><div class="col-12 text-center"><h2><?php echo OUR_COMPANY_NAME; ?> Design Blocks</h2><p class="lead mb-30">When she reached the first hills of the Italic Mountains, she had a last view back on the skyline of her hometown Bookmarksgrove</p><p class="h3"><a href="#">Learn More <i class="fas fa-angle-right"></i></a></p></div></div></div></div></div></div></section>', "content/20.jpg"),
	n.RegisterDesignBlock("Content", '<section class="fdb-block" name="block-21"><div class="container bg-shape-left bg-position-lc offset-md-1 ml-lg-auto" style="background-image: url({{imagesDir}}/shapes/9.svg);"><div class="row py-40 py-md-60"><div class="col-12 col-sm-10 inset-md-1 col-md-8 inset-lg-2 col-lg-6 inset-xl-2-half col-xl-5 mx-auto"><div class="fdb-box fdb-touch"><div class="row justify-content-center"><div class="col-12 text-center"><h2><?php echo OUR_COMPANY_NAME; ?> Design Blocks</h2><p class="lead mb-30">When she reached the first hills of the Italic Mountains, she had a last view back on the skyline of her hometown Bookmarksgrove</p><p><a href="#" class="btn btn-primary btn-lg">Register</a></p></div></div></div></div></div></div></section>', "content/21.jpg"),
	n.RegisterDesignBlock("Content", '<section class="fdb-block" name="block-22"><div class="container"><div class="row justify-content-center"><div class="col-12 col-lg-8 col-xl-6 text-center"> <img alt="image" class="w-250px" src="{{imagesDir}}/logo.png"><h2><?php echo OUR_COMPANY_NAME; ?> Design Blocks</h2><p class="lead mb-50">Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean. A small river named Duden flows by their place and supplies</p><p class="mb-15"><a href="#" class="btn btn-primary btn-lg">Download Now</a></p><p>Latest Version: 2.3.5</p></div></div></div></section>', "content/22.jpg"),
	n.RegisterDesignBlock("Content", '<section class="fdb-block" name="block-23"><div class="container"><div class="row align-items-center"><div class="col-10 col-sm-6 col-md-5 col-lg-4 mx-auto mb-50 mb-md-0"> <img alt="image" class="img-fluid rounded-0" src="{{imagesDir}}/draws/iphone-hand.svg"> </div><div class="col-12 col-md-7 col-lg-6 ml-md-auto"> <img alt="image" class="w-60px" src="{{imagesDir}}/icons/gift.svg"><h2>Design Blocks</h2><p class="lead mb-30">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts</p><p> <a class="btn btn-secondary btn-md" href="#">Download</a> <a class="btn btn-dark btn-md ml-15" href="#">Register</a> </p></div></div></div></section>', "content/23.jpg"),
	n.RegisterDesignBlock("Content", '<section class="fdb-block" name="block-24"><div class="container"><div class="row align-items-center"><div class="col-12 col-md-7 col-lg-6 mb-50 mb-md-0"><h2>Design Blocks</h2><p class="lead mb-40">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts</p><p><img alt="image" class="h-30px h-xl-40px mr-15" src="{{imagesDir}}/customers/samsung.svg"><img alt="image" class="h-30px h-xl-40px mr-15" src="{{imagesDir}}/customers/adobe.svg"><img alt="image" class="h-30px h-xl-40px" src="{{imagesDir}}/customers/amazon.svg"> </p></div><div class="col-10 col-sm-6 col-md-5 col-lg-4 mx-auto"> <img alt="image" class="img-fluid rounded-0" src="{{imagesDir}}/draws/customer-survey.svg"> </div></div></div></section>', "content/24.jpg"),
	n.RegisterDesignBlock("Content", '<section class="fdb-block" name="block-25"><div class="container"><div class="row justify-content-center"><div class="col-12 col-lg-10 mb-40 text-center"><h2><?php echo OUR_COMPANY_NAME; ?> Design Blocks is Open Source and easy to use</h2></div></div><div class="row justify-content-center"><div class="col-10 col-md-8 col-xl-6"> <img alt="image" class="img-fluid" src="{{imagesDir}}/draws/android.svg"> </div></div></div></section>', "content/25.jpg"),
	n.RegisterDesignBlock("Content", '<section id="hero-wrap" class="fdb-block hero-wrap position-relative h-500px h-md-450px h-xl-550px px-0 py-0 my-0" name="block-25a"><div class="hero-img-wrap"><img class="cover-full h-500px h-md-450px h-xl-550px" src="{{imagesDir}}/photos/hero-bg-lg.jpg" alt="image"/></div><div class="section-overlay-1"></div><div class="section-overlay bg-gradient-top-33-100"></div><div class="container position-absolute absolute-center top-0"><div class="row h-500px h-md-450px h-xl-550px"><div class="hero-text-wrap col-12 offset-md-1 col-md-10 offset-lg-2 col-lg-8 align-self-end mb-60"><div id="heroCarousel" class="carousel slide" data-ride="carousel" data-interval="false"><div class="carousel-inner text-center text-white"><div class="carousel-item active"><h3 class="border-after border-light-s3-after font-600 font-heading-md--2 font-heading-xl-0">The full gamut of marketing solutions.</h3><h4 class="font-500 font-heading-xl--5">Managed web hosting + DNS level site protection.</h4><p class="mb-0 font-body-8 font-body-md-12 font-body-xl-14 font-700 italic text-warning">SEARCH ENGINE OPTIMIZED</p></div></div></div></div></div></div></section>', "content/25a.jpg"),
	n.RegisterDesignBlock("Content", '<section class="fdb-block py-md-0" name="block-26"><div class="container"><div class="row justify-content-center justify-content-lg-around align-items-center"><div class="col-12 col-md-6 col-lg-5-half align-self-md-stretch text-center mb-30 mb-md-0"><p class="h-md-100"><img class="cover-full my-0 h-md-100" src="{{imagesDir}}/people/5.jpg" alt="image"/></p></div><div class="col-12 col-md-6 col-lg-5-half py-md-15 text-center"><h2><?php echo OUR_COMPANY_NAME; ?> Blocks</h2><p class="mb-25">When she reached the first hills of the Italic Mountains, she had a last view back on the skyline of her hometown Bookmarksgrove</p><p><a href="#">Learn More <i class="fas fa-angle-right"></i></a></p></div></div></div></section>', "content/26.jpg"),
	n.RegisterDesignBlock("Content", '<section class="fdb-block py-md-0" name="block-27"><div class="container"><div class="row justify-content-center justify-content-lg-around align-items-center"><div class="col-12 col-md-6 col-lg-5-half align-self-md-stretch order-md-2 mb-30 mb-md-0 text-center"><p class="h-md-100"><img class="cover-full my-0 h-md-100" src="{{imagesDir}}/people/6.jpg" alt="image" /></p></div><div class="col-12 col-md-6 col-lg-5-half order-md-1 py-md-15 text-center"><h2><?php echo OUR_COMPANY_NAME; ?> Blocks</h2><p class="mb-25">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p><p class="mb-40"><a class="btn btn-secondary" href="#">Button</a></p><p class="mb-15">Follow us on</p><div class="font-20"><?php if (PROP_SOCMED_TWITTER_FULLURL != '') { ?><a class="mx-10 text-secondary" href="<?php echo PROP_SOCMED_TWITTER_FULLURL; ?>" target="_blank"><i class="fa fa-twitter"></i></a><?php } ?><?php if (PROP_SOCMED_FACEBOOK_FULLURL != '') { ?><a class="mx-10 text-secondary" href="<?php echo PROP_SOCMED_FACEBOOK_FULLURL; ?>" target="_blank"><i class="fa fa-facebook"></i></a><?php } ?><?php if (PROP_SOCMED_INSTAGRAM != '') { ?><a class="mx-10 text-secondary" href="<?php echo PROP_SOCMED_INSTAGRAM; ?>" target="_blank"><i class="fa fa-instagram"></i></a><?php } ?><?php if (PROP_SOCMED_YOUTUBE != '') { ?><a class="mx-10 text-secondary" href="<?php echo PROP_SOCMED_YOUTUBE; ?>" target="_blank"><i class="fa fa-youtube"></i></a><?php } ?><?php if (PROP_SOCMED_PINTEREST != '') { ?><a class="mx-10 text-secondary" href="<?php echo PROP_SOCMED_PINTEREST; ?>" target="_blank"><i class="fa fa-pinterest"></i></a><?php } ?><?php if (PROP_SOCMED_LINKEDIN != '') { ?><a class="mx-10 text-secondary" href="<?php echo PROP_SOCMED_LINKEDIN; ?>" target="_blank"><i class="fa fa-linkedin"></i></a><?php } ?></div></div></div></div></section>', "content/27.jpg"),
	n.RegisterDesignBlock("Content", '<section class="fdb-block bg-dark" name="block-28"><div class="container"><div class="row text-center"><div class="col-12"><h2>Made with <i class="fas fa-heart text-danger font-26"></i> by <?php echo OUR_COMPANY_NAME; ?></h2></div></div></div></section>', "content/28.jpg"),
	n.RegisterDesignBlock("Content", '<section class="fdb-block" name="block-29"><div class="container"><div class="row align-items-stretch text-center gutters-md-half"><div class="col-8 col-md-4 col-xl-4-half"> <img alt="image" class="cover-full h-100" src="{{imagesDir}}/photos/map-1.jpg"> </div><div class="col-4 col-md-2 col-xl-2-half"><div class="row align-items-stretch h-100"><div class="col-12 mb-auto pb-lg-15"> <img alt="image" class="cover-full" src="{{imagesDir}}/photos/map-2.jpg"> </div><div class="col-12 mt-auto"> <img alt="image" class="cover-full" src="{{imagesDir}}/photos/map-3.jpg"> </div></div></div><div class="col-12 col-md-6 col-lg-5 col-xl-4-half align-self-md-center ml-auto mt-50 mt-md-0"><div class="px-md-10"> <img alt="image" class="fdb-icon" src="{{imagesDir}}/icons/github.svg"><h2>Design Blocks</h2><p class="lead mb-0">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia. Right at the coast of the Semantics, a large language ocean.</p></div></div></div></div></section>', "content/29.jpg"),
	n.RegisterDesignBlock("Content", '<section class="fdb-block" name="block-30"><div class="container"><div class="row align-items-center gutters-lg-half"><div class="col-6 col-lg-3"> <img alt="image" class="img-fluid" src="{{imagesDir}}/photos/fireworks-1.jpg"> </div><div class="col-6 col-lg-3"> <img alt="image" class="img-fluid" src="{{imagesDir}}/photos/fireworks-2.jpg"> </div><div class="col-12 col-lg-6 mt-25 mt-lg-0"><div class="pl-lg-25"><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove.</p><p class="lead">Right at the coast of the Semantics, a large language ocean. A small river named Duden. <a href="#">[Read More]</a></p></div></div></div></div></section>', "content/30.jpg"),
	n.RegisterDesignBlock("Content", '<section class="fdb-block" name="block-31"><div class="container"><div class="row align-items-center"><div class="col-12 col-md-6 col-lg-4 mb-40 mb-md-0"><h2>Your Website</h2><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p><p class="lead"><a href="#">Read More</a></p></div><div class="col-12 col-md-6 col-lg-4"><h2>Amazing Design</h2><p class="lead">Right at the coast of the Semantics, a large language ocean. A small river named Dude a rge language ocean there live the blind.</p><p class="lead"><a href="#">Read More</a></p></div><div class="col-12 col-md-8 col-lg-4 mx-auto mt-50 mt-lg-0"> <img alt="image" class="img-fluid" src="{{imagesDir}}/draws/tabs.svg"> </div></div></div></section>', "content/31.jpg"),
	n.RegisterDesignBlock("Content", '<section class="fdb-block" name="block-32"><div class="container"><div class="row mb-25 text-center"><div class="col-12 offset-lg-1 col-lg-10"><h2><?php echo OUR_COMPANY_NAME; ?> Design Blocks</h2><p class="h4 mt-lg-0 mb-lg-10"><em>Right at the coast of the Semantics, a large language ocean.</em></p></div></div><div class="row text-center"><div class="col-12 col-sm-10 col-md-6 offset-lg-1 col-lg-5 mx-auto mb-40 m-md-0"> <img alt="image" class="cover-full h-300px h-xl-325px" src="{{imagesDir}}/draws/tenis.svg"><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia.</p></div><div class="col-12 col-sm-10 col-md-6 col-lg-5 mx-auto m-md-0"> <img alt="image" class="cover-full h-300px h-xl-325px" src="{{imagesDir}}/draws/basketball.svg"><p class="lead">Right at the coast of the Semantics, a large language ocean. A small river named Duden.</p></div></div></div></section>', "content/32.jpg"),
	n.RegisterDesignBlock("Content", '<section class="fdb-block" name="block-33"><div class="container"><div class="row align-items-center"><div class="col-10 col-md-6 col-lg-4 mx-auto mb-40 m-lg-0"> <img alt="image" class="img-fluid" src="{{imagesDir}}/draws/opened.svg"> </div><div class="col-12 offset-lg-1 col-lg-7"><h2><?php echo OUR_COMPANY_NAME; ?> Design Blocks</h2><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics.</p><div class="row mt-40 mt-lg-0"><div class="col-12 col-md-6 mb-25 mb-md-0"><h4>Open Source</h4><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia.</p></div><div class="col-12 col-md-6"><h4>Bootstrap</h4><p class="lead">Right at the coast of the Semantics, a large language ocean. A small river named Duden.</p></div></div></div></div></div></section>', "content/33.jpg")
}),

/* FEATURES DESIGN BLOCKS */

function (n, a) {"object" == typeof exports && "undefined" != typeof module ? a(require("FroalaPages")) : "function" == typeof define && define.amd ? define(["FroalaPages"], a) : a(n.FroalaPages)}(this, function (n) {
	"use strict";
	(n = n && n.hasOwnProperty("default") ? n.default : n).RegisterDesignBlock("Features", '<section class="fdb-block" name="block-1"><div class="container"><div class="row justify-content-center justify-content-lg-between align-items-center"><div class="col-10 col-md-5 col-lg-4-half mb-25 mb-md-0"><img alt="image" class="img-fluid" src="{{imagesDir}}/draws/designer.svg"></div><div class="col-12 col-md-7"><h3 class="mb-15"><strong>Feature Right</strong></h3><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean.</p><p class="font-18"><a href="#">Learn More <i class="fas fa-angle-right"></i></a></p></div></div></div></section>', "features/1.jpg"),
	n.RegisterDesignBlock("Features", '<section class="fdb-block" name="block-2"><div class="container"><div class="row justify-content-center justify-content-lg-between align-items-center"><div class="col-10 col-md-5 col-lg-4-half mb-25 mb-md-0 order-md-last"><img alt="image" class="img-fluid" src="{{imagesDir}}/draws/design-life.svg"></div><div class="col-12 col-md-7"><h3 class="mb-15"><strong>Feature Left</strong></h3><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean.</p><p class="font-18"><a href="#">Learn More <i class="fas fa-angle-right"></i></a></p></div></div></div></section>', "features/2.jpg"),
	n.RegisterDesignBlock("Features", '<section class="fdb-block" name="block-3"><div class="container"><div class="row justify-content-lg-around text-center gutters-lg-0"><div class="col-12 col-sm-6 col-lg-5 col-xl-4 mb-50 mb-sm-0"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/layers.svg"><h3><strong>Feature 1</strong></h3><p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p></div><div class="col-12 col-sm-6 col-lg-5 col-xl-4"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/github.svg"><h3><strong>Feature 2</strong></h3><p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p></div></div></div></section>', "features/3.jpg"),
	n.RegisterDesignBlock("Features", '<section class="fdb-block" name="block-4"><div class="container"><div class="row justify-content-center mb-40"><div class="col-12 col-lg-11 col-xl-10"><h2><?php echo OUR_COMPANY_NAME; ?> Design Blocks</h2><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean. On her way she met a copy. The copy warned the Little Blind Text, that where it came from it would have been rewritten a thousand times.</p></div></div><div class="row justify-content-lg-around gutters-lg-0"><div class="col-12 col-md-6 col-lg-5 col-xl-4 mb-50 mb-sm-0"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/layers.svg"><h3><strong>Feature 1</strong></h3><p>It is a paradisematic country, in which roasted parts of sentences fly into your mouth. Even the all-powerful Pointing has no control about the blind texts it is an almost unorthographic life.</p></div><div class="col-12 col-md-6 col-lg-5 col-xl-4"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/package.svg"><h3><strong>Feature 2</strong></h3><p>It is a paradisematic country, in which roasted parts of sentences fly into your mouth. Even the all-powerful Pointing has no control about the blind texts it is an almost unorthographic life.</p></div></div></div></section>', "features/4.jpg"),
	n.RegisterDesignBlock("Features", '<section class="fdb-block" name="block-5"><div class="container"><div class="row justify-content-center"><div class="col-12 col-lg-11 col-xl-10 mb-40"><h2><?php echo OUR_COMPANY_NAME; ?> Design Blocks</h2><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics.</p></div><div class="col-12 col-lg-11 col-xl-10 mb-40"><img alt="image" class="cover-full img-fluid" src="{{imagesDir}}/draws/android.svg"></div></div><div class="row justify-content-lg-around gutters-lg-0"><div class="col-12 col-md-6 col-lg-5 col-xl-4 mb-50 mb-sm-0"><h3><strong>Feature One</strong></h3><p>It is a paradisematic country, in which roasted parts of sentences fly into your mouth. Even the all-powerful Pointing has no control about the blind texts it is an almost unorthographic life. On her way she met a copy. The copy warned the Little Blind Text, that where it came from it would have been rewritten a thousand times.</p><p class="font-18"><a href="#">Learn More <i class="fas fa-angle-right"></i></a></p></div><div class="col-12 col-md-6 col-lg-5 col-xl-4"><h3><strong>Feature Two</strong></h3><p>It is a paradisematic country, in which roasted parts of sentences fly into your mouth. Even the all-powerful Pointing has no control about the blind texts it is an almost unorthographic life. On her way she met a copy. The copy warned the Little Blind Text, that where it came from it would have been rewritten a thousand times.</p><p class="font-18"><a href="#">Learn More <i class="fas fa-angle-right"></i></a></p></div></div></div></section>', "features/5.jpg"),
	n.RegisterDesignBlock("Features", '<section class="fdb-block" name="block-6"><div class="container"><div class="row justify-content-center align-items-lg-center"><div class="col-12 col-lg-6 mt-40 mt-lg-0"><div class="row"><div class="col-12 mb-40"><h2><?php echo OUR_COMPANY_NAME; ?> Design Blocks</h2><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated, they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean.</p></div><div class="col-12 col-md-6 mb-40 mb-md-0"><h4 class="mb-15"><strong>Feature One</strong></h4><p class="mb-15">Far far away, behind the word mountains, there live the little blind texts.</p><p class="font-17"><a href="#">Learn More <i class="fas fa-angle-right"></i></a></p></div><div class="col-12 col-md-6 mb-40 mb-md-0"><h4 class="mb-15"><strong>Feature Two</strong></h4><p class="mb-15">Separated, they live in Bookmarksgrove right at the coast of the Semantics.</p><p class="font-17"><a href="#">Learn More <i class="fas fa-angle-right"></i></a></p></div></div></div><div class="col-12 col-md-10 col-lg-6 order-first order-lg-last"><img alt="image" class="cover-full img-fluid" src="{{imagesDir}}/draws/scrum.svg"></div></div></div></section>', "features/6.jpg"),
	n.RegisterDesignBlock("Features", '<section class="fdb-block" name="block-7"><div class="container"><div class="row justify-content-lg-center align-items-lg-center"><div class="col-12 col-lg-7 col-xl-8"><div class="row justify-content-md-between"><div class="col-12 mb-40"><h2>Design Features</h2><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated, they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean.</p></div><div class="col-12 col-md-7-half col-lg-12 align-self-md-center"><div class="row align-items-lg-center"><div class="col-12 col-lg-2 col-xl-1-half mb-20 mb-lg-30"><img alt="image" class="w-60px w-lg-70px" src="{{imagesDir}}/icons/gift.svg"></div><div class="col-12 col-lg-10 mb-40 mb-lg-30"><p class="">A small river named Duden flows by their place and supplies it with the necessary regelialia. It is a paradisematic country, in which roasted parts of sentences.</p></div><div class="col-12 col-lg-2 col-xl-1-half mb-20 mb-lg-0"><img alt="image" class="w-60px w-lg-70px" src="{{imagesDir}}/icons/map-pin.svg"></div><div class="col-12 col-lg-10"><p class="">When she reached the first hills of the Italic Mountains, she had a last view back on the skyline of her hometown Bookmarksgrove, there live the blind texts.</p></div></div></div><div class="d-md-block-only col-md-4"><img alt="image" class="cover-full img-fluid" src="{{imagesDir}}/draws/simple-iphone.svg"></div></div></div><div class="d-none d-lg-block col-lg-4 col-xl-3"><img alt="image" class="cover-full img-fluid" src="{{imagesDir}}/draws/simple-iphone.svg"></div></div></div></section>', "features/7.jpg"),
	n.RegisterDesignBlock("Features", '<section class="fdb-block" name="block-8"><div class="container"><div class="row text-center justify-content-center justify-content-lg-around gutters-lg-0"><div class="col-12 col-lg-11 mb-40"><h2>Three Features</h2></div><div class="col-12 col-md-4 col-lg-3 mb-40 mb-md-0"><h4 class="mb-15"><strong>Feature 1</strong></h4><p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia</p></div><div class="col-12 col-md-4 col-lg-3 mb-40 mb-md-0"><h4 class="mb-15"><strong>Feature 2</strong></h4><p>Separated they live in Bookmarksgrove right at the coast, a large language ocean.</p></div><div class="col-12 col-md-4 col-lg-3"><h4 class="mb-15"><strong>Feature 3</strong></h4><p>A small river named Duden flows by their place and supplies it with the necessary regelialia</p></div></div></div></section>', "features/8.jpg"),
	n.RegisterDesignBlock("Features", '<section class="fdb-block" name="block-9"><div class="container"><div class="row text-center justify-content-center justify-content-lg-around gutters-lg-0"><div class="col-12 col-lg-11 mb-40"><h2>Three Features</h2></div><div class="col-12 col-md-4 col-lg-3 mb-40 mb-md-0"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/layers.svg"><h4 class="mt-20 mb-15"><strong>Feature 1</strong></h4><p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia</p></div><div class="col-12 col-md-4 col-lg-3 mb-40 mb-md-0"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/gift.svg"><h4 class="mt-20 mb-15"><strong>Feature 2</strong></h4><p>Separated they live in Bookmarksgrove right at the coast, a large language ocean.</p></div><div class="col-12 col-md-4 col-lg-3"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/cloud.svg"><h4 class="mt-20 mb-15"><strong>Feature 3</strong></h4><p>A small river named Duden flows by their place and supplies it with the necessary regelialia</p></div></div></div></section>', "features/9.jpg"),
	n.RegisterDesignBlock("Features", '<section class="fdb-block" name="block-10"><div class="container"><div class="row text-center justify-content-center"><div class="col-12 col-md-8 col-lg-4 mb-40 mb-lg-0"><div class="fdb-box fdb-touch"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/map.svg"><h4 class="mt-20 mb-15"><strong>Feature 1</strong></h4><p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia</p></div></div><div class="col-12 col-md-8 col-lg-4 mb-40 mb-lg-0"><div class="fdb-box fdb-touch"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/cloud.svg"><h4 class="mt-20 mb-15"><strong>Feature 2</strong></h4><p>Separated they live in Bookmarksgrove right at the coast, a large language ocean.</p></div></div><div class="col-12 col-md-8 col-lg-4"><div class="fdb-box fdb-touch"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/package.svg"><h4 class="mt-20 mb-15"><strong>Feature 3</strong></h4><p>A small river named Duden flows by their place and supplies it with the necessary regelialia</p></div></div></div></div></section>', "features/10.jpg"),
	n.RegisterDesignBlock("Features", '<section class="fdb-block" name="block-11"><div class="container"><div class="row justify-content-center"><div class="col-12 col-md-8 col-lg-4 mb-40 mb-lg-0"><div class="fdb-box fdb-touch"><h3 class="mt-20 mb-15"><strong>Feature 1</strong></h3><p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia</p><p class="font-17"><a href="#">Learn More <i class="fas fa-angle-right"></i></a></p></div></div><div class="col-12 col-md-8 col-lg-4 mb-40 mb-lg-0"><div class="fdb-box fdb-touch"><h3 class="mt-20 mb-15"><strong>Feature 2</strong></h3><p>Separated they live in Bookmarksgrove right at the coast, a large language ocean.</p><p class="font-17"><a href="#">Learn More <i class="fas fa-angle-right"></i></a></p></div></div><div class="col-12 col-md-8 col-lg-4"><div class="fdb-box fdb-touch"><h3 class="mt-20 mb-15"><strong>Feature 3</strong></h3><p>A small river named Duden flows by their place and supplies it with the necessary regelialia</p><p class="font-17"><a href="#">Learn More <i class="fas fa-angle-right"></i></a></p></div></div></div></div></section>', "features/11.jpg"),
	n.RegisterDesignBlock("Features", '<section class="fdb-block bg-dark" style="background-image:url({{imagesDir}}/hero/purple.svg)" name="block-12"><div class="container"><div class="row text-center justify-content-center"><div class="col-12 col-lg-10 mb-60 section-dark"><h2 class="text-white"><?php echo OUR_COMPANY_NAME; ?> Design Blocks</h2></div><div class="col-12 col-md-8 col-lg-4 mb-40 mb-lg-0"><div class="fdb-box fdb-touch h-lg-100"><h3 class="mt-20 mb-15"><strong>Feature 1</strong></h3><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia</p><p class="font-17"><a href="#">Learn More <i class="fas fa-angle-right"></i></a></p></div></div><div class="col-12 col-md-8 col-lg-4 mb-40 mb-lg-0"><div class="fdb-box fdb-touch h-lg-100"><h3 class="mt-20 mb-15"><strong>Feature 2</strong></h3><p class="lead">Separated they live in Bookmarksgrove right at the coast, a large language ocean.</p><p class="font-17"><a href="#">Learn More <i class="fas fa-angle-right"></i></a></p></div></div><div class="col-12 col-md-8 col-lg-4"><div class="fdb-box fdb-touch h-lg-100"><h3 class="mt-20 mb-15"><strong>Feature 3</strong></h3><p class="lead">A small river named Duden flows by their place and supplies it with the necessary regelialia</p><p class="font-17"><a href="#">Learn More <i class="fas fa-angle-right"></i></a></p></div></div></div></div></section>', "features/12.jpg"),
	n.RegisterDesignBlock("Features", '<section class="fdb-block" name="block-13"><div class="container"><div class="row justify-content-center justify-content-lg-around gutters-lg-0"><div class="col-12 col-lg-11 mb-40"><h2><?php echo OUR_COMPANY_NAME; ?> Design Blocks</h2><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean.</p></div><div class="col-12 col-md-4 col-lg-3 mb-50 mb-md-0"><img alt="image" class="img-fluid rounded" src="{{imagesDir}}/hero/blue.svg"><h4 class="mt-20 mb-15"><strong>Feature One</strong></h4><p>Far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics.</p></div><div class="col-12 col-md-4 col-lg-3 mb-50 mb-md-0"><img alt="image" class="img-fluid rounded" src="{{imagesDir}}/hero/red.svg"><h4 class="mt-20 mb-15"><strong>Feature Two</strong></h4><p>It is a paradisematic country, in which roasted parts of sentences fly into your mouth. Even the all-powerful Pointing has no control about the blind texts.</p></div><div class="col-12 col-md-4 col-lg-3"><img alt="image" class="img-fluid rounded" src="{{imagesDir}}/hero/yellow.svg"><h4 class="mt-20 mb-15"><strong>Feature Three</strong></h4><p>The Big Oxmox advised her not to do so, because there were thousands of bad Commas, wild Question Marks and devious Semikoli, but the little blind text is not.</p></div></div></div></section>', "features/13.jpg"),
	n.RegisterDesignBlock("Features", '<section class="fdb-block" name="block-14"><div class="container"><div class="row justify-content-between align-items-md-center"><div class="d-none d-md-block col-4-half col-lg-3-half"><img alt="image" class="img-fluid" src="{{imagesDir}}/draws/simple-iphone.svg"></div><div class="col-12 col-md-7 col-lg-8"><div class="row align-items-center mb-40"><div class="col-3 col-lg-2-half col-xl-2"><img alt="image" class="img-fluid" src="{{imagesDir}}/icons/layers.svg"></div><div class="col-9 col-lg-9-half"><h4 class="mb-10"><strong>Feature One</strong></h4><p>Even the all-powerful Pointing has no control about the blind texts. Duden flows by their place.</p></div></div><div class="row align-items-center mb-40"><div class="col-3 col-lg-2-half col-xl-2"><img alt="image" class="img-fluid" src="{{imagesDir}}/icons/monitor.svg"></div><div class="col-9 col-lg-9-half"><h4 class="mb-10"><strong>Feature Two</strong></h4><p>A small river named Duden flows by their place and supplies it. Duden flows by their place.</p></div></div><div class="row align-items-center"><div class="col-3 col-lg-2-half col-xl-2"><img alt="image" class="img-fluid" src="{{imagesDir}}/icons/cloud.svg"></div><div class="col-9 col-lg-9-half"><h4 class="mb-10"><strong>Feature Three</strong></h4><p>Duden flows by their place far far away, behind the word mountains of the all-powerful.</p></div></div></div></div></div></section>', "features/14.jpg"),
	n.RegisterDesignBlock("Features", '<section class="fdb-block" name="block-15"><div class="container"><div class="row justify-content-center"><div class="col-12 col-md-10 col-lg-9 mb-60 text-center"><h2><?php echo OUR_COMPANY_NAME; ?> Design Blocks</h2><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean.</p></div></div><div class="row justify-content-between align-items-md-center"><div class="col-12 col-md-6-half col-lg-7-half"><div class="row align-items-center"><div class="col-12 mb-40"><h4 class="mb-15">Feature One</h4><p class="mb-15">A small river named Duden flows by their place and supplies it with the necessary regelialia. It is a paradisematic country, in which roasted parts of sentences.</p><p class="font-17"><a href="#">Learn More <i class="fas fa-angle-right"></i></a></p></div><div class="col-12 mb-40"><h4 class="mb-15">Feature Two</h4><p class="mb-15">When she reached the first hills of the Italic Mountains, she had a last view back on the skyline of her hometown Bookmarksgrove, there live the blind texts.</p><p class="font-17"><a href="#">Learn More <i class="fas fa-angle-right"></i></a></p></div><div class="col-12 mb-40 mb-md-0"><h4 class="mb-15">Feature Three</h4><p class="mb-15">Even the all-powerful Pointing has no control about the blind texts it is an almost unorthographic life One day however a small line of blind text by the name of Lorem Ipsum.</p><p class="font-17"><a href="#">Learn More <i class="fas fa-angle-right"></i></a></p></div></div></div><div class="d-none d-md-block col-5 col-lg-4"><img alt="image" class="img-fluid" src="{{imagesDir}}/draws/simple-iphone.svg"></div></div></div></section>', "features/15.jpg"),
	n.RegisterDesignBlock("Features", '<section class="fdb-block" name="block-16"><div class="container"><div class="row justify-content-around gutters-md-half"><div class="col-12 col-md-4"><div class="service-box style-1"><i class="text-primary far fa-tachometer-alt-fast"></i><div class="service-box-content"><h6 class="service-title transition-after"><a class="d-block tap-target-12" href="#" name="service link">Mobile Responsive</a></h6><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore.</p></div></div></div><div class="col-12 col-md-4"><div class="service-box style-1"><i class="text-primary far fa-tools"></i><div class="service-box-content"><h6 class="service-title transition-after"><a class="d-block tap-target-12" href="#" name="service link">Admin Dashboard</a></h6><p>Nec dui nunc mattis enim ut tellus elementum sagittis. Purus gravida quis blandit turpis fermentum iaculis.</p></div></div></div><div class="col-12 col-md-4"><div class="service-box style-1"><i class="text-primary far fa-search-dollar"></i><div class="service-box-content"><h6 class="service-title transition-after"><a class="d-block tap-target-12" href="#" name="service link">Search Results</a></h6><p>Libero id faucibus nisl tincidunt eget nullam non nisi. Sed faucibus turpis in eu mi bibendum tortor neque.</p></div></div></div></div></div></section>', "features/16.jpg"),
	n.RegisterDesignBlock("Features", '<section class="fdb-block" name="block-17"><div class="container"><div class="row justify-content-around gutters-md-half gutters-lg-10"><div class="col-12 col-md-4 d-flex mb-20 mb-md-0"><div class="service-box style-2 border bg-light-t3"><i class="text-secondary far fa-tachometer-alt-fast"></i><div class="service-box-content"><h6 class="service-title transition-after"><a class="d-block tap-target-12" href="#" name="service link">Mobile Responsive</a></h6><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore.</p></div></div></div><div class="col-12 col-md-4 d-flex mb-20 mb-md-0"><div class="service-box style-2 border bg-light-t3"><i class="text-secondary far fa-tools"></i><div class="service-box-content"><h6 class="service-title transition-after"><a class="d-block tap-target-12" href="#" name="service link">Admin Dashboard</a></h6><p>Nec dui nunc mattis enim ut tellus elementum sagittis. Purus gravida quis blandit turpis fermentum iaculis.</p></div></div></div><div class="col-12 col-md-4 d-flex mb-20 mb-md-0"><div class="service-box style-2 border bg-light-t3"><i class="text-secondary far fa-search-dollar"></i><div class="service-box-content"><h6 class="service-title transition-after"><a class="d-block tap-target-12" href="#" name="service link">Search Results</a></h6><p>Libero id faucibus nisl tincidunt eget nullam non nisi. Sed faucibus turpis in eu mi bibendum tortor neque.</p></div></div></div></div></div></section>', "features/17.jpg"),
	n.RegisterDesignBlock("Features", '<section class="fdb-block" name="block-18"><div class="container"><div class="row style-3 justify-content-around py-lg-20"><div class="col-12 col-md-4 d-md-flex"><div class="service-box style-3 d-md-flex flex-md-column align-self-md-stretch px-md-15"><div class="d-flex align-items-center mb-20"><i class="far fa-tachometer-alt-fast text-primary"></i><h6 class="service-title ml-0 mb-0"><a class="d-block tap-target-12" href="#">Mobile Responsive</a></h6></div><div class="service-box-content"><p class="mb-5">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore.</p></div><a class="hover-arrow text-primary mt-md-auto" href="#" name="service link">Read More</a></div></div><div class="col-12 col-md-4 d-md-flex"><div class="service-box style-3 d-md-flex flex-md-column align-self-md-stretch px-md-15"><div class="d-flex align-items-center mb-20"><i class="far fa-tools text-primary"></i><h6 class="service-title ml-0 mb-0"><a class="d-block tap-target-12" href="#">Admin Dashboard</a></h6></div><div class="service-box-content"><p class="mb-5">Nec dui nunc mattis enim ut tellus elementum sagittis. Purus gravida quis blandit turpis fermentum iaculis.</p></div><a class="hover-arrow text-primary mt-md-auto" href="#" name="service link">Read More</a></div></div><div class="col-12 col-md-4 d-md-flex"><div class="service-box style-3 d-md-flex flex-md-column align-self-md-stretch px-md-15"><div class="d-flex align-items-center mb-20"><i class="far fa-search-dollar text-primary"></i><h6 class="service-title ml-0 mb-0"><a class="d-block tap-target-12" href="#">Search Results</a></h6></div><div class="service-box-content"><p class="mb-5">Libero id faucibus nisl tincidunt eget nullam non nisi. Sed faucibus turpis in eu mi bibendum tortor neque.</p></div><a class="hover-arrow text-primary mt-md-auto" href="#" name="service link">Read More</a></div></div></div></div></section>', "features/18.jpg"),
	n.RegisterDesignBlock("Features", '<section class="fdb-block" name="block-19"><div class="container"><div class="row justify-content-lg-around gutters-lg-0"><div class="col-12 col-lg-10 mb-50 text-center"><h2>Feature Foursome</h2></div><div class="col-12 col-md-6 col-lg-5 mb-40"><h4><strong>Feature One</strong></h4><p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated, they live in Bookmarks Grove, right at the coast of the Semantics.</p></div><div class="col-12 col-md-6 col-lg-5 mb-40"><h4><strong>Feature Two</strong></h4><p>It is a paradisematic country, in which roasted parts of sentences fly into your mouth. Even the all-powerful Pointing has no control about the blind texts it is an almost unorthographic life.</p></div><div class="col-12 col-md-6 col-lg-5 mb-40 mb-md-0"><h4><strong>Feature Three</strong></h4><p>It is a paradisematic country, in which roasted parts of sentences fly into your mouth. Even the all-powerful Pointing has no control about the blind texts it is an almost unorthographic life.</p></div><div class="col-12 col-md-6 col-lg-5 mb-40 mb-md-0"><h4><strong>Feature Four</strong></h4><p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated, they live in Bookmarks Grove, right at the coast of the Semantics.</p></div></div></div></section>', "features/19.jpg"),
	n.RegisterDesignBlock("Features", '<section class="fdb-block" name="block-20"><div class="container"><div class="row justify-content-md-around text-center"><div class="col-12 col-lg-10 mb-50"><h2>Feature Foursome</h2></div><div class="col-12 col-md-6 col-lg-3 mb-40 mb-lg-0"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/monitor.svg"><h4 class="mt-15 mb-15"><strong>Feature One</strong></h4><p>Far far away, behind the word mountains, far from the countries.</p></div><div class="col-12 col-md-6 col-lg-3 mb-40 mb-lg-0"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/map-pin.svg"><h4 class="mt-15 mb-15"><strong>Feature Two</strong></h4><p>It is a paradisematic country, in which roasted parts of sentences.</p></div><div class="col-12 col-md-6 col-lg-3 mb-40 mb-md-0"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/life-buoy.svg"><h4 class="mt-15 mb-15"><strong>Feature Three</strong></h4><p>Even the all-powerful Pointing has no control about the blind texts.</p></div><div class="col-12 col-md-6 col-lg-3"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/package.svg"><h4 class="mt-15 mb-15"><strong>Feature Four</strong></h4><p>Separated, they live in Bookmarks Grove, right at the coast of you.</p></div></div></div></section>', "features/20.jpg"),
	n.RegisterDesignBlock("Features", '<section class="fdb-block" name="block-21"><div class="container"><div class="row justify-content-lg-around text-center"><div class="col-12 col-lg-10 mb-50"><h2>There is a feature for everyone</h2><p class="font-18"><a href="#">See all features <i class="fas fa-angle-right"></i></a></p></div><div class="col-12 col-md-6 col-lg-3 col-xl-2-half mb-50 mb-lg-0"><img alt="image" class="img-fluid rounded" src="{{imagesDir}}/hero/blue.svg"><h4 class="mt-15"><strong>Feature One</strong></h4></div><div class="col-12 col-md-6 col-lg-3 col-xl-2-half mb-50 mb-lg-0"><img alt="image" class="img-fluid rounded" src="{{imagesDir}}/hero/red.svg"><h4 class="mt-15"><strong>Feature Two</strong></h4></div><div class="col-12 col-md-6 col-lg-3 col-xl-2-half mb-50 mb-md-0"><img alt="image" class="img-fluid rounded" src="{{imagesDir}}/hero/purple.svg"><h4 class="mt-15"><strong>Feature Three</strong></h4></div><div class="col-12 col-md-6 col-lg-3 col-xl-2-half"><img alt="image" class="img-fluid rounded" src="{{imagesDir}}/hero/yellow.svg"><h4 class="mt-15"><strong>Feature Four</strong></h4></div></div></div></section>', "features/21.jpg"),
	n.RegisterDesignBlock("Features", '<section class="fdb-block" name="block-22"><div class="container"><div class="row justify-content-center justify-content-lg-between align-items-center mb-40 mb-lg-60"><div class="col-12 col-lg-6-half mb-50 mb-lg-0"><h2><?php echo OUR_COMPANY_NAME; ?> Design Blocks</h2><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean.</p></div><div class="col-12 col-md-10 col-lg-5"><img alt="image" class="img-fluid" src="{{imagesDir}}/draws/developer.svg"></div></div><div class="row text-center text-md-left"><div class="col-12 col-md-6 col-lg-3 mb-50 mb-lg-0"><h4 class="mb-15"><strong>Feature One</strong></h4><p>Even the all-powerful Pointing has no control about the blind texts. Duden flows by their place.</p></div><div class="col-12 col-md-6 col-lg-3 mb-50 mb-lg-0"><h4 class="mb-15"><strong>Feature Two</strong></h4><p>A small river named Duden flows by their place and supplies it. Duden flows by their place.</p></div><div class="col-12 col-md-6 col-lg-3 mb-50 mb-md-0"><h4 class="mb-15"><strong>Feature Three</strong></h4><p>Even the all-powerful Pointing has no control about the blind texts. Duden flows by their place.</p></div><div class="col-12 col-md-6 col-lg-3"><h4 class="mb-15"><strong>Feature Four</strong></h4><p>A small river named Duden flows by their place and supplies it. Duden flows by their place.</p></div></div></div></section>', "features/22.jpg"),
	n.RegisterDesignBlock("Features", '<section class="fdb-block" name="block-23"><div class="container"><div class="row justify-content-center justify-content-lg-between align-items-lg-center"><div class="col-12 col-md-10 col-lg-6 mb-40 mb-lg-0"><img alt="image" class="img-fluid" src="{{imagesDir}}/draws/features.svg"></div><div class="col-12 col-lg-5-half"><div class="row"><div class="col-12 mb-40 mb-lg-30"><h2>Design Blocks</h2></div><div class="col-12 col-md-6 mb-40 mb-lg-30"><h4 class="mb-15"><strong>Feature One</strong></h4><p>Far far away, behind the word mountains.</p></div><div class="col-12 col-md-6 mb-40 mb-lg-30"><h4 class="mb-15"><strong>Feature Two</strong></h4><p>Separated they live in Bookmarks Grove.</p></div><div class="col-12 col-md-6 mb-40 mb-md-0"><h4 class="mb-15"><strong>Feature Three</strong></h4><p>A small river named Duden flows by me.</p></div><div class="col-12 col-md-6"><h4 class="mb-15"><strong>Feature Four</strong></h4><p>Duden flows by their place and supplies it.</p></div></div></div></div></div></section>', "features/23.jpg"),
	n.RegisterDesignBlock("Features", '<section class="fdb-block" name="block-24"><div class="container"><div class="row py-20 py-md-0 gutters-md-half align-items-lg-center justify-content-xl-between"><div class="col-12 col-md-4-half col-xl-4"><div class="service-box style-4 mb-40 text-md-right"><div class="d-flex flex-row-reverse align-items-center mb-15"><i class="fal fa-tachometer-alt-fast mr-auto mr-md-0"></i><h6 class="service-title m-0 mr-20"><a class="d-block tap-target-12" href="#" name="service link">Mobile Responsive</a></h6></div><div class="service-box-content"><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore, mattis enim.</p></div></div><div class="service-box style-4 mb-40 mb-md-0 text-md-right"><div class="d-flex flex-row-reverse align-items-center mb-15"><i class="fal fa-tools mr-auto mr-md-0"></i><h6 class="service-title m-0 mr-20"><a class="d-block tap-target-12" href="#" name="service link">Admin Dashboard</a></h6></div><div class="service-box-content"><p>Nec dui nunc mattis enim ut tellus elementum sagittis. Consectetur adipiscing elit, purus gravida quis blandit turpis ferment.</p></div></div></div><div class="col-12 col-md-3 align-self-center mb-40 mb-md-0"><img class="lazyload cover-full" src="{{imagesDir}}/photos/image-style-4.jpg" alt="image"/></div><div class="col-12 col-md-4-half col-xl-4"><div class="service-box style-4 text-right text-md-left mb-40"><div class="d-flex flex-row align-items-center mb-15"><i class="fal fa-search-dollar ml-auto ml-md-0"></i><h6 class="service-title m-0 ml-20"><a class="d-block tap-target-12" href="#" name="service link">Search Results</a></h6></div><div class="service-box-content"><p>Libero id faucibus nisl tincidunt eget nullam non nisi, consectetur adipiscing elit. Sed faucibus turpis in eu mi bibendum tort.</p></div></div><div class="service-box style-4 text-right text-md-left"><div class="d-flex flex-row align-items-center mb-15"><i class="fal fa-megaphone ml-auto ml-md-0"></i><h6 class="service-title m-0 ml-20"><a class="d-block tap-target-12" href="#" name="service link">Marketing Experts</a></h6></div><div class="service-box-content"><p>Vel pharetra vel turpis nunc eget lorem. Euismod lacinia at quis risus sed vulputate. Auctor elit vul putate, consectetur adipis.</p></div></div></div></div></div></section>', "features/24.jpg"),
	n.RegisterDesignBlock("Features", '<section class="fdb-block" name="block-25"><div class="container"><div class="row justify-content-lg-between text-center"><div class="col-12 col-md-6 col-lg-3-half mb-40"><h4 class="mb-15"><strong>Feature One</strong></h4><p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated, they live in Bookmarks Grove.</p></div><div class="col-12 col-md-6 col-lg-3-half mb-40"><h4 class="mb-15"><strong>Feature Two</strong></h4><p>It is a paradisematic country, in which roasted parts of sentences fly into your mouth. Even the all-powerful Pointing has no control about the blind texts.</p></div><div class="col-12 col-md-6 col-lg-3-half mb-40"><h4 class="mb-15"><strong>Feature Three</strong></h4><p>It is a paradisematic country, in which roasted parts of sentences fly into your mouth. Even the all-powerful Pointing has no control about the blind texts.</p></div><div class="col-12 col-md-6 col-lg-3-half mb-40 mb-lg-0"><h4 class="mb-15"><strong>Feature Four</strong></h4><p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated, they live in Bookmarks Grove.</p></div><div class="col-12 col-md-6 col-lg-3-half mb-40 mb-md-0"><h4 class="mb-15"><strong>Feature Five</strong></h4><p>It is a paradisematic country, in which roasted parts of sentences fly into your mouth. Even the all-powerful Pointing has no control about the blind texts.</p></div><div class="col-12 col-md-6 col-lg-3-half"><h4 class="mb-15"><strong>Feature Six</strong></h4><p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated, they live in Bookmarks Grove.</p></div></div></div></section>', "features/25.jpg"),
	n.RegisterDesignBlock("Features", '<section class="fdb-block" name="block-26"><div class="container"><div class="row"><div class="col-12 mb-50 text-center"><h2>Features of Six</h2></div></div><div class="row justify-content-lg-between"><div class="col-12 col-md-6 col-lg-3-half mb-40"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/gift.svg"><h4 class="mt-15 mb-15"><strong>Feature One</strong></h4><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor.</p></div><div class="col-12 col-md-6 col-lg-3-half mb-40"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/cloud.svg"><h4 class="mt-15 mb-15"><strong>Feature Two</strong></h4><p>Libero id faucibus nisl tincidunt eget nullam non nisi. Sed faucibus turpis in eu.</p></div><div class="col-12 col-md-6 col-lg-3-half mb-40"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/map-pin.svg"><h4 class="mt-15 mb-15"><strong>Feature Three</strong></h4><p>Vel pharetra vel turpis nunc eget lorem. Euismod lacinia at quis risus sed vulput.</p></div><div class="col-12 col-md-6 col-lg-3-half mb-40 mb-lg-0"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/layers.svg"><h4 class="mt-15 mb-15"><strong>Feature Four</strong></h4><p>A scelerisque purus semper eget duis at tellus. Orci eu lobortis elementum nibh.</p></div><div class="col-12 col-md-6 col-lg-3-half mb-40 mb-md-0"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/life-buoy.svg"><h4 class="mt-15 mb-15"><strong>Feature Five</strong></h4><p>Laoreet non curabitur gravida arcu ac tortor dignissim convallis, turpis egestas.</p></div><div class="col-12 col-md-6 col-lg-3-half"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/layout.svg"><h4 class="mt-15 mb-15"><strong>Feature Six</strong></h4><p>Integer malesuada nunc vel risus. Eu turpis egestas pretium aenean pharetra magna.</p></div></div></div></section>', "features/26.jpg"),
	n.RegisterDesignBlock("Features", '<section class="fdb-block" name="block-27"><div class="container"><div class="row justify-content-lg-between align-items-lg-center"><div class="col-12 col-lg-3-half"><div class="row text-center text-lg-right"><div class="col-12 col-md-4 col-lg-12 mb-40"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/gift.svg"><h4 class="mt-15 mb-15"><strong>Feature One</strong></h4><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor.</p></div><div class="col-12 col-md-4 col-lg-12 mb-40"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/layers.svg"><h4 class="mt-15 mb-15"><strong>Feature Two</strong></h4><p>Libero id faucibus nisl tincidunt eget nullam non nisi. Sed faucibus turpis in eu.</p></div><div class="col-12 col-md-4 col-lg-12 mb-40 mb-lg-0"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/map.svg"><h4 class="mt-15 mb-15"><strong>Feature Three</strong></h4><p>Vel pharetra vel turpis nunc eget lorem. Euismod lacinia at quis risus sed vulput.</p></div></div></div><div class="d-none d-lg-block col-4-half col-xl-4"><img alt="image" class="img-fluid" src="{{imagesDir}}/draws/simple-iphone.svg"></div><div class="col-12 col-lg-3-half"><div class="row text-center text-lg-left"><div class="col-12 col-md-4 col-lg-12 mb-40 mb-md-0 mb-lg-40"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/map-pin.svg"><h4 class="mt-15 mb-15"><strong>Feature Four</strong></h4><p>A scelerisque purus semper eget duis at tellus. Orci eu lobortis elementum nibh.</p></div><div class="col-12 col-md-4 col-lg-12 mb-40 mb-md-0 mb-lg-40"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/package.svg"><h4 class="mt-15 mb-15"><strong>Feature Five</strong></h4><p>Laoreet non curabitur gravida arcu ac tortor dignissim convallis, turpis egestas.</p></div><div class="col-12 col-md-4 col-lg-12"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/monitor.svg"><h4 class="mt-15 mb-15"><strong>Feature Six</strong></h4><p>Integer malesuada nunc vel risus. Eu turpis egestas pretium aenean pharetra magna.</p></div></div></div></div></div></section>', "features/27.jpg")
}),

/* CALL TO ACTION DESIGN BLOCKS */

function (n, a) {"object" == typeof exports && "undefined" != typeof module ? a(require("FroalaPages")) : "function" == typeof define && define.amd ? define(["FroalaPages"], a) : a(n.FroalaPages)}(this, function (n) {
	"use strict";
	(n = n && n.hasOwnProperty("default") ? n.default : n).RegisterDesignBlock("Call To Action", '<section class="fdb-block" name="block-1"><div class="container"><div class="row justify-content-center"><div class="col-12 col-md-8 text-center"><p class="lead mb-40">"Separated they live in Bookmarksgrove right at the coast of the Semantics, far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast."</p><p class=""><a class="btn btn-primary" href="#">Download</a></p></div></div></div></section>', "call-to-action/1.jpg"),
	n.RegisterDesignBlock("Call To Action", '<section class="fdb-block" name="block-2"><div class="container"><div class="row justify-content-center"><div class="col-12 col-md-6 text-center"><h2>Call to Action</h2><p class="lead mb-40">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts</p><p class=""><a class="btn btn-secondary" href="#">Download</a></p></div></div></div></section>', "call-to-action/2.jpg"),
	n.RegisterDesignBlock("Call To Action", '<section class="fdb-block" name="block-3"><div class="container"><div class="row justify-content-center"><div class="col-12 col-sm-8 col-md-6 col-lg-6 text-center"><h2 class="mb-40"><strong>Right at the coast of the Semantics, a large language ocean.</strong></h2><p class=""><a class="btn btn-outline-primary" href="#">Download</a></p></div></div></div></section>', "call-to-action/3.jpg"),
	n.RegisterDesignBlock("Call To Action", '<section class="fdb-block" name="block-4"><div class="container"><div class="row justify-content-center"><div class="col-12 col-sm-10 col-md-8 col-lg-4 text-center"><p class="lead font-600">Follow us and ask more on:</p><div class="h2"><?php if (PROP_SOCMED_TWITTER_FULLURL != '') { ?><a class="mx-15" href="<?php echo PROP_SOCMED_TWITTER_FULLURL; ?>" target="_blank"><i class="fa fa-twitter"></i></a><?php } ?><?php if (PROP_SOCMED_FACEBOOK_FULLURL != '') { ?><a class="mx-15" href="<?php echo PROP_SOCMED_FACEBOOK_FULLURL; ?>" target="_blank"><i class="fa fa-facebook"></i></a><?php } ?><?php if (PROP_SOCMED_INSTAGRAM != '') { ?><a class="mx-15" href="<?php echo PROP_SOCMED_INSTAGRAM; ?>" target="_blank"><i class="fa fa-instagram"></i></a><?php } ?><?php if (PROP_SOCMED_YOUTUBE != '') { ?><a class="mx-15" href="<?php echo PROP_SOCMED_YOUTUBE; ?>" target="_blank"><i class="fa fa-youtube"></i></a><?php } ?><?php if (PROP_SOCMED_PINTEREST != '') { ?><a class="mx-15" href="<?php echo PROP_SOCMED_PINTEREST; ?>" target="_blank"><i class="fa fa-pinterest"></i></a><?php } ?><?php if (PROP_SOCMED_LINKEDIN != '') { ?><a class="mx-15" href="<?php echo PROP_SOCMED_LINKEDIN; ?>" target="_blank"><i class="fa fa-linkedin"></i></a><?php } ?></div></div></div></div></section>', "call-to-action/4.jpg"),
	n.RegisterDesignBlock("Call To Action", '<section class="fdb-block" name="block-5"><div class="container"><div class="row justify-content-center"><div class="col-12 col-md-8 col-lg-6 text-center"><h2>Call to Action</h2><p class="lead mb-30">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts</p><p class=""><a class="btn btn-primary" href="#">Download</a></p></div></div><div class="row mt-50"><div class="col-12 text-center mb-20"><p><strong>Fortune 100 companies are using our products</strong></p></div><div class="col-12 text-center"><div class=""><img alt="image" class="h-40px h-md-35px h-lg-40px mx-15 mb-10" src="{{imagesDir}}/customers/adobe.svg"><img alt="image" class="h-40px h-md-35px h-lg-40px mx-15 mb-10" src="{{imagesDir}}/customers/amazon.svg"><img alt="image" class="h-40px h-md-35px h-lg-40px mx-15 mb-10" src="{{imagesDir}}/customers/ebay.svg"><img alt="image" class="h-40px h-md-35px h-lg-40px mx-15 mb-10" src="{{imagesDir}}/customers/samsung.svg"><img alt="image" class="h-40px h-md-35px h-lg-40px mx-15 mb-10" src="{{imagesDir}}/customers/orange.svg"><img alt="image" class="h-40px h-md-35px h-lg-40px mx-15 mb-10" src="{{imagesDir}}/customers/salesforce.svg"></div></div></div></div></section>', "call-to-action/5.jpg"),
	n.RegisterDesignBlock("Call To Action", '<section class="fdb-block" name="block-6"><div class="container"><div class="row text-center mb-40"><div class="col-12"><h2>Call to action</h2></div></div><div class="row text-center"><div class="col-12 col-sm-10 col-md-6 col-lg-4 mx-sm-auto mr-lg-0"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/gift.svg"><h4 class="mt-20">First Action</h4><p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there lived.</p><p class="mt-25"><a class="btn btn-info" href="#">Button</a></p></div><div class="col-12 col-sm-10 col-md-6 offset-lg-half col-lg-4 mt-60 mx-sm-auto mt-md-0"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/cloud.svg"><h4 class="mt-20">Second Action</h4><p>Separated they live in Bookmarksgrove right the coast of the Semantics, a large language ocean.</p><p class="mt-25"><a class="btn btn-info" href="#">Button</a></p></div></div></div></section>', "call-to-action/6.jpg"),
	n.RegisterDesignBlock("Call To Action", '<section class="fdb-block" name="block-7"><div class="container"><div class="row justify-content-center mb-40"><div class="col-12 col-md-8 col-lg-5 text-center"><h2><?php echo OUR_COMPANY_NAME; ?> Design Blocks</h2><p class="mt-25"><a href="#" class="btn btn-primary">Call to Action</a></p></div></div><div class="row text-center justify-content-center"><div class="col-12 col-md-4 mt-60 mt-md-0"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/cloud.svg"><h4 class="mt-20"><strong>Feature One</strong></h4><p>Far far away, behind the word mountains, far from the countries</p></div><div class="col-12 col-md-4 mt-60 mt-md-0"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/gift.svg"><h4 class="mt-20"><strong>Feature Two</strong></h4><p>Separated they live in Bookmarksgrove right at the coast</p></div><div class="col-12 col-md-4 mt-60 mt-md-0"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/github.svg"><h4 class="mt-20"><strong>Feature Three</strong></h4><p>A small river named Duden flows by their place and supplies it</p></div></div></div></section>', "call-to-action/7.jpg"),
	n.RegisterDesignBlock("Call To Action", '<section class="fdb-block" name="block-8"><div class="container"><div class="row justify-content-center mb-40"><div class="col-12 col-md-8 col-lg-5 text-center"><h2><?php echo OUR_COMPANY_NAME; ?> Design Blocks</h2><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia.</p><p class="mt-25"><a href="#" class="btn btn-primary">Call to Action</a></p></div></div><div class="row text-center justify-content-center"><div class="col-12 col-sm-6 col-lg-3 mt-60 mt-md-0"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/cloud.svg"><h4 class="mt-20"><strong>Feature One</strong></h4><p>Far far away, behind the word mountains, far from the countries</p></div><div class="col-12 col-sm-6 col-lg-3 mt-60 mt-md-0"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/gift.svg"><h4 class="mt-20"><strong>Feature Two</strong></h4><p>Separated they live in Bookmarksgrove right at the coast</p></div><div class="col-12 col-sm-6 col-lg-3 mt-60 mt-lg-0"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/github.svg"><h4 class="mt-20"><strong>Feature Three</strong></h4><p>A small river named Duden flows by their place and supplies it</p></div><div class="col-12 col-sm-6 col-lg-3 mt-60 mt-lg-0"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/compass.svg"><h4 class="mt-20"><strong>Feature Four</strong></h4><p>Far far away, behind the word mountains, far from the countries</p></div></div></div></section>', "call-to-action/8.jpg"),
	n.RegisterDesignBlock("Call To Action", '<section class="fdb-block" name="block-9"><div class="container"><div class="row align-items-center justify-content-center text-center"><div class="col-12 col-lg-10 mb-30 mb-lg-0"><h2>Use <?php echo OUR_COMPANY_NAME; ?> Design Blocks for free in your project</h2></div><div class="col-12 col-lg-2 text-xl-left"><a class="btn btn-md btn-primary" href="#">Download</a></div></div></div></section>', "call-to-action/9.jpg"),
	n.RegisterDesignBlock("Call To Action", '<section class="fdb-block" name="block-10"><div class="container"><div class="row align-items-center justify-content-center text-center"><div class="col-12 col-lg-10 mb-30 mb-lg-0 order-lg-2"><h2>Use <?php echo OUR_COMPANY_NAME; ?> Design Blocks for free in your project</h2></div><div class="col-12 col-lg-2 order-lg-1 text-xl-right"><a class="btn btn-md btn-outline-primary" href="#">Download</a></div></div></div></section>', "call-to-action/10.jpg"),
	n.RegisterDesignBlock("Call To Action", '<section class="fdb-block" name="block-11"><div class="container"><div class="row align-items-center"><div class="col-10 col-sm-6 col-md-4 mx-auto mb-50 mb-md-0 order-md-2"><img alt="image" class="img-fluid" src="{{imagesDir}}/shapes/1.svg"></div><div class="col-12 col-md-8 col-lg-7 mr-auto order-md-1"><h2>Call to action</h2><p class="lead">On her way she met a copy. The copy warned the Little Blind Text, that where it came from it would have been rewritten a thousand times and everything that was left from its origin would be the word "and" and the Little Blind Text should turnaround and return to its own, safe country.</p><p class="mt-25"><a class="btn btn-secondary" href="#">Take a Tour</a></p></div></div></div></section>', "call-to-action/11.jpg"),
	n.RegisterDesignBlock("Call To Action", '<section class="fdb-block" name="block-12"><div class="container"><div class="row align-items-center"><div class="col-10 col-sm-6 col-md-4 mx-auto mb-50 mb-md-0"><img alt="image" class="img-fluid" src="{{imagesDir}}/shapes/5.svg"></div><div class="col-12 col-md-8 col-lg-7 ml-auto"><h2>Call to action</h2><p class="lead">On her way she met a copy. The copy warned the Little Blind Text, that where it came from it would have been rewritten a thousand times and everything that was left from its origin would be the word "and" and the Little Blind Text should turnaround and return to its own, safe country.</p><p class="mt-25"><a class="btn btn-secondary" href="#">Take a Tour</a></p></div></div></div></section>', "call-to-action/12.jpg"),
	n.RegisterDesignBlock("Call To Action", '<section class="fdb-block bg-dark section-dark shadow-sm" style="background-image: url({{imagesDir}}/hero/purple.svg);" name="block-13"><div class="container justify-content-center align-items-center d-flex"><div class="row justify-content-center text-center"><div class="col-12 col-md-8"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/coffee.svg"><h2 class="mt-20"><?php echo OUR_COMPANY_NAME; ?> Design Blocks</h2><p class="lead">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p><p class="mt-40"><a href="#" class="btn btn-warning">Call to Action</a></p></div></div></div></section>', "call-to-action/13.jpg"),
	n.RegisterDesignBlock("Call To Action", '<section class="fdb-block bg-dark section-dark shadow-sm" style="background-image: url({{imagesDir}}/hero/blue.svg);" name="block-14"><div class="container"><div class="row align-items-center"><div class="col-12 col-md-10 col-lg-8"><h2><?php echo OUR_COMPANY_NAME; ?> Design Blocks is Open Source and free to use in your apps</h2><p class="mt-40"><a href="#" class="btn btn-outline-white">Call to Action</a></p></div></div></div></section>', "call-to-action/14.jpg"),
	n.RegisterDesignBlock("Call To Action", '<section class="fdb-block bg-dark section-dark shadow-sm" style="background-image: url({{imagesDir}}/hero/red.svg);" name="block-15"><div class="container"><div class="row justify-content-end align-items-center"><div class="col-12 col-md-10 col-lg-8"><h2><?php echo OUR_COMPANY_NAME; ?> Design Blocks is Open Source and free to use in your apps</h2><p class="mt-40"><a href="#" class="btn btn-outline-white">Call to Action</a></p></div></div></div></section>', "call-to-action/15.jpg")
}),

/* TESTIMONIALS DESIGN BLOCKS */

function (n, a) {"object" == typeof exports && "undefined" != typeof module ? a(require("FroalaPages")) : "function" == typeof define && define.amd ? define(["FroalaPages"], a) : a(n.FroalaPages)}(this, function (n) {
	"use strict";
	(n = n && n.hasOwnProperty("default") ? n.default : n).RegisterDesignBlock("Testimonials", '<section class="fdb-block pb-20" name="block-1"><div class="container"><div class="row justify-content-center text-center"><div class="col-12 col-md-10"><h2>Testimonials</h2></div></div></div></section>', "testimonials/1.jpg"),
	n.RegisterDesignBlock("Testimonials", '<section class="fdb-block pb-20" name="block-2"><div class="container"><div class="row justify-content-center text-center"><div class="col-12 col-md-10"><h2>See What They Are Saying About Us!</h2><p class="lead">A small river named Duden flows by their place and supplies it with the necessary regelialia. It is a paradisematic country, in which roasted parts of sentences fly into your mouth.</p></div></div></div></section>', "testimonials/2.jpg"),
	n.RegisterDesignBlock("Testimonials", '<section class="fdb-block py-35" name="block-3"><div class="container"><div class="row justify-content-around text-center"><div class="col-12 col-md-4 col-xl-3-half my-15"><img alt="image" class="w-auto h-50px h-lg-60px" src="{{imagesDir}}/customers/adobe.svg"></div><div class="col-12 col-md-4 col-xl-3-half my-15"><img alt="image" class="w-auto h-50px h-lg-60px" src="{{imagesDir}}/customers/amazon.svg"></div><div class="col-12 col-md-4 col-xl-3-half my-15"><img alt="image" class="w-auto h-50px h-lg-60px" src="{{imagesDir}}/customers/ebay.svg"></div></div></div></section>', "testimonials/3.jpg"),
	n.RegisterDesignBlock("Testimonials", '<section class="fdb-block py-35 bg-dark" name="block-4"><div class="container"><div class="row justify-content-around text-center"><div class="col-12 col-md-4 col-xl-3-half my-15"><img alt="image" class="w-auto h-50px h-lg-60px" src="{{imagesDir}}/customers/adobe.svg"></div><div class="col-12 col-md-4 col-xl-3-half my-15"><img alt="image" class="w-auto h-50px h-lg-60px" src="{{imagesDir}}/customers/amazon.svg"></div><div class="col-12 col-md-4 col-xl-3-half my-15"><img alt="image" class="w-auto h-50px h-lg-60px" src="{{imagesDir}}/customers/ebay.svg"></div></div></div></section>', "testimonials/4.jpg"),
	n.RegisterDesignBlock("Testimonials", '<section class="fdb-block py-35" name="block-5"><div class="container"><div class="row justify-content-center text-center"><div class="col-12 col-md-5 col-xl-3 my-15"><img alt="image" class="w-auto h-50px h-lg-60px" src="{{imagesDir}}/customers/adobe.svg"></div><div class="col-12 col-md-5 col-xl-3 my-15"><img alt="image" class="w-auto h-50px h-lg-60px" src="{{imagesDir}}/customers/amazon.svg"></div><div class="col-12 col-md-5 col-xl-3 my-15"><img alt="image" class="w-auto h-50px h-lg-60px" src="{{imagesDir}}/customers/ebay.svg"></div><div class="col-12 col-md-5 col-xl-3 my-15"><img alt="image" class="w-auto h-50px h-lg-60px" src="{{imagesDir}}/customers/samsung.svg"></div></div></div></section>', "testimonials/5.jpg"),
	n.RegisterDesignBlock("Testimonials", '<section class="fdb-block py-35 bg-dark" name="block-6"><div class="container"><div class="row justify-content-center text-center"><div class="col-12 col-md-5 col-xl-3 my-15"><img alt="image" class="w-auto h-50px h-lg-60px" src="{{imagesDir}}/customers/adobe.svg"></div><div class="col-12 col-md-5 col-xl-3 my-15"><img alt="image" class="w-auto h-50px h-lg-60px" src="{{imagesDir}}/customers/amazon.svg"></div><div class="col-12 col-md-5 col-xl-3 my-15"><img alt="image" class="w-auto h-50px h-lg-60px" src="{{imagesDir}}/customers/ebay.svg"></div><div class="col-12 col-md-5 col-xl-3 my-15"><img alt="image" class="w-auto h-50px h-lg-60px" src="{{imagesDir}}/customers/samsung.svg"></div></div></div></section>', "testimonials/6.jpg"),
	n.RegisterDesignBlock("Testimonials", '<section class="fdb-block" name="block-7"><div class="container"><div class="row justify-content-center text-center"><div class="col-12 col-md-8 col-xl-6"><div class="fdb-box border"><p class="italic">Laoreet non curabitur gravida arcu ac tortor dignissim convallis. Turpis egestas maecenas pharetra convallis posuere morbi leo urna molestie. Vel eros donec ac odio. Urna neque viverra justo nec ultrices dui sapien eget mi. Sit amet purus gravida quis blandit turpis. Habitant morbi tristique senectus et netus et.</p><h4 class="mb-8">Lewis N. Clark</h4><p class="font-600 text-gray">Drives an Explorer</p></div></div></div></div></section>', "testimonials/7.jpg"),
	n.RegisterDesignBlock("Testimonials", '<section class="fdb-block" name="block-8"><div class="container"><div class="row justify-content-center text-center"><div class="col-12 col-md-8 col-xl-6"><div class="fdb-box fdb-touch"><img alt="image" class="w-100px border rounded-circle shadow-sm" src="{{imagesDir}}/people/1.jpg"><p class="italic">Laoreet non curabitur gravida arcu ac tortor dignissim convallis. Turpis egestas maecenas pharetra convallis posuere morbi leo urna molestie. Vel eros donec ac odio. Urna neque viverra justo nec ultrices dui sapien eget mi. Sit amet purus gravida quis blandit turpis. Habitant morbi tristique senectus et netus et.</p><h4 class="mb-8">Lewis N. Clark</h4><p class="font-600 text-gray">Drives an Explorer</p></div></div></div></div></section>', "testimonials/8.jpg"),
	n.RegisterDesignBlock("Testimonials", '<section class="fdb-block" style="background-image:url({{imagesDir}}/shapes/6.svg)" name="block-9"><div class="container"><div class="row justify-content-center text-center"><div class="col-12 col-md-8 col-xl-6"><div class="fdb-box border"><p class="italic">Laoreet non curabitur gravida arcu ac tortor dignissim convallis. Turpis egestas maecenas pharetra convallis posuere morbi leo urna molestie. Vel eros donec ac odio. Urna neque viverra justo nec ultrices dui sapien eget mi. Sit amet purus gravida quis blandit turpis. Habitant morbi tristique senectus et netus et.</p><h4 class="mb-8">Lewis N. Clark</h4><p class="font-600 text-gray">Drives an Explorer</p></div></div></div></div></section>', "testimonials/9.jpg"),
	n.RegisterDesignBlock("Testimonials", '<section class="fdb-block" style="background-image:url({{imagesDir}}/shapes/6.svg)" name="block-10"><div class="container"><div class="row justify-content-center text-center"><div class="col-12 col-md-8 col-xl-6"><div class="fdb-box fdb-touch"><img alt="image" class="w-100px border rounded-circle shadow-sm" src="{{imagesDir}}/people/1.jpg"><p class="italic">Laoreet non curabitur gravida arcu ac tortor dignissim convallis. Turpis egestas maecenas pharetra convallis posuere morbi leo urna molestie. Vel eros donec ac odio. Urna neque viverra justo nec ultrices dui sapien eget mi. Sit amet purus gravida quis blandit turpis. Habitant morbi tristique senectus et netus et.</p><h4 class="mb-8">Lewis N. Clark</h4><p class="font-600 text-gray">Drives an Explorer</p></div></div></div></div></section>', "testimonials/10.jpg"),
	n.RegisterDesignBlock("Testimonials", '<section class="fdb-block" name="block-11"><div class="container"><div class="row justify-content-center text-center"><div class="col-12 col-md-8 col-lg-6 mb-40 mb-lg-0"><div class="fdb-box d-flex flex-column border h-lg-100"><p class="italic mb-0 mb-lg-30">Laoreet non curabitur gravida arcu ac tortor dignissim convallis. Turpis egestas maecenas pharetra convallis posuere morbi leo urna molestie. Vel eros donec ac odio. Urna neque viverra justo nec ultrices dui sapien eget mi. Sit amet purus gravida quis blandit turpis. Habitant morbi tristique senectus et netus et.</p><div class="mt-30 mt-lg-auto"><h4 class="mt-0 mb-8">Lewis N. Clark</h4><p class="font-600 mb-0 text-gray">Drives an Explorer</p></div></div></div><div class="col-12 col-md-8 col-lg-6"><div class="fdb-box d-flex flex-column border h-lg-100"><p class="italic mb-0 mb-lg-30">Id velit ut tortor pretium. Augue lacus viverra vitae congue. Non tellus orci ac auctor augue mauris augue. Sit amet est placerat in. Dui sapien eget mi proin sed libero enim sed faucibus. Praesent elementum facilisis leo vel fringilla est. Odio facilisis mauris sit amet massa vitae tortor condimentum lacinia.</p><div class="mt-30 mt-lg-auto"><h4 class="mt-0 mb-8">Lois Price</h4><p class="font-600 mb-0 text-gray">Bargain Shopper</p></div></div></div></div></div></section>', "testimonials/11.jpg"),
	n.RegisterDesignBlock("Testimonials", '<section class="fdb-block" name="block-12"><div class="container"><div class="row justify-content-center text-center"><div class="col-12 col-md-8 col-lg-6 mb-40 mb-lg-0"><div class="fdb-box d-flex flex-column border h-lg-100"><img alt="image" class="w-100px mx-auto border rounded-circle shadow-sm" src="{{imagesDir}}/people/1.jpg"><p class="italic mb-0 mb-lg-30">Laoreet non curabitur gravida arcu ac tortor dignissim convallis. Turpis egestas maecenas pharetra convallis posuere morbi leo urna molestie. Vel eros donec ac odio. Urna neque viverra justo nec ultrices dui sapien eget mi. Sit amet purus gravida quis blandit turpis. Habitant morbi tristique senectus et netus et.</p><div class="mt-30 mt-lg-auto"><h4 class="mt-0 mb-8">Lewis N. Clark</h4><p class="font-600 mb-0 text-gray">Drives an Explorer</p></div></div></div><div class="col-12 col-md-8 col-lg-6"><div class="fdb-box d-flex flex-column border h-lg-100"><img alt="image" class="w-100px mx-auto border rounded-circle shadow-sm" src="{{imagesDir}}/people/3.jpg"><p class="italic mb-0 mb-lg-30">Id velit ut tortor pretium. Augue lacus viverra vitae congue. Non tellus orci ac auctor augue mauris augue. Sit amet est placerat in. Dui sapien eget mi proin sed libero enim sed faucibus. Praesent elementum facilisis leo vel fringilla est. Odio facilisis mauris sit amet massa vitae tortor condimentum lacinia.</p><div class="mt-30 mt-lg-auto"><h4 class="mt-0 mb-8">Lois Price</h4><p class="font-600 mb-0 text-gray">Bargain Shopper</p></div></div></div></div></div></section>', "testimonials/12.jpg"),
	n.RegisterDesignBlock("Testimonials", '<section class="fdb-block" style="background-image:url({{imagesDir}}/shapes/1.svg)" name="block-13"><div class="container"><div class="row justify-content-center text-center"><div class="col-12 col-md-8 col-lg-6 mb-40 mb-lg-0"><div class="fdb-box d-flex flex-column border h-lg-100"><p class="italic mb-0 mb-lg-30">Laoreet non curabitur gravida arcu ac tortor dignissim convallis. Turpis egestas maecenas pharetra convallis posuere morbi leo urna molestie. Vel eros donec ac odio. Urna neque viverra justo nec ultrices dui sapien eget mi. Sit amet purus gravida quis blandit turpis. Habitant morbi tristique senectus et netus et.</p><div class="mt-30 mt-lg-auto"><h4 class="mt-0 mb-8">Lewis N. Clark</h4><p class="font-600 mb-0 text-gray">Drives an Explorer</p></div></div></div><div class="col-12 col-md-8 col-lg-6"><div class="fdb-box d-flex flex-column border h-lg-100"><p class="italic mb-0 mb-lg-30">Id velit ut tortor pretium. Augue lacus viverra vitae congue. Non tellus orci ac auctor augue mauris augue. Sit amet est placerat in. Dui sapien eget mi proin sed libero enim sed faucibus. Praesent elementum facilisis leo vel fringilla est. Odio facilisis mauris sit amet massa vitae tortor condimentum lacinia.</p><div class="mt-30 mt-lg-auto"><h4 class="mt-0 mb-8">Lois Price</h4><p class="font-600 mb-0 text-gray">Bargain Shopper</p></div></div></div></div></div></section>', "testimonials/13.jpg"),
	n.RegisterDesignBlock("Testimonials", '<section class="fdb-block" style="background-image:url({{imagesDir}}/shapes/1.svg)" name="block-14"><div class="container"><div class="row justify-content-center text-center"><div class="col-12 col-md-8 col-lg-6 mb-40 mb-lg-0"><div class="fdb-box d-flex flex-column border h-lg-100"><img alt="image" class="w-100px mx-auto border rounded-circle shadow-sm" src="{{imagesDir}}/people/1.jpg"><p class="italic mb-0 mb-lg-30">Laoreet non curabitur gravida arcu ac tortor dignissim convallis. Turpis egestas maecenas pharetra convallis posuere morbi leo urna molestie. Vel eros donec ac odio. Urna neque viverra justo nec ultrices dui sapien eget mi. Sit amet purus gravida quis blandit turpis. Habitant morbi tristique senectus et netus et.</p><div class="mt-30 mt-lg-auto"><h4 class="mt-0 mb-8">Lewis N. Clark</h4><p class="font-600 mb-0 text-gray">Drives an Explorer</p></div></div></div><div class="col-12 col-md-8 col-lg-6"><div class="fdb-box d-flex flex-column border h-lg-100"><img alt="image" class="w-100px mx-auto border rounded-circle shadow-sm" src="{{imagesDir}}/people/3.jpg"><p class="italic mb-0 mb-lg-30">Id velit ut tortor pretium. Augue lacus viverra vitae congue. Non tellus orci ac auctor augue mauris augue. Sit amet est placerat in. Dui sapien eget mi proin sed libero enim sed faucibus. Praesent elementum facilisis leo vel fringilla est. Odio facilisis mauris sit amet massa vitae tortor condimentum lacinia.</p><div class="mt-30 mt-lg-auto"><h4 class="mt-0 mb-8">Lois Price</h4><p class="font-600 mb-0 text-gray">Bargain Shopper</p></div></div></div></div></div></section>', "testimonials/14.jpg"),
	n.RegisterDesignBlock("Testimonials", '<section class="fdb-block" name="block-15"><div class="container"><div class="row justify-content-center text-center gutters-lg-half"><div class="col-12 col-md-8 col-lg-4 mb-40 mb-lg-0"><div class="fdb-box d-flex flex-column border h-lg-100"><p class="italic mb-0 mb-lg-30">Laoreet non curabitur gravida arcu ac tortor dignissim convallis. Turpis egestas maecenas pharetra convallis posuere morbi leo urna molestie. Vel eros donec ac odio. Urna neque viverra justo nec ultrices dui sapien eget mi. Sit amet purus gravida quis blandit turpis. Habitant morbi tristique senectus et netus et.</p><div class="mt-30 mt-lg-auto"><h4 class="mt-0 mb-8">Lewis N. Clark</h4><p class="font-600 mb-0 text-gray">Drives an Explorer</p></div></div></div><div class="col-12 col-md-8 col-lg-4 mb-40 mb-lg-0"><div class="fdb-box d-flex flex-column border h-lg-100"><p class="italic mb-0 mb-lg-30">Id velit ut tortor pretium. Augue lacus viverra vitae congue. Non tellus orci ac auctor augue mauris augue. Sit amet est placerat in. Dui sapien eget mi proin sed libero enim sed faucibus. Praesent elementum facilisis leo vel fringilla est. Odio facilisis mauris sit amet massa vitae tortor condimentum lacinia.</p><div class="mt-30 mt-lg-auto"><h4 class="mt-0 mb-8">Lois Price</h4><p class="font-600 mb-0 text-gray">Bargain Shopper</p></div></div></div><div class="col-12 col-md-8 col-lg-4"><div class="fdb-box d-flex flex-column border h-lg-100"><p class="italic mb-0 mb-lg-30">Proin sagittis nisl rhoncus mattis rhoncus urna neque viverra justo. Tempus quam pellentesque nec nam. Nibh tortor id aliquet lectus proin. Pellentesque habitant morbi tristique senectus. Dictum sit amet justo donec enim diam vulputate ut. Pellentesque diam volutpat commodo sed, lementum sagittis vitae et leo.</p><div class="mt-30 mt-lg-auto"><h4 class="mt-0 mb-8">Mike Reinhart</h4><p class="font-600 mb-0 text-gray">Country Songwriter</p></div></div></div></div></div></section>', "testimonials/15.jpg"),
	n.RegisterDesignBlock("Testimonials", '<section class="fdb-block" name="block-16"><div class="container"><div class="row justify-content-center text-center gutters-lg-half"><div class="col-12 col-md-8 col-lg-4 mb-40 mb-lg-0"><div class="fdb-box d-flex flex-column border h-lg-100"><img alt="image" class="w-100px mx-auto border rounded-circle shadow-sm" src="{{imagesDir}}/people/1.jpg"><p class="italic mb-0 mb-lg-30">Laoreet non curabitur gravida arcu ac tortor dignissim convallis. Turpis egestas maecenas pharetra convallis posuere morbi leo urna molestie. Vel eros donec ac odio. Urna neque viverra justo nec ultrices dui sapien eget mi. Sit amet purus gravida quis blandit turpis. Habitant morbi tristique senectus et netus et.</p><div class="mt-30 mt-lg-auto"><h4 class="mt-0 mb-8">Lewis N. Clark</h4><p class="font-600 mb-0 text-gray">Drives an Explorer</p></div></div></div><div class="col-12 col-md-8 col-lg-4 mb-40 mb-lg-0"><div class="fdb-box d-flex flex-column border h-lg-100"><img alt="image" class="w-100px mx-auto border rounded-circle shadow-sm" src="{{imagesDir}}/people/3.jpg"><p class="italic mb-0 mb-lg-30">Id velit ut tortor pretium. Augue lacus viverra vitae congue. Non tellus orci ac auctor augue mauris augue. Sit amet est placerat in. Dui sapien eget mi proin sed libero enim sed faucibus. Praesent elementum facilisis leo vel fringilla est. Odio facilisis mauris sit amet massa vitae tortor condimentum lacinia.</p><div class="mt-30 mt-lg-auto"><h4 class="mt-0 mb-8">Lois Price</h4><p class="font-600 mb-0 text-gray">Bargain Shopper</p></div></div></div><div class="col-12 col-md-8 col-lg-4"><div class="fdb-box d-flex flex-column border h-lg-100"><img alt="image" class="w-100px mx-auto border rounded-circle shadow-sm" src="{{imagesDir}}/people/2.jpg"><p class="italic mb-0 mb-lg-30">Proin sagittis nisl rhoncus mattis rhoncus urna neque viverra justo. Tempus quam pellentesque nec nam. Nibh tortor id aliquet lectus proin. Pellentesque habitant morbi tristique senectus. Dictum sit amet justo donec enim diam vulputate ut. Pellentesque diam volutpat commodo sed, lementum sagittis vitae et leo.</p><div class="mt-30 mt-lg-auto"><h4 class="mt-0 mb-8">Mike Reinhart</h4><p class="font-600 mb-0 text-gray">Country Songwriter</p></div></div></div></div></div></section>', "testimonials/16.jpg"),
	n.RegisterDesignBlock("Testimonials", '<section class="fdb-block" style="background-image:url({{imagesDir}}/hero/blue.svg)" name="block-17"><div class="container"><div class="row justify-content-center text-center gutters-lg-half"><div class="col-12 col-md-8 col-lg-4 mb-40 mb-lg-0"><div class="fdb-box d-flex flex-column border h-lg-100"><p class="italic mb-0 mb-lg-30">Laoreet non curabitur gravida arcu ac tortor dignissim convallis. Turpis egestas maecenas pharetra convallis posuere morbi leo urna molestie. Vel eros donec ac odio. Urna neque viverra justo nec ultrices dui sapien eget mi. Sit amet purus gravida quis blandit turpis. Habitant morbi tristique senectus et netus et.</p><div class="mt-30 mt-lg-auto"><h4 class="mt-0 mb-8">Lewis N. Clark</h4><p class="font-600 mb-0 text-gray">Drives an Explorer</p></div></div></div><div class="col-12 col-md-8 col-lg-4 mb-40 mb-lg-0"><div class="fdb-box d-flex flex-column border h-lg-100"><p class="italic mb-0 mb-lg-30">Id velit ut tortor pretium. Augue lacus viverra vitae congue. Non tellus orci ac auctor augue mauris augue. Sit amet est placerat in. Dui sapien eget mi proin sed libero enim sed faucibus. Praesent elementum facilisis leo vel fringilla est. Odio facilisis mauris sit amet massa vitae tortor condimentum lacinia.</p><div class="mt-30 mt-lg-auto"><h4 class="mt-0 mb-8">Lois Price</h4><p class="font-600 mb-0 text-gray">Bargain Shopper</p></div></div></div><div class="col-12 col-md-8 col-lg-4"><div class="fdb-box d-flex flex-column border h-lg-100"><p class="italic mb-0 mb-lg-30">Proin sagittis nisl rhoncus mattis rhoncus urna neque viverra justo. Tempus quam pellentesque nec nam. Nibh tortor id aliquet lectus proin. Pellentesque habitant morbi tristique senectus. Dictum sit amet justo donec enim diam vulputate ut. Pellentesque diam volutpat commodo sed, lementum sagittis vitae et leo.</p><div class="mt-30 mt-lg-auto"><h4 class="mt-0 mb-8">Mike Reinhart</h4><p class="font-600 mb-0 text-gray">Country Songwriter</p></div></div></div></div></div></section>', "testimonials/17.jpg"),
	n.RegisterDesignBlock("Testimonials", '<section class="fdb-block" style="background-image:url({{imagesDir}}/hero/blue.svg)" name="block-18"><div class="container"><div class="row justify-content-center text-center gutters-lg-half"><div class="col-12 col-md-8 col-lg-4 mb-40 mb-lg-0"><div class="fdb-box d-flex flex-column border h-lg-100"><img alt="image" class="w-100px mx-auto border rounded-circle shadow-sm" src="{{imagesDir}}/people/1.jpg"><p class="italic mb-0 mb-lg-30">Laoreet non curabitur gravida arcu ac tortor dignissim convallis. Turpis egestas maecenas pharetra convallis posuere morbi leo urna molestie. Vel eros donec ac odio. Urna neque viverra justo nec ultrices dui sapien eget mi. Sit amet purus gravida quis blandit turpis. Habitant morbi tristique senectus et netus et.</p><div class="mt-30 mt-lg-auto"><h4 class="mt-0 mb-8">Lewis N. Clark</h4><p class="font-600 mb-0 text-gray">Drives an Explorer</p></div></div></div><div class="col-12 col-md-8 col-lg-4 mb-40 mb-lg-0"><div class="fdb-box d-flex flex-column border h-lg-100"><img alt="image" class="w-100px mx-auto border rounded-circle shadow-sm" src="{{imagesDir}}/people/3.jpg"><p class="italic mb-0 mb-lg-30">Id velit ut tortor pretium. Augue lacus viverra vitae congue. Non tellus orci ac auctor augue mauris augue. Sit amet est placerat in. Dui sapien eget mi proin sed libero enim sed faucibus. Praesent elementum facilisis leo vel fringilla est. Odio facilisis mauris sit amet massa vitae tortor condimentum lacinia.</p><div class="mt-30 mt-lg-auto"><h4 class="mt-0 mb-8">Lois Price</h4><p class="font-600 mb-0 text-gray">Bargain Shopper</p></div></div></div><div class="col-12 col-md-8 col-lg-4"><div class="fdb-box d-flex flex-column border h-lg-100"><img alt="image" class="w-100px mx-auto border rounded-circle shadow-sm" src="{{imagesDir}}/people/2.jpg"><p class="italic mb-0 mb-lg-30">Proin sagittis nisl rhoncus mattis rhoncus urna neque viverra justo. Tempus quam pellentesque nec nam. Nibh tortor id aliquet lectus proin. Pellentesque habitant morbi tristique senectus. Dictum sit amet justo donec enim diam vulputate ut. Pellentesque diam volutpat commodo sed, lementum sagittis vitae et leo.</p><div class="mt-30 mt-lg-auto"><h4 class="mt-0 mb-8">Mike Reinhart</h4><p class="font-600 mb-0 text-gray">Country Songwriter</p></div></div></div></div></div></section>', "testimonials/18.jpg")
}),

/* SUBSCRIBE DESIGN BLOCKS */

<?php if (HAS_LMS == 1) { ?>
function (n, a) {"object" == typeof exports && "undefined" != typeof module ? a(require("FroalaPages")) : "function" == typeof define && define.amd ? define(["FroalaPages"], a) : a(n.FroalaPages)}(this, function (n) {
	"use strict";
	(n = n && n.hasOwnProperty("default") ? n.default : n).RegisterDesignBlock("Subscribe", '<section class="fdb-block" name="block-1"><div class="container"><div class="row justify-content-center"><div class="col-12 col-md-8 col-lg-6 text-center"><h2>Subscribe</h2><form class="return_stay" name="<?php echo RFC_WIDG_FORM_NAME; ?>" action="<?php echo RFC_WIDG_FORM_ACTION_URL; ?>" method="post"><div class="d-none"><input type="hidden" name="ReturnURL" value="/"/><input type="hidden" name="CampaignID" value="<?php echo RFC_WIDG_FORM_CAMPAIGN_ID; ?>"/><input type="hidden" name="<?php echo RFC_WIDG_FORM_FIRST_NAME; ?>" value="New"/><input type="hidden" name="<?php echo RFC_WIDG_FORM_LAST_NAME; ?>" value="Subscriber"/><input type="email" name="a_email" placeholder="Please leave blank" maxlength="0" tabindex="-1" autocomplete="off"/><input type="text" name="a_password" placeholder="Please leave blank" maxlength="0" tabindex="-1" autocomplete="off"/></div><div class="input-group my-25"><input class="form-control" type="email" name="<?php echo RFC_WIDG_FORM_EMAIL_ADDRESS; ?>" placeholder="Enter your email address" required /><div class="input-group-append"><button class="btn btn-primary" type="submit" name="<?php echo RFC_WIDG_FORM_SUBMIT; ?>">Submit</button></div></div></form><p class="font-600">Find us on <a href="<?php echo PROP_SOCMED_FACEBOOK_FULLURL; ?>" target="_blank">Facebook</a> and <a href="<?php echo PROP_SOCMED_TWITTER_FULLURL; ?>" target="_blank">Twitter</a>.</p></div></div></div></section>', "subscribe/1.jpg"),
	n.RegisterDesignBlock("Subscribe", '<section class="fdb-block" name="block-2"><div class="container"><div class="row align-items-md-center justify-content-lg-around"><div class="col-12 col-md-5 col-xl-4-half mb-40 mb-md-0"><img alt="image" class="img-fluid" src="{{imagesDir}}/draws/group-chat.svg"></div><div class="col-12 col-md-7 col-lg-6"><h2 class="mb-md-10 mb-xl-20">Subscribe</h2><p class="lead mb-md-10 mb-xl-20">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia.</p><p class="italic">Subscribe and be the first to get notified!</p><form class="return_stay" name="<?php echo RFC_WIDG_FORM_NAME; ?>" action="<?php echo RFC_WIDG_FORM_ACTION_URL; ?>" method="post"><div class="d-none"><input type="hidden" name="ReturnURL" value="/"/><input type="hidden" name="CampaignID" value="<?php echo RFC_WIDG_FORM_CAMPAIGN_ID; ?>"/><input type="hidden" name="<?php echo RFC_WIDG_FORM_FIRST_NAME; ?>" value="New"/><input type="hidden" name="<?php echo RFC_WIDG_FORM_LAST_NAME; ?>" value="Subscriber"/><input type="email" name="a_email" placeholder="Please leave blank" maxlength="0" tabindex="-1" autocomplete="off"/><input type="text" name="a_password" placeholder="Please leave blank" maxlength="0" tabindex="-1" autocomplete="off"/></div><div class="input-group mt-25"><input class="form-control" type="email" name="<?php echo RFC_WIDG_FORM_EMAIL_ADDRESS; ?>" placeholder="Enter your email address" required /><div class="input-group-append"><button class="btn btn-primary" type="submit" name="<?php echo RFC_WIDG_FORM_SUBMIT; ?>">Submit</button></div></div></form></div></div></div></section>', "subscribe/2.jpg"),
	n.RegisterDesignBlock("Subscribe", '<section class="fdb-block" name="block-3"><div class="container"><div class="row justify-content-center"><div class="col-12 col-md-8 col-lg-6 text-center"><h2 class=""><?php echo OUR_COMPANY_NAME; ?></h2><p class="lead mb-30">When she reached the first hills of the Italic Mountains, she had a last view back on the skyline of her hometown.</p><form class="return_stay" name="<?php echo RFC_WIDG_FORM_NAME; ?>" action="<?php echo RFC_WIDG_FORM_ACTION_URL; ?>" method="post"><div class="d-none"><input type="hidden" name="ReturnURL" value="/"/><input type="hidden" name="CampaignID" value="<?php echo RFC_WIDG_FORM_CAMPAIGN_ID; ?>"/><input type="hidden" name="<?php echo RFC_WIDG_FORM_FIRST_NAME; ?>" value="New"/><input type="hidden" name="<?php echo RFC_WIDG_FORM_LAST_NAME; ?>" value="Subscriber"/><input type="email" name="a_email" placeholder="Please leave blank" maxlength="0" tabindex="-1" autocomplete="off"/><input type="text" name="a_password" placeholder="Please leave blank" maxlength="0" tabindex="-1" autocomplete="off"/></div><div class="input-group"><input class="form-control" type="email" name="<?php echo RFC_WIDG_FORM_EMAIL_ADDRESS; ?>" placeholder="Enter your email address" required /><div class="input-group-append"><button class="btn btn-primary" type="submit" name="<?php echo RFC_WIDG_FORM_SUBMIT; ?>">Submit</button></div></div></form><div class="btn-group social mt-30" aria-label="social media icons" role="group"><?php if (PROP_SOCMED_FACEBOOK_FULLURL != '') { ?><a class="btn font-23 bg-facebook-hover text-white-hover" href="<?php echo PROP_SOCMED_FACEBOOK_FULLURL; ?>" name="facebook link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook"></i></a><?php } ?><?php if (PROP_SOCMED_TWITTER_FULLURL != '') { ?><a class="btn font-23 bg-twitter-hover text-white-hover" href="<?php echo PROP_SOCMED_TWITTER_FULLURL; ?>" name="twitter link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter"></i></a><?php } ?><?php if (PROP_SOCMED_INSTAGRAM != '') { ?><a class="btn font-23 bg-instagram-hover text-white-hover" href="<?php echo PROP_SOCMED_INSTAGRAM; ?>" name="instagram link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a><?php } ?><?php if (PROP_SOCMED_YOUTUBE != '') { ?><a class="btn font-23 bg-youtube-hover text-white-hover" href="<?php echo PROP_SOCMED_YOUTUBE; ?>" name="youtube link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-youtube"></i></a><?php } ?><?php if (PROP_SOCMED_PINTEREST != '') { ?><a class="btn font-23 bg-pinterest-hover text-white-hover" href="<?php echo PROP_SOCMED_PINTEREST; ?>" name="pinterest link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-pinterest"></i></a><?php } ?><?php if (PROP_SOCMED_LINKEDIN != '') { ?><a class="btn font-23 bg-linkedin-hover text-white-hover" href="<?php echo PROP_SOCMED_LINKEDIN; ?>" name="linkedin link" type="button" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a><?php } ?></div></div></div></div></section>', "subscribe/3.jpg"),
	n.RegisterDesignBlock("Subscribe", '<section class="fdb-block bg-light-t1" name="block-4"><div class="container"><div class="row justify-content-center"><div class="col-12 col-md-9 col-lg-7 col-xl-6 text-center"><h2 class="">Never miss an update</h2><p class="lead mb-0">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p><form class="return_stay" name="<?php echo RFC_WIDG_FORM_NAME; ?>" action="<?php echo RFC_WIDG_FORM_ACTION_URL; ?>" method="post"><div class="d-none"><input type="hidden" name="ReturnURL" value="/"/><input type="hidden" name="CampaignID" value="<?php echo RFC_WIDG_FORM_CAMPAIGN_ID; ?>"/><input type="hidden" name="<?php echo RFC_WIDG_FORM_FIRST_NAME; ?>" value="New"/><input type="hidden" name="<?php echo RFC_WIDG_FORM_LAST_NAME; ?>" value="Subscriber"/><input type="email" name="a_email" placeholder="Please leave blank" maxlength="0" tabindex="-1" autocomplete="off"/><input type="text" name="a_password" placeholder="Please leave blank" maxlength="0" tabindex="-1" autocomplete="off"/></div><div class="input-group my-25"><input class="form-control" type="email" name="<?php echo RFC_WIDG_FORM_EMAIL_ADDRESS; ?>" placeholder="Enter your email address" required /><div class="input-group-append"><button class="btn btn-primary" type="submit" name="<?php echo RFC_WIDG_FORM_SUBMIT; ?>">Submit</button></div></div></form><p class="italic">*Your email address is safe with us. We never share information!</p></div></div></div></section>', "subscribe/4.jpg"),
	n.RegisterDesignBlock("Subscribe", '<section class="fdb-block" style="background-image:url({{imagesDir}}/shapes/1.svg)" name="block-5"><div class="container px-0 px-md-15"><div class="row gutters-0 gutters-md-15 justify-content-end"><div class="col-12 col-md-9 col-lg-7 col-xl-6 text-center text-md-left inset-lg-half"><div class="fdb-box fdb-touch py-40 py-md-50 px-30 px-md-40"><h2 class="">Subscribe</h2><p class="lead mb-25">When she reached the first hills of the Italic Mountains, she had a last view back on the skyline of her hometown Bookmarks Grove.</p><form class="return_stay" name="<?php echo RFC_WIDG_FORM_NAME; ?>" action="<?php echo RFC_WIDG_FORM_ACTION_URL; ?>" method="post"><div class="d-none"><input type="hidden" name="ReturnURL" value="/"/><input type="hidden" name="CampaignID" value="<?php echo RFC_WIDG_FORM_CAMPAIGN_ID; ?>"/><input type="hidden" name="<?php echo RFC_WIDG_FORM_FIRST_NAME; ?>" value="New"/><input type="hidden" name="<?php echo RFC_WIDG_FORM_LAST_NAME; ?>" value="Subscriber"/><input type="email" name="a_email" placeholder="Please leave blank" maxlength="0" tabindex="-1" autocomplete="off"/><input type="text" name="a_password" placeholder="Please leave blank" maxlength="0" tabindex="-1" autocomplete="off"/></div><div class="input-group"><input class="form-control" type="email" name="<?php echo RFC_WIDG_FORM_EMAIL_ADDRESS; ?>" placeholder="Enter your email address" required /><div class="input-group-append"><button class="btn bg-blue text-white text-white-hover" type="submit" name="<?php echo RFC_WIDG_FORM_SUBMIT; ?>">Submit</button></div></div></form></div></div></div></div></section>', "subscribe/5.jpg"),
	n.RegisterDesignBlock("Subscribe", '<section class="fdb-block" style="background-image:url({{imagesDir}}/hero/blue.svg)" name="block-6"><div class="container px-5 px-md-15"><div class="fdb-box py-40 px-25 py-md-50 px-md-40 py-lg-60"><div class="row gutters-0 justify-content-center justify-content-lg-between align-items-lg-center"><div class="col-12 col-md-10 col-lg-6-half"><h2 class="mb-lg-10">Join us today!</h2><p class="lead mb-25 mb-lg-0">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia.</p></div><div class="col-12 col-md-10 col-lg-5"><form class="return_stay" name="<?php echo RFC_WIDG_FORM_NAME; ?>" action="<?php echo RFC_WIDG_FORM_ACTION_URL; ?>" method="post"><div class="d-none"><input type="hidden" name="ReturnURL" value="/"/><input type="hidden" name="CampaignID" value="<?php echo RFC_WIDG_FORM_CAMPAIGN_ID; ?>"/><input type="hidden" name="<?php echo RFC_WIDG_FORM_FIRST_NAME; ?>" value="New"/><input type="hidden" name="<?php echo RFC_WIDG_FORM_LAST_NAME; ?>" value="Subscriber"/><input type="email" name="a_email" placeholder="Please leave blank" maxlength="0" tabindex="-1" autocomplete="off"/><input type="text" name="a_password" placeholder="Please leave blank" maxlength="0" tabindex="-1" autocomplete="off"/></div><div class="input-group"><input class="form-control" type="email" name="<?php echo RFC_WIDG_FORM_EMAIL_ADDRESS; ?>" placeholder="Enter your email address" required /><div class="input-group-append"><button class="btn bg-blue text-white text-white-hover" type="submit" name="<?php echo RFC_WIDG_FORM_SUBMIT; ?>">Submit</button></div></div></form></div></div></div></div></section>', "subscribe/6.jpg")
}),
<?php } ?>

/* PRICINGS DESIGN BLOCKS */

function (n, a) {"object" == typeof exports && "undefined" != typeof module ? a(require("FroalaPages")) : "function" == typeof define && define.amd ? define(["FroalaPages"], a) : a(n.FroalaPages)}(this, function (n) {
	"use strict";
	(n = n && n.hasOwnProperty("default") ? n.default : n).RegisterDesignBlock("Pricings", '<section class="fdb-block" style="background-image:url({{imagesDir}}/shapes/2.svg)" name="block-1"><div class="container"><div class="row text-center"><div class="col mb-40"><h2>Pricing Plans</h2></div></div><div class="row justify-content-center justify-content-lg-around align-items-md-stretch"><div class="col-12 col-md-6 col-lg-5 mb-60 mb-md-0 text-center"><div class="fdb-box d-flex flex-column h-100 bg-light border border-light-s2"><div class=""><h2 class="mt-0 mb-10">Startup</h2><p class="font-28 font-800">$9.90 <span class="lead">/month</span></p><p class="mb-0 italic">Far far away, behind the word mountains, far from the countries.</p><hr class="my-20"/><p class="mb-10 italic">Unlimited calls</p><p class="mb-10 italic">Free hosting</p><p class="italic">40GB of storage</p></div><p class="mt-30 mb-0 mt-md-auto text-center"><a href="#" class="btn btn-primary">Subscribe</a></p></div></div><div class="col-12 col-md-6 col-lg-5 text-center"><div class="fdb-box d-flex flex-column h-100 bg-light border border-light-s2"><div class=""><h2 class="mt-0 mb-10">Agency</h2><p class="font-28 font-800">$19.90 <span class="lead">/month</span></p><p class="mb-0 italic">And if she hasn’t been rewritten, then they are still using her.</p><hr class="my-20"/><p class="mb-10 italic">Unlimited calls</p><p class="mb-10 italic">Free hosting</p><p class="mb-10 italic">60GB of storage</p><p class="italic">Custom domain</p></div><p class="mt-30 mb-0 mt-md-auto text-center"><a href="#" class="btn btn-primary">Subscribe</a></p></div></div></div></div></section>', "pricings/1.jpg"),
	n.RegisterDesignBlock("Pricings", '<section class="fdb-block" name="block-2"><div class="container"><div class="row text-center"><div class="col mb-40"><h2>Pricing Plans</h2></div></div><div class="row justify-content-center justify-content-xl-around"><div class="col-12 col-md-8 col-lg-4 col-xl-3-half mb-60 mb-lg-0 text-center"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/cloud.svg"> <h3 class="h2 mt-20 mb-10"><strong>Startup</strong></h3><p class="h5 mb-25"><em>$9 / month</em></p><p>10 hours of support</p><p>40MB of storage</p><p>Subdomain</p><p class="mt-25 mt-lg-40 text-center"><a href="#" class="btn btn-primary">Choose Plan</a></p></div><div class="col-12 col-md-8 col-lg-4 col-xl-3-half mb-60 mb-lg-0 text-center"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/life-buoy.svg"> <h3 class="h2 mt-20 mb-10"><strong>Advanced</strong></h3><p class="h5 mb-25"><em>$19 / month</em></p><p>10 hours of support</p><p>40MB of storage</p><p>Subdomain</p><p class="mt-25 mt-lg-40 text-center"><a href="#" class="btn btn-primary">Choose Plan</a></p></div><div class="col-12 col-md-8 col-lg-4 col-xl-3-half text-center"><img alt="image" class="w-60px" src="{{imagesDir}}/icons/layers.svg"> <h3 class="h2 mt-20 mb-10"><strong>Business</strong></h3><p class="h5 mb-25"><em>$29 / month</em></p><p>10 hours of support</p><p>40MB of storage</p><p>Subdomain</p><p class="mt-25 mt-lg-40 text-center"><a href="#" class="btn btn-primary">Choose Plan</a></p></div></div></div></section>', "pricings/2.jpg"),
	n.RegisterDesignBlock("Pricings", '<section class="fdb-block" name="block-3"><div class="container"><div class="row text-center"><div class="col mb-40"><h2>Pricing Plans</h2></div></div><div class="row justify-content-center align-items-lg-stretch"><div class="col-12 col-md-8 col-lg-4 mb-60 mb-lg-0 text-center"><div class="fdb-box h-100 bg-light border border-light-s2"><h2 class="mb-10">Startup</h2><p class="mb-30">&lt; 10 employees</p><p class="font-28 font-800">$9.90 <span class="lead">/month</span></p><p class="italic">Far far away, behind the word mountains, far from the countries.</p><hr class="my-30"/><p class="lead mb-10"><em>Unlimited calls</em></p><p class="lead mb-10"><em>Free hosting</em></p><p class="lead"><em>40MB of storage</em></p><p class="mt-30 mb-0 mt-lg-40 text-center"><a href="#" class="btn btn-info">Subscribe</a></p></div></div><div class="col-12 col-md-8 col-lg-4 mb-60 mb-lg-0 text-center"><div class="fdb-box h-100 bg-light border border-light-s2"><h2 class="mb-10">Agency</h2><p class="mb-30">10-100 employees</p><p class="font-28 font-800">$19.90 <span class="lead">/month</span></p><p class="italic">And if she hasn’t been rewritten, then they are still using her.</p><hr class="my-30"/><p class="lead mb-10"><em>Unlimited calls</em></p><p class="lead mb-10"><em>Free hosting</em></p><p class="lead"><em>40MB of storage</em></p><p class="mt-30 mb-0 mt-lg-40 text-center"><a href="#" class="btn btn-info">Subscribe</a></p></div></div><div class="col-12 col-md-8 col-lg-4 text-center"><div class="fdb-box h-100 bg-light border border-light-s2"><h2 class="mb-10">Business</h2><p class="mb-30">&gt; 100 employees</p><p class="font-28 font-800">$99.90 <span class="lead">/month</span></p><p class="italic">Separated they live in Bookmarks Grove right at the coast of the Semantics.</p><hr class="my-30"/><p class="lead mb-10"><em>Unlimited calls</em></p><p class="lead mb-10"><em>Free hosting</em></p><p class="lead"><em>40MB of storage</em></p><p class="mt-30 mb-0 mt-lg-40 text-center"><a href="#" class="btn btn-info">Subscribe</a></p></div></div></div></div></section>', "pricings/3.jpg"),
	n.RegisterDesignBlock("Pricings", '<section class="fdb-block" style="background-image:url({{imagesDir}}/shapes/1.svg)" name="block-4"><div class="container"><div class="row section-dark text-center"><div class="col mb-40"><h2>Pricing Plans</h2></div></div><div class="row justify-content-center align-items-lg-stretch"><div class="col-12 col-md-8 col-lg-4 mb-60 mb-lg-0 text-center"><div class="fdb-box d-flex flex-column h-100 border border-light-s2"><div class=""><h2 class="mt-0 mb-10">Startup</h2><hr class="my-20"/><p class="font-28 font-800">$9.90 <span class="lead">/month</span></p><p class="mb-0 italic">Far far away, behind the word mountains, far from the countries.</p><hr class="my-20"/><p class="mb-10 italic">Unlimited calls</p><p class="mb-10 italic">Free hosting</p><p class="italic">40GB of storage</p></div><p class="mt-30 mb-0 mt-lg-auto text-center"><a href="#" class="btn btn-info">Subscribe</a></p></div></div><div class="col-12 col-md-8 col-lg-4 mb-60 mb-lg-0 text-center"><div class="fdb-box d-flex flex-column h-100 border border-light-s2"><div class=""><h2 class="mt-0 mb-10">Agency</h2><hr class="my-20"/><p class="font-28 font-800">$19.90 <span class="lead">/month</span></p><p class="mb-0 italic">And if she hasn’t been rewritten, then they are still using her.</p><hr class="my-20"/><p class="mb-10 italic">Unlimited calls</p><p class="mb-10 italic">Free hosting</p><p class="mb-10 italic">60GB of storage</p><p class="italic">Custom domain</p></div><p class="mt-30 mb-0 mt-lg-auto text-center"><a href="#" class="btn btn-info">Subscribe</a></p></div></div><div class="col-12 col-md-8 col-lg-4 text-center"><div class="fdb-box d-flex flex-column h-100 border border-light-s2"><div class=""><h2 class="mt-0 mb-10">Business</h2><hr class="my-20"/><p class="font-28 font-800">$99.90 <span class="lead">/month</span></p><p class="mb-0 italic">Separated they live in Bookmarks Grove right at the coast of me.</p><hr class="my-20"/><p class="mb-10 italic">Unlimited calls</p><p class="mb-10 italic">Free hosting</p><p class="mb-10 italic">60GB of storage</p><p class="mb-10 italic">Custom domain</p><p class="italic">20 hours of support</p></div><p class="mt-30 mb-0 mt-lg-auto text-center"><a href="#" class="btn btn-info">Subscribe</a></p></div></div></div></div></section>', "pricings/4.jpg"),
	n.RegisterDesignBlock("Pricings", '<section class="fdb-block" style="background-image:url({{imagesDir}}/hero/red.svg)" name="block-5"><div class="container"><div class="row text-center"><div class="col mb-40"><h2>Pricing Plans</h2></div></div><div class="row justify-content-center justify-content-xl-around align-items-md-center gutters-md-half"><div class="col-12 col-md-4 col-xl-3-half mb-60 mb-md-0 text-center"><div class="fdb-box d-flex flex-column px-md-20"><div class=""><h2 class="mt-0 mb-10">Hobby</h2><p class="mb-30 italic">Far far away, behind the word mountains, far from the countries Vokalia.</p><p class="font-32 font-800">$99<span class="lead">/mo</span></p></div><p class="mt-20 mb-0 mt-md-auto text-center"><a href="#" class="btn btn-dark">Buy Now</a></p></div></div><div class="col-12 col-md-4 col-xl-3-half mb-60 mb-md-0 text-center"><div class="fdb-box d-flex flex-column py-md-80 px-md-20"><div class=""><h2 class="mt-0 mb-10">Advanced</h2><p class="mb-30 italic">Separated they live in Bookmarksgrove right at the coast, a large language ocean.</p><p class="font-32 font-800">$299<span class="lead">/mo</span></p></div><p class="mt-20 mb-0 mt-md-auto text-center"><a href="#" class="btn btn-primary">Buy Now</a></p></div></div><div class="col-12 col-md-4 col-xl-3-half text-center"><div class="fdb-box d-flex flex-column px-md-20"><div class=""><h2 class="mt-0 mb-10">Business</h2><p class="mb-30 italic">Even the all-powerful Pointing has no control about the blind texts it is an almost life.</p><p class="font-32 font-800">$799<span class="lead">/mo</span></p></div><p class="mt-20 mb-0 mt-md-auto text-center"><a href="#" class="btn btn-dark">Buy Now</a></p></div></div></div></div></section>', "pricings/5.jpg"),
	n.RegisterDesignBlock("Pricings", '<section class="fdb-block" name="block-6"><div class="container"><div class="row text-center"><div class="col mb-40"><h2>Pricing Plans</h2></div></div><div class="row justify-content-center justify-content-xl-around gutters-lg-half"><div class="col-12 col-md-7 col-lg-4 col-xl-3-half mb-60 mb-lg-0 text-center"><div class="bg-dark section-dark py-20 px-20"><h2 class="mt-0 mb-10 font-600">Startup</h2><p class="mb-0 font-28 font-600">$9.99</p></div><div class="bg-light border border-top-0 border-light-s2 py-40 px-20"><p class="mb-10"><img alt="image" class="w-40px" src="{{imagesDir}}/icons/layers.svg"></p><p class="mb-50 font-18 font-600"><strong>For small companies</strong></p><p class="font-18 font-300 text-gray-s1">10 hours of support</p><p class="font-18 font-300 text-gray-s1">40MB of storage</p><p class="mb-50 font-18 font-300 text-gray-s1">Subdomain</p><p class="mb-0 text-center"><a href="#" class="btn btn-success">Choose Plan</a></p></div></div><div class="col-12 col-md-7 col-lg-4 col-xl-3-half mb-60 mb-lg-0 text-center"><div class="bg-dark section-dark py-20 px-20"><h2 class="mt-0 mb-10 font-600">Standard</h2><p class="mb-0 font-28 font-600">$19.99</p></div><div class="bg-light border border-top-0 border-light-s2 py-40 px-20"><p class="mb-10"><img alt="image" class="w-40px" src="{{imagesDir}}/icons/monitor.svg"></p><p class="mb-50 font-18 font-600"><strong>For medium companies</strong></p><p class="font-18 font-300 text-gray-s1">20 hours of support</p><p class="font-18 font-300 text-gray-s1">80MB of storage</p><p class="mb-50 font-18 font-300 text-gray-s1">Subdomain</p><p class="mb-0 text-center"><a href="#" class="btn btn-success">Choose Plan</a></p></div></div><div class="col-12 col-md-7 col-lg-4 col-xl-3-half text-center"><div class="bg-dark section-dark py-20 px-20"><h2 class="mt-0 mb-10 font-600">Business</h2><p class="mb-0 font-28 font-600">$39.99</p></div><div class="bg-light border border-top-0 border-light-s2 py-40 px-20"><p class="mb-10"><img alt="image" class="w-40px" src="{{imagesDir}}/icons/package.svg"></p><p class="mb-50 font-18 font-600"><strong>For large companies</strong></p><p class="font-18 font-300 text-gray-s1">40 hours of support</p><p class="font-18 font-300 text-gray-s1">120MB of storage</p><p class="mb-50 font-18 font-300 text-gray-s1">Subdomain</p><p class="mb-0 text-center"><a href="#" class="btn btn-success">Choose Plan</a></p></div></div></div></div></section>', "pricings/6.jpg")
}),

/* TEAMS DESIGN BLOCKS */

function (n, a) {"object" == typeof exports && "undefined" != typeof module ? a(require("FroalaPages")) : "function" == typeof define && define.amd ? define(["FroalaPages"], a) : a(n.FroalaPages)}(this, function (n) {
	"use strict";
	(n = n && n.hasOwnProperty("default") ? n.default : n).RegisterDesignBlock("Teams", '<section class="fdb-block pb-20" name="block-1"><div class="container"><div class="row justify-content-center text-center"><div class="col-12 col-md-10"><h2>Meet Our Team</h2></div></div></div></section>', "teams/1.jpg"),
	n.RegisterDesignBlock("Teams", '<section class="fdb-block pb-20" name="block-2"><div class="container"><div class="row justify-content-center text-center"><div class="col-12 col-md-10"><h2>Meet Our Team</h2><p class="lead">A small river named Duden flows by their place and supplies it with the necessary regelialia. It is a paradisematic country, in which roasted parts of sentences fly into your mouth.</p></div></div></div></section>', "teams/2.jpg"),
	n.RegisterDesignBlock("Teams", '<section class="fdb-block" name="block-3"><div class="container"><div class="row justify-content-center justify-content-xl-around text-center"><div class="col-12 col-md-6 col-lg-5 mb-40 mb-md-0"><img alt="image" class="cover w-75 w-xl-60 border rounded shadow-sm" src="{{imagesDir}}/people/1.jpg"><h2 class="mb-5">Bill Board</h2><p class="font-body-4 text-gray">Founder</p></div><div class="col-12 col-md-6 col-lg-5"><img alt="image" class="cover w-75 w-xl-60 border rounded shadow-sm" src="{{imagesDir}}/people/3.jpg"><h2 class="mb-5">Brooke Trout</h2><p class="font-body-4 text-gray">Partner</p></div></div></div></section>', "teams/3.jpg"),
	n.RegisterDesignBlock("Teams", '<section class="fdb-block" name="block-4"><div class="container"><div class="row justify-content-center justify-content-xl-around text-center"><div class="col-12 col-md-6 col-lg-5 mb-40 mb-md-0"><img alt="image" class="cover w-75 w-xl-60 border rounded-circle shadow-sm" src="{{imagesDir}}/people/1.jpg"><h2 class="mb-5">Bill Board</h2><p class="font-body-4 text-gray">Founder</p></div><div class="col-12 col-md-6 col-lg-5"><img alt="image" class="cover w-75 w-xl-60 border rounded-circle shadow-sm" src="{{imagesDir}}/people/3.jpg"><h2 class="mb-5">Brooke Trout</h2><p class="font-body-4 text-gray">Partner</p></div></div></div></section>', "teams/4.jpg"),
	n.RegisterDesignBlock("Teams", '<section class="fdb-block" name="block-5"><div class="container"><div class="row justify-content-center justify-content-xl-around text-center"><div class="col-12 col-md-6 mb-40 mb-md-0"><div class="row gutters-lg-half align-items-lg-center justify-content-xl-around"><div class="col-12 col-lg-4 col-xl-3-half mb-20 mb-lg-0"><img alt="image" class="cover w-75 w-lg-100 border rounded shadow-sm" src="{{imagesDir}}/people/1.jpg"></div><div class="col-12 col-lg-8 text-lg-left"><h2 class="mb-5 font-lg-22">Bill Board</h2><p class="font-body-4 text-gray mb-lg-10">Founder</p><p class="font-body--1 italic">Rhoncus urna neque viverra justo nec ultrices dui sapien eget. Nulla posuere sollicitudin aliquam ultrices sagittis.</p></div></div></div><div class="col-12 col-md-6"><div class="row gutters-lg-half align-items-lg-center justify-content-xl-around"><div class="col-12 col-lg-4 col-xl-3-half mb-20 mb-lg-0"><img alt="image" class="cover w-75 w-lg-100 border rounded shadow-sm" src="{{imagesDir}}/people/3.jpg"></div><div class="col-12 col-lg-8 text-lg-left"><h2 class="mb-5 font-lg-22">Brooke Trout</h2><p class="font-body-4 text-gray mb-lg-10">Partner</p><p class="font-body--1 italic">Euismod lacinia at quis risus sed vulputate. Auctor elit sed vulputate mi sit amet mauris, commodo porttitor rhoncus.</p></div></div></div></div></div></section>', "teams/5.jpg"),
	n.RegisterDesignBlock("Teams", '<section class="fdb-block" name="block-6"><div class="container"><div class="row justify-content-center justify-content-xl-around text-center"><div class="col-12 col-md-6 mb-40 mb-md-0"><div class="row gutters-lg-half align-items-lg-center justify-content-xl-around"><div class="col-12 col-lg-4 col-xl-3-half mb-20 mb-lg-0 order-lg-2"><img alt="image" class="cover w-75 w-lg-100 border rounded-circle shadow-sm" src="{{imagesDir}}/people/1.jpg"></div><div class="col-12 col-lg-8 text-lg-right order-lg-1"><h2 class="mb-5 font-lg-22">Bill Board</h2><p class="font-body-4 text-gray mb-lg-10">Founder</p><p class="font-body--1 italic">Rhoncus urna neque viverra justo nec ultrices dui sapien eget. Nulla posuere sollicitudin aliquam ultrices sagittis.</p></div></div></div><div class="col-12 col-md-6"><div class="row gutters-lg-half align-items-lg-center justify-content-xl-around"><div class="col-12 col-lg-4 col-xl-3-half mb-20 mb-lg-0"><img alt="image" class="cover w-75 w-lg-100 border rounded-circle shadow-sm" src="{{imagesDir}}/people/3.jpg"></div><div class="col-12 col-lg-8 text-lg-left"><h2 class="mb-5 font-lg-22">Brooke Trout</h2><p class="font-body-4 text-gray mb-lg-10">Partner</p><p class="font-body--1 italic">Euismod lacinia at quis risus sed vulputate. Auctor elit sed vulputate mi sit amet mauris, commodo porttitor rhoncus.</p></div></div></div></div></div></section>', "teams/6.jpg"),
	n.RegisterDesignBlock("Teams", '<section class="fdb-block" name="block-7"><div class="container"><div class="row justify-content-center text-center"><div class="col-12 col-md-8 col-lg-4 col-xl-3-half mb-40 mb-lg-0"><img alt="image" class="cover w-75 w-xl-60 border rounded shadow-sm" src="{{imagesDir}}/people/8.jpg"><h3 class="mb-5">Ernie Coli</h3><p class="font-body-4 text-gray">Manager</p></div><div class="col-12 col-md-8 col-lg-4 col-xl-3-half mb-40 mb-lg-0"><img alt="image" class="cover w-75 w-xl-60 border rounded shadow-sm" src="{{imagesDir}}/people/4.jpg"><h3 class="mb-5">Estelle Hertz</h3><p class="font-body-4 text-gray">Supervisor</p></div><div class="col-12 col-md-8 col-lg-4 col-xl-3-half"><img alt="image" class="cover w-75 w-xl-60 border rounded shadow-sm" src="{{imagesDir}}/people/7.jpg"><h3 class="mb-5">Evan Keel</h3><p class="font-body-4 text-gray">Accountant</p></div></div></div></section>', "teams/7.jpg"),
	n.RegisterDesignBlock("Teams", '<section class="fdb-block" name="block-8"><div class="container"><div class="row justify-content-center text-center"><div class="col-12 col-md-8 col-lg-4 col-xl-3-half mb-40 mb-lg-0"><img alt="image" class="cover w-75 w-xl-60 border rounded-circle shadow-sm" src="{{imagesDir}}/people/8.jpg"><h3 class="mb-5">Ernie Coli</h3><p class="font-body-4 text-gray">Manager</p></div><div class="col-12 col-md-8 col-lg-4 col-xl-3-half mb-40 mb-lg-0"><img alt="image" class="cover w-75 w-xl-60 border rounded-circle shadow-sm" src="{{imagesDir}}/people/4.jpg"><h3 class="mb-5">Estelle Hertz</h3><p class="font-body-4 text-gray">Supervisor</p></div><div class="col-12 col-md-8 col-lg-4 col-xl-3-half"><img alt="image" class="cover w-75 w-xl-60 border rounded-circle shadow-sm" src="{{imagesDir}}/people/7.jpg"><h3 class="mb-5">Evan Keel</h3><p class="font-body-4 text-gray">Accountant</p></div></div></div></section>', "teams/8.jpg"),
	n.RegisterDesignBlock("Teams", '<section class="fdb-block" name="block-9"><div class="container"><div class="row justify-content-center text-center"><div class="col-12 col-md-8 col-lg-4 col-xl-3-half mb-40 mb-lg-0"><img alt="image" class="cover w-75 w-xl-60 border rounded shadow-sm" src="{{imagesDir}}/people/8.jpg"><h3 class="mb-5">Ernie Coli</h3><p class="font-body-4 text-gray">Manager</p><p class="italic">Rhoncus urna neque viverra justo nec ultrices dui sapien eget. Nulla posuere sollicitudin aliquam ultrices sagittis.</p></div><div class="col-12 col-md-8 col-lg-4 col-xl-3-half mb-40 mb-lg-0"><img alt="image" class="cover w-75 w-xl-60 border rounded shadow-sm" src="{{imagesDir}}/people/4.jpg"><h3 class="mb-5">Estelle Hertz</h3><p class="font-body-4 text-gray">Supervisor</p><p class="italic">Euismod lacinia at quis risus sed vulputate. Auctor elit sed vulputate mi sit amet mauris, commodo porttitor rhoncus.</p></div><div class="col-12 col-md-8 col-lg-4 col-xl-3-half"><img alt="image" class="cover w-75 w-xl-60 border rounded shadow-sm" src="{{imagesDir}}/people/7.jpg"><h3 class="mb-5">Evan Keel</h3><p class="font-body-4 text-gray">Accountant</p><p class="italic">Turpis egestas maecenas pharetra convallis posuere morbi leo urna molestie. Vel eros donec ac odio. Urna neque vive.</p></div></div></div></section>', "teams/9.jpg"),
	n.RegisterDesignBlock("Teams", '<section class="fdb-block" name="block-10"><div class="container"><div class="row justify-content-center text-center"><div class="col-12 col-md-8 col-lg-4 col-xl-3-half mb-40 mb-lg-0"><img alt="image" class="cover w-75 w-xl-60 border rounded-circle shadow-sm" src="{{imagesDir}}/people/8.jpg"><h3 class="mb-5">Ernie Coli</h3><p class="font-body-4 text-gray">Manager</p><p class="italic">Rhoncus urna neque viverra justo nec ultrices dui sapien eget. Nulla posuere sollicitudin aliquam ultrices sagittis.</p></div><div class="col-12 col-md-8 col-lg-4 col-xl-3-half mb-40 mb-lg-0"><img alt="image" class="cover w-75 w-xl-60 border rounded-circle shadow-sm" src="{{imagesDir}}/people/4.jpg"><h3 class="mb-5">Estelle Hertz</h3><p class="font-body-4 text-gray">Supervisor</p><p class="italic">Euismod lacinia at quis risus sed vulputate. Auctor elit sed vulputate mi sit amet mauris, commodo porttitor rhoncus.</p></div><div class="col-12 col-md-8 col-lg-4 col-xl-3-half"><img alt="image" class="cover w-75 w-xl-60 border rounded-circle shadow-sm" src="{{imagesDir}}/people/7.jpg"><h3 class="mb-5">Evan Keel</h3><p class="font-body-4 text-gray">Accountant</p><p class="italic">Turpis egestas maecenas pharetra convallis posuere morbi leo urna molestie. Vel eros donec ac odio. Urna neque vive.</p></div></div></div></section>', "teams/10.jpg"),
	n.RegisterDesignBlock("Teams", '<section class="fdb-block" name="block-11"><div class="container"><div class="row justify-content-center justify-content-xl-around text-center gutters-lg-half"><div class="col-12 col-md-6 col-lg-3 mb-40 mb-lg-0"><img alt="image" class="cover w-75 w-xl-65 border rounded shadow-sm" src="{{imagesDir}}/people/6.jpg"><h4 class="mb-5 font-lg-18">Ginger Rayl</h4><p class="font-body-2 font-body-lg-0 text-gray">Marketing</p></div><div class="col-12 col-md-6 col-lg-3 mb-40 mb-lg-0"><img alt="image" class="cover w-75 w-xl-65 border rounded shadow-sm" src="{{imagesDir}}/people/2.jpg"><h4 class="mb-5 font-lg-18">Lance Boyle</h4><p class="font-body-2 font-body-lg-0 text-gray">Customer Service</p></div><div class="col-12 col-md-6 col-lg-3 mb-40 mb-md-0"><img alt="image" class="cover w-75 w-xl-65 border rounded shadow-sm" src="{{imagesDir}}/people/9.jpg"><h4 class="mb-5 font-lg-18">Hugh Jorgan</h4><p class="font-body-2 font-body-lg-0 text-gray">Human Resources</p></div><div class="col-12 col-md-6 col-lg-3"><img alt="image" class="cover w-75 w-xl-65 border rounded shadow-sm" src="{{imagesDir}}/people/5.jpg"><h4 class="mb-5 font-lg-18">Jay Walker</h4><p class="font-body-2 font-body-lg-0 text-gray">Developer</p></div></div></div></section>', "teams/11.jpg"),
	n.RegisterDesignBlock("Teams", '<section class="fdb-block" name="block-12"><div class="container"><div class="row justify-content-center justify-content-xl-around text-center gutters-lg-half"><div class="col-12 col-md-6 col-lg-3 mb-40 mb-lg-0"><img alt="image" class="cover w-75 w-xl-65 border rounded-circle shadow-sm" src="{{imagesDir}}/people/6.jpg"><h4 class="mb-5 font-lg-18">Ginger Rayl</h4><p class="font-body-2 font-body-lg-0 text-gray">Marketing</p></div><div class="col-12 col-md-6 col-lg-3 mb-40 mb-lg-0"><img alt="image" class="cover w-75 w-xl-65 border rounded-circle shadow-sm" src="{{imagesDir}}/people/2.jpg"><h4 class="mb-5 font-lg-18">Lance Boyle</h4><p class="font-body-2 font-body-lg-0 text-gray">Customer Service</p></div><div class="col-12 col-md-6 col-lg-3 mb-40 mb-md-0"><img alt="image" class="cover w-75 w-xl-65 border rounded-circle shadow-sm" src="{{imagesDir}}/people/9.jpg"><h4 class="mb-5 font-lg-18">Hugh Jorgan</h4><p class="font-body-2 font-body-lg-0 text-gray">Human Resources</p></div><div class="col-12 col-md-6 col-lg-3"><img alt="image" class="cover w-75 w-xl-65 border rounded-circle shadow-sm" src="{{imagesDir}}/people/5.jpg"><h4 class="mb-5 font-lg-18">Jay Walker</h4><p class="font-body-2 font-body-lg-0 text-gray">Developer</p></div></div></div></section>', "teams/12.jpg"),
	n.RegisterDesignBlock("Teams", '<section class="fdb-block" name="block-13"><div class="container"><div class="row justify-content-center justify-content-xl-around text-center gutters-lg-half"><div class="col-12 col-md-6 col-lg-3 mb-40 mb-lg-0"><img alt="image" class="cover w-75 w-xl-65 border rounded shadow-sm" src="{{imagesDir}}/people/6.jpg"><h4 class="mb-5 font-lg-18">Ginger Rayl</h4><p class="font-body-2 font-body-lg-0 text-gray">Marketing</p><p class="font-body-lg--2 italic">Neque aliquam vestibulum morbi blandit cursus risus at. Scelerisque eleifend donec pretium.</p></div><div class="col-12 col-md-6 col-lg-3 mb-40 mb-lg-0"><img alt="image" class="cover w-75 w-xl-65 border rounded shadow-sm" src="{{imagesDir}}/people/2.jpg"><h4 class="mb-5 font-lg-18">Lance Boyle</h4><p class="font-body-2 font-body-lg-0 text-gray">Customer Service</p><p class="font-body-lg--2 italic">Vel pharetra vel turpis nunc eget. Sit amet consectetur adipiscing elit ut aliquam purusi.</p></div><div class="col-12 col-md-6 col-lg-3 mb-40 mb-md-0"><img alt="image" class="cover w-75 w-xl-65 border rounded shadow-sm" src="{{imagesDir}}/people/9.jpg"><h4 class="mb-5 font-lg-18">Hugh Jorgan</h4><p class="font-body-2 font-body-lg-0 text-gray">Human Resources</p><p class="font-body-lg--2 italic">Augue lacus viverra vitae congue. Non tellus orci ac auctor augue, mauris augue sit ameta.</p></div><div class="col-12 col-md-6 col-lg-3"><img alt="image" class="cover w-75 w-xl-65 border rounded shadow-sm" src="{{imagesDir}}/people/5.jpg"><h4 class="mb-5 font-lg-18">Jay Walker</h4><p class="font-body-2 font-body-lg-0 text-gray">Developer</p><p class="font-body-lg--2 italic">Dui sapien eget mi proin sed libero enim sed faucibus. Praesent elementum facilisis leo vel.</p></div></div></div></section>', "teams/13.jpg"),
	n.RegisterDesignBlock("Teams", '<section class="fdb-block" name="block-14"><div class="container"><div class="row justify-content-center justify-content-xl-around text-center gutters-lg-half"><div class="col-12 col-md-6 col-lg-3 mb-40 mb-lg-0"><img alt="image" class="cover w-75 w-xl-65 border rounded-circle shadow-sm" src="{{imagesDir}}/people/6.jpg"><h4 class="mb-5 font-lg-18">Ginger Rayl</h4><p class="font-body-2 font-body-lg-0 text-gray">Marketing</p><p class="font-body-lg--2 italic">Neque aliquam vestibulum morbi blandit cursus risus at. Scelerisque eleifend donec pretium.</p></div><div class="col-12 col-md-6 col-lg-3 mb-40 mb-lg-0"><img alt="image" class="cover w-75 w-xl-65 border rounded-circle shadow-sm" src="{{imagesDir}}/people/2.jpg"><h4 class="mb-5 font-lg-18">Lance Boyle</h4><p class="font-body-2 font-body-lg-0 text-gray">Customer Service</p><p class="font-body-lg--2 italic">Vel pharetra vel turpis nunc eget. Sit amet consectetur adipiscing elit ut aliquam purusi.</p></div><div class="col-12 col-md-6 col-lg-3 mb-40 mb-md-0"><img alt="image" class="cover w-75 w-xl-65 border rounded-circle shadow-sm" src="{{imagesDir}}/people/9.jpg"><h4 class="mb-5 font-lg-18">Hugh Jorgan</h4><p class="font-body-2 font-body-lg-0 text-gray">Human Resources</p><p class="font-body-lg--2 italic">Augue lacus viverra vitae congue. Non tellus orci ac auctor augue, mauris augue sit ameta.</p></div><div class="col-12 col-md-6 col-lg-3"><img alt="image" class="cover w-75 w-xl-65 border rounded-circle shadow-sm" src="{{imagesDir}}/people/5.jpg"><h4 class="mb-5 font-lg-18">Jay Walker</h4><p class="font-body-2 font-body-lg-0 text-gray">Developer</p><p class="font-body-lg--2 italic">Dui sapien eget mi proin sed libero enim sed faucibus. Praesent elementum facilisis leo vel.</p></div></div></div></section>', "teams/14.jpg")
});