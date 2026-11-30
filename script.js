
$(document).ready(function () {

    $("#registrationForm").on("submit", function (event) {

        const name = $("input[name='name']").val().trim();
        const phone = $("input[name='phone']").val().trim();
        const guardian = $("input[name='guardian_phone']").val().trim();
        const pin = $("input[name='pincode']").val().trim();

        if (!/^[A-Za-z ]{2,100}$/.test(name)) {
            alert("Please enter a valid full name.");
            event.preventDefault();
            return;
        }

        if (!/^[0-9]{10}$/.test(phone)) {
            alert("Phone number must contain 10 digits.");
            event.preventDefault();
            return;
        }

        if (!/^[0-9]{10}$/.test(guardian)) {
            alert("Guardian phone must contain 10 digits.");
            event.preventDefault();
            return;
        }

        if (!/^[0-9]{6}$/.test(pin)) {
            alert("PIN code must contain 6 digits.");
            event.preventDefault();
            return;
        }

        if (!this.checkValidity()) {
            alert("Please complete all required fields.");
            event.preventDefault();
            return;
        }

        return confirm("Are you sure you want to submit your application?");
    });

});
