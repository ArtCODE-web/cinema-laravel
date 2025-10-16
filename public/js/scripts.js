var $ = jQuery.noConflict();

const ACTIVE_TAB_CLASSNAME = "active-tab";

function updateActiveClass($el, activeClassName) {
    if ($el.attr("href")) {
        $el.addClass(activeClassName);
        let parent = $el.parent();
        let siblings = parent.siblings();
        let siblings_tabs = siblings.find("> *");
        siblings_tabs.removeClass(activeClassName);
    } else {
        $el.addClass(activeClassName)
            .siblings().removeClass(activeClassName);
    }
}

$(document).ready(function () {

    var rellax = new Rellax('.rellax');
    
    tippy(".tippy-dropdown-btn", {
        allowHTML: true,
        placement: 'bottom',
        trigger: 'click',
    });
    let slider = $(".swiper-auto-dates");
    if(slider.length > 0) {
        slider.each(function(idx, item) {
            new Swiper(item, {
                slidesPerView: "auto", spaceBetween: 6,
            });
        })
    }

    $("[data-tab-link]").on("click", function (e) {
        e.preventDefault();

        const $link = $(this);

        const $tabs = $link.closest(".tabs");
        const href = $link.attr("href").split("#")[1];

        const $targetTab = $tabs.find(`[data-id="${href}"]`);
        const $targetOptionalTabItem = $tabs.find(`[data-option-id="${href}"]`);
        const $optionalItems = $tabs.find("[data-option-id]")

        $optionalItems.removeClass(ACTIVE_TAB_CLASSNAME)
        updateActiveClass($link, ACTIVE_TAB_CLASSNAME)
        updateActiveClass($targetTab, ACTIVE_TAB_CLASSNAME)
        updateActiveClass($targetOptionalTabItem, ACTIVE_TAB_CLASSNAME)

        $("html,body").animate({ scrollTop: $tabs.offset().top });

    });

    let btnToggleMenu = $(".btn-call-toggle-js");
    btnToggleMenu.on("click", function(ev) {
        ev.preventDefault();
        $(this).toggleClass("--show");
        let modal = $(this).parent().next();
        if(modal.length > 0) {
            modal.toggleClass("--show");
            if(modal.hasClass("--show")) { modal.slideDown(350); } 
            else { modal.slideUp(350); }
        }
        
    })

});