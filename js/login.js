$(document).ready(function () {

    $("#togglePassword").click(function () {

        const password = $("#password");

        if (password.attr("type") === "password") {

            password.attr("type", "text");

            $(this).text("Hide");

        } else {

            password.attr("type", "password");

            $(this).text("Show");

        }

    });


    $("#loginBtn").click(function () {

        const email = $("#email").val().trim();

        const password = $("#password").val();


        if (email === "") {

            showMessage(
                "Please enter your email.",
                "danger"
            );

            return;
        }


        if (password === "") {

            showMessage(
                "Please enter your password.",
                "danger"
            );

            return;
        }


        const button = $("#loginBtn");

        button.prop("disabled", true);

        button.text("Logging in...");


        $.ajax({

            url: "php/login.php",

            type: "POST",

            dataType: "json",

            data: {
                email: email,
                password: password
            },


            success: function (response) {

                if (response.success) {

                    localStorage.setItem(
                        "user",
                        JSON.stringify(response.user)
                    );


                    localStorage.setItem(
                        "session_token",
                        response.session_token
                    );


                    showMessage(
                        "Login successful!",
                        "success"
                    );


                    setTimeout(function () {

                        window.location.href =
                            "profile.html";

                    }, 500);

                } else {

                    showMessage(
                        response.message,
                        "danger"
                    );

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

                button.text("Login");

            }

        });

    });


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