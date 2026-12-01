$(document).ready(function () {

    // =========================================
    // Password Elements
    // =========================================

    const passwordInput = $("#password");

    const passwordChoice = $("#passwordChoice");

    const suggestedPasswordBox =
        $("#suggestedPasswordBox");

    const passwordRequirements =
        $("#passwordRequirements");


    // =========================================
    // Password Field Focus
    // =========================================

    passwordInput.on("focus", function () {

        /*
         * Show the password choice only when
         * the password field is empty.
         */

        if (
            passwordInput.val() === "" &&
            passwordChoice.hasClass("d-none") &&
            suggestedPasswordBox.hasClass("d-none") &&
            passwordRequirements.hasClass("d-none")
        ) {

            passwordChoice.removeClass("d-none");

        }

    });


    // =========================================
    // Generate Strong Password
    // =========================================

    function generateStrongPassword() {

        const uppercase =
            "ABCDEFGHIJKLMNOPQRSTUVWXYZ";

        const lowercase =
            "abcdefghijklmnopqrstuvwxyz";

        const numbers =
            "0123456789";

        const special =
            "@#$%&*!";

        const allCharacters =
            uppercase +
            lowercase +
            numbers +
            special;


        /*
         * First add one character from each
         * required category.
         */

        let password =
            uppercase[
                Math.floor(
                    Math.random() * uppercase.length
                )
            ] +

            lowercase[
                Math.floor(
                    Math.random() * lowercase.length
                )
            ] +

            numbers[
                Math.floor(
                    Math.random() * numbers.length
                )
            ] +

            special[
                Math.floor(
                    Math.random() * special.length
                )
            ];


        /*
         * Add more characters until password
         * reaches 12 characters.
         */

        while (password.length < 12) {

            password +=
                allCharacters[
                    Math.floor(
                        Math.random() *
                        allCharacters.length
                    )
                ];

        }


        /*
         * Shuffle the generated password.
         */

        password =
            password
                .split("")
                .sort(() => Math.random() - 0.5)
                .join("");


        return password;

    }


    // =========================================
    // Suggested Password Button
    // =========================================

    $("#suggestedPasswordBtn").on(
        "click",
        function () {

            const generatedPassword =
                generateStrongPassword();


            $("#suggestedPassword").text(
                generatedPassword
            );


            passwordChoice.addClass("d-none");

            suggestedPasswordBox.removeClass(
                "d-none"
            );

        }
    );


    // =========================================
    // Use Suggested Password
    // =========================================

    $("#useSuggestedPasswordBtn").on(
        "click",
        function () {

            const generatedPassword =
                $("#suggestedPassword").text();


            passwordInput.val(
                generatedPassword
            );


            suggestedPasswordBox.addClass(
                "d-none"
            );


            passwordRequirements.addClass(
                "d-none"
            );


            /*
             * Reset Show/Hide button.
             */

            $("#togglePassword").text(
                "Show"
            );


            /*
             * Clear any previous error message.
             */

            $("#message")
                .removeClass("error success")
                .text("");

        }
    );


    // =========================================
    // Back From Suggested Password
    // =========================================

    $("#backToPasswordChoiceBtn").on(
        "click",
        function () {

            suggestedPasswordBox.addClass(
                "d-none"
            );

            passwordChoice.removeClass(
                "d-none"
            );

        }
    );


    // =========================================
    // Create My Own Password
    // =========================================

    $("#ownPasswordBtn").on(
        "click",
        function () {

            passwordChoice.addClass(
                "d-none"
            );

            passwordRequirements.removeClass(
                "d-none"
            );

            passwordInput.focus();

        }
    );


    // =========================================
    // Back From Own Password
    // =========================================

    $("#backToChoiceFromOwnBtn").on(
        "click",
        function () {

            passwordRequirements.addClass(
                "d-none"
            );

            passwordChoice.removeClass(
                "d-none"
            );

        }
    );


    // =========================================
    // Update Password Requirement
    // =========================================

    function updateRequirement(
        element,
        isValid
    ) {

        const requirement =
            $(element);

        const icon =
            requirement.find(
                ".requirement-icon"
            );


        if (isValid) {

            requirement
                .removeClass("invalid")
                .addClass("valid");

            icon.text("✓");

        } else {

            requirement
                .removeClass("valid")
                .addClass("invalid");

            icon.text("✗");

        }

    }


    // =========================================
    // Live Password Validation
    // =========================================

    passwordInput.on(
        "input",
        function () {

            const password =
                $(this).val();


            const hasLength =
                password.length >= 8;


            const hasUppercase =
                /[A-Z]/.test(password);


            const hasLowercase =
                /[a-z]/.test(password);


            const hasNumber =
                /[0-9]/.test(password);


            const hasSpecial =
                /[^A-Za-z0-9]/.test(password);


            updateRequirement(
                "#lengthRequirement",
                hasLength
            );


            updateRequirement(
                "#uppercaseRequirement",
                hasUppercase
            );


            updateRequirement(
                "#lowercaseRequirement",
                hasLowercase
            );


            updateRequirement(
                "#numberRequirement",
                hasNumber
            );


            updateRequirement(
                "#specialRequirement",
                hasSpecial
            );


            /*
             * Show strong password message
             * only when every requirement
             * is satisfied.
             */

            if (
                hasLength &&
                hasUppercase &&
                hasLowercase &&
                hasNumber &&
                hasSpecial
            ) {

                $("#strongPasswordMessage")
                    .removeClass("d-none");

            } else {

                $("#strongPasswordMessage")
                    .addClass("d-none");

            }

        }
    );


    // =========================================
    // Show / Hide Password
    // =========================================

    $("#togglePassword").on(
        "click",
        function () {

            const currentType =
                passwordInput.attr("type");


            if (currentType === "password") {

                passwordInput.attr(
                    "type",
                    "text"
                );

                $(this).text("Hide");

            } else {

                passwordInput.attr(
                    "type",
                    "password"
                );

                $(this).text("Show");

            }

        }
    );


    // =========================================
    // Registration
    // =========================================

    $("#registerBtn").on(
        "click",
        function () {

            const name =
                $("#name").val().trim();


            const email =
                $("#email").val().trim();


            const password =
                passwordInput.val();


            // ---------------------------------
            // Name Validation
            // ---------------------------------

            if (name === "") {

                $("#message")
                    .removeClass("success")
                    .addClass("error")
                    .text(
                        "Please enter your name."
                    );

                return;

            }


            // ---------------------------------
            // Email Validation
            // ---------------------------------

            if (email === "") {

                $("#message")
                    .removeClass("success")
                    .addClass("error")
                    .text(
                        "Please enter your email."
                    );

                return;

            }


            // ---------------------------------
            // Email Format
            // ---------------------------------

            const emailPattern =
                /^[^\s@]+@[^\s@]+\.[^\s@]+$/;


            if (!emailPattern.test(email)) {

                $("#message")
                    .removeClass("success")
                    .addClass("error")
                    .text(
                        "Please enter a valid email address."
                    );

                return;

            }


            // ---------------------------------
            // Password Validation
            // ---------------------------------

            const passwordPattern =
                /^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,}$/;


            if (!passwordPattern.test(password)) {

                passwordRequirements.removeClass(
                    "d-none"
                );


                $("#message")
                    .removeClass("success")
                    .addClass("error")
                    .text(
                        "Please create a strong password that meets all the requirements."
                    );

                return;

            }


            // ---------------------------------
            // Loading State
            // ---------------------------------

            $("#registerBtn")
                .prop("disabled", true)
                .text("Registering...");


            // ---------------------------------
            // AJAX Registration
            // ---------------------------------

            $.ajax({

                url: "php/register.php",

                type: "POST",

                dataType: "json",

                data: {

                    name: name,

                    email: email,

                    password: password

                },


                success: function (response) {


                    if (response.success) {

                        $("#message")
                            .removeClass("error")
                            .addClass("success")
                            .text(
                                response.message
                            );


                        /*
                         * Redirect to login page.
                         */

                        setTimeout(
                            function () {

                                window.location.href =
                                    "login.html";

                            },
                            1200
                        );


                    } else {

                        $("#message")
                            .removeClass("success")
                            .addClass("error")
                            .text(
                                response.message
                            );


                        $("#registerBtn")
                            .prop(
                                "disabled",
                                false
                            )
                            .text("Register");

                    }

                },


                error: function () {

                    $("#message")
                        .removeClass("success")
                        .addClass("error")
                        .text(
                            "Something went wrong. Please try again."
                        );


                    $("#registerBtn")
                        .prop(
                            "disabled",
                            false
                        )
                        .text("Register");

                }

            });

        }
    );

});