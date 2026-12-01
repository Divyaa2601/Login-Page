$(document).ready(function () {

    const user = JSON.parse(
        localStorage.getItem("user")
    );

    const sessionToken = localStorage.getItem(
        "session_token"
    );


    /*
     * Check localStorage session.
     */

    if (!user || !sessionToken) {

        window.location.href = "login.html";

        return;
    }


    /*
     * Display basic user information.
     */

    $("#name").val(user.name);

    $("#email").val(user.email);


    /*
     * Load profile from MongoDB.
     */

    $.ajax({

        url: "php/get_profile.php",

        type: "POST",

        dataType: "json",

        data: {
            session_token: sessionToken
        },


        success: function (response) {

            if (!response.success) {

                clearLoginData();

                window.location.href =
                    "login.html";

                return;
            }


            if (response.profile) {

                $("#age").val(
                    response.profile.age
                );

                $("#dob").val(
                    response.profile.dob
                );

                $("#contact").val(
                    response.profile.contact
                );
            }

        },


        error: function () {

            showMessage(
                "Failed to load profile.",
                "danger"
            );

        }

    });


    /*
     * Save profile using AJAX.
     */

    $("#saveProfileBtn").click(function () {

        const age = $("#age").val().trim();

        const dob = $("#dob").val();

        const contact = $("#contact").val().trim();


        if (
            age === "" ||
            dob === "" ||
            contact === ""
        ) {

            showMessage(
                "Please fill all profile fields.",
                "danger"
            );

            return;
        }


        if (
            !/^[0-9]+$/.test(age) ||
            Number(age) < 1 ||
            Number(age) > 120
        ) {

            showMessage(
                "Please enter a valid age.",
                "danger"
            );

            return;
        }


        if (!/^[0-9]{10}$/.test(contact)) {

            showMessage(
                "Contact number must contain 10 digits.",
                "danger"
            );

            return;
        }


        const button = $("#saveProfileBtn");

        button.prop("disabled", true);

        button.text("Saving...");


        $.ajax({

            url: "php/save_profile.php",

            type: "POST",

            dataType: "json",

            data: {

                session_token: sessionToken,

                age: age,

                dob: dob,

                contact: contact

            },


            success: function (response) {

                if (response.success) {

                    showMessage(
                        "Profile saved successfully!",
                        "success"
                    );

                } else {

                    showMessage(
                        response.message,
                        "danger"
                    );

                    if (
                        response.message.includes("session")
                    ) {

                        clearLoginData();

                        window.location.href =
                            "login.html";
                    }
                }

            },


            error: function () {

                showMessage(
                    "Server error. Please try again.",
                    "danger"
                );

            },


            complete: function () {

                button.prop("disabled", false);

                button.text("Save Profile");

            }

        });

    });


    /*
     * Logout.
     */

    $("#logoutBtn").click(function () {

        const button = $("#logoutBtn");

        button.prop("disabled", true);

        button.text("Logging out...");


        $.ajax({

            url: "php/logout.php",

            type: "POST",

            dataType: "json",

            data: {

                session_token: sessionToken

            },


            success: function () {

                clearLoginData();

                window.location.href =
                    "login.html";

            },


            error: function () {

                showMessage(
                    "Logout failed. Please try again.",
                    "danger"
                );

                button.prop("disabled", false);

                button.text("Logout");

            }

        });

    });


    function clearLoginData() {

        localStorage.removeItem("user");

        localStorage.removeItem("session_token");

    }


    function showMessage(message, type) {

        $("#message").html(
            '<div class="alert alert-' +
            type +
            '">' +
            message +
            '</div>'
        );

    }

});