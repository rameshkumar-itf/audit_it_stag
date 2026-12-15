/*

Template Name: Admin Template

Author: Wrappixel



File: js

*/

// ============================================================== 

// Auto select left navbar

// ============================================================== 

$(function () {

    var url = window.location;

    var element = $('ul#sidebarnav a').filter(function () {

        return this.href == url;

    }).addClass('active').parent().addClass('active');

    while (true) {

        if (element.is('li')) {

            element = element.parent().addClass('in').parent().addClass('active').children('a').addClass('active');

            

        }

        else {

            break; 

        }

    }

    $('#sidebarnav a').on('click', function (e) {

        

            if (!$(this).hasClass("active")) {

                // hide any open menus and remove all other classes

                $("ul", $(this).parents("ul:first")).removeClass("in");

                $("a", $(this).parents("ul:first")).removeClass("active");

                

                // open our new menu and add the open class

                $(this).next("ul").addClass("in");

                $(this).addClass("active");

                

            }

            else if ($(this).hasClass("active")) {

                $(this).removeClass("active");

                $(this).parents("ul:first").removeClass("active");

                $(this).next("ul").removeClass("in");

            }

    })

    $('#sidebarnav >li >a.has-arrow').on('click', function (e) {

        e.preventDefault();

    });

});





$(function () {

    var url = window.location;

    var element = $('ul.sidebarnav a').filter(function () {

        return this.href == url;

    }).addClass('active').parent().addClass('active');

    while (true) {

        if (element.is('li')) {

            element = element.parent().addClass('in').parent().addClass('active').children('a').addClass('active');

            

        }

        else {

            break; 

        }

    }

    $('.sidebarnav a').on('click', function (e) {

        

            if (!$(this).hasClass("active")) {

                // hide any open menus and remove all other classes

                $("ul", $(this).parents("ul:first")).removeClass("in");

                $("a", $(this).parents("ul:first")).removeClass("active");

                

                // open our new menu and add the open class

                $(this).next("ul").addClass("in");

                $(this).addClass("active");

                

            }

            else if ($(this).hasClass("active")) {

                $(this).removeClass("active");

                $(this).parents("ul:first").removeClass("active");

                $(this).next("ul").removeClass("in");

            }

    })

    $('.sidebarnav >li >a.has-arrow').on('click', function (e) {

        e.preventDefault();

    });

});

$(document).ready(function () {

    var sections = ['metrics-collapse', 'accounts-collapse'];

    $.each(sections, function (index, id) {

        var el = $('#' + id);
        var button = $('[data-bs-target="#' + id + '"]');
        var arrow = button.find('.arrow-icon');

        // Restore state
        if (localStorage.getItem(id) === 'open') {
            el.addClass('show');
            arrow.addClass('arrow-rotate');
        }

        // Default: open Metrics first time
        if (localStorage.getItem(id) === null && id === 'metrics-collapse') {
            el.addClass('show');
            arrow.addClass('arrow-rotate');
        }

        // When opened
        el.on('shown.bs.collapse', function () {
            localStorage.setItem(id, 'open');
            arrow.addClass('arrow-rotate');
        });

        // When closed
        el.on('hidden.bs.collapse', function () {
            localStorage.setItem(id, 'closed');
            arrow.removeClass('arrow-rotate');
        });

    });

   $('#logoutBtn').on('click', function (e) {
        e.preventDefault();

        // Clear storage
        localStorage.removeItem('metrics-collapse');
        localStorage.removeItem('accounts-collapse');

        // OR (safer)
        // localStorage.clear();
        window.location.href = $(this).attr('href');
    });

});