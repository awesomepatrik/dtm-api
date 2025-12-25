/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require("./bootstrap");

const feather = require("feather-icons");

feather.replace({ "stroke-width": 2, width: 15 });

// parse modal elements
var e = {
    url: $("#ParseModal .modal-body .url"),
    name: $("#ParseModal .modal-body .name"),
    size: $("#ParseModal .modal-body .size"),
    go: $("#ParseModal .modal-body .go"),
    form: $("#ParseModal .parse_form")
};

//
$(document).ready(function() {
    // function that will open the modal for parsing a document
    $(".tbl-parse-btn").click(function() {
        // get ID from button
        let id = $(this).data("id");
        // get XML data from server
        axios.get(`/xml/${id}`).then(({ data }) => {
            e.url.text(data.url);
            e.name.text(data.name);
            e.size.text(data.size);
            e.go.text(data.created_at);
            e.form.attr("action", `/xml/parse/${data.id}`);
            // open modal
            $("#ParseModal").modal({
                backdrop: "static"
            });
        });
    });
});
