$(function () {
    $("#menu-list").click(function () {
        $("#sidebar_inside").toggleClass("show");
        $("#overlay").toggleClass("show");
    });
    $("#overlay").click(function () {
        $("#sidebar_inside").toggleClass("show");
        $("#overlay").toggleClass("show");
    });
});
