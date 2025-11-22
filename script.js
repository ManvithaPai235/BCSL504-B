$(document).ready(function() {

    $("#regForm").submit(function(e) {
        let phone = $("input[name='phone']").val();

        if (!/^[0-9]{10}$/.test(phone)) {
            alert("Phone number must be 10 digits");
            e.preventDefault();
        }
    });

});