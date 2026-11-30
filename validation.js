
$(document).ready(function () {

    $("#registrationForm").submit(function (event) {

        let errors = [];

        let name = $("input[name='student_name']").val().trim();
        let usn = $("input[name='usn']").val().trim();
        let email = $("input[name='email']").val().trim();
        let phone = $("input[name='phone']").val().trim();
        let guardian = $("input[name='guardian_phone']").val().trim();
        let pin = $("input[name='pincode']").val().trim();

        if (!/^[A-Za-z .'-]{2,100}$/.test(name))
            errors.push("Enter a valid student name.");

        if (!/^[A-Za-z0-9-]{5,30}$/.test(usn))
            errors.push("Enter a valid USN.");

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email))
            errors.push("Enter a valid email.");

        if (!/^[6-9][0-9]{9}$/.test(phone))
            errors.push("Enter a valid 10-digit phone number.");

        if (!/^[6-9][0-9]{9}$/.test(guardian))
            errors.push("Enter a valid parent phone number.");

        if (!/^[0-9]{6}$/.test(pin))
            errors.push("Enter a valid 6-digit PIN code.");

        if ($("#registrationForm input[required], #registrationForm select[required], #registrationForm textarea[required]").filter(function () {
            return !$(this).val().trim();
        }).length > 0) {
            errors.push("Please fill all required fields.");
        }

        if (errors.length > 0) {
            event.preventDefault();
            $("#errorMessage").html(errors.join("<br>"));
        } else {
            $("#errorMessage").text("");
        }

    });

});
