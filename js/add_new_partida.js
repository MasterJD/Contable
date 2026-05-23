document.addEventListener('DOMContentLoaded', function () {
    var elems = document.querySelectorAll('.fixed-action-btn');
    var instances = M.FloatingActionButton.init(elems, options);
});

$(document).ready(function () {
    $('.fixed-action-btn').floatingActionButton();
});

function delete_fields() {

    var res = confirm("Esta seguro de resetear los campos?");

    if (res == true) {

        document.getElementById("form1").reset();
        document.getElementById("form2").reset();


    }

}