
$(document).ready(function () {

    // validation

        function showError(id, message) {
            $('#' + id).addClass('is-invalid');
            $('#' + id).closest('[class*="col-"]').append('<div class="error text-danger small mt-1">' + message + '</div>');
        }

        function checkField(id) {
            var field = $('#' + id);
            var value = field.val().trim();

            field.removeClass('is-invalid');
            field.closest('[class*="col-"]').find('.error').remove();

            if (id == 'name' && value.length < 3) {
                showError(id, 'Enter at least 3 characters');
            }
            if (id == 'phone' && (value.length != 10 || isNaN(value))) {
                showError(id, 'Enter a 10-digit phone number');
            }
            if (id == 'email' && (value.indexOf('@') < 1 || value.indexOf('.') == -1)) {
                showError(id, 'Enter a valid email');
            }
            if (id == 'password' && field.val().length < 8) {
                showError(id, 'Password needs at least 8 characters');
            }
            if (id == 'c_password' && (value == '' || field.val() != $('#password').val())) {
                showError(id, 'Passwords do not match');
            }
            if ((id == 'country' || id == 'state' || id == 'district') && value == '') {
                showError(id, 'Please select a ' + id);
            }
            if (id == 'address' && value == '') {
                showError(id, 'Enter your address');
            }
        }

        $('input, select, textarea').not('[name="_token"]').blur(function () {
            checkField(this.id);
        });

        $('form').submit(function (event) {
            $('input, select, textarea').not('[name="_token"]').each(function () {
                checkField(this.id);
            });

            if ($('.error').length > 0) {
                event.preventDefault();
            }
        });

        // show or hide the password
        $('.toggle-pass').click(function () {
            var input = $('#' + $(this).data('target'));

            if (input.attr('type') == 'password') {
                input.attr('type', 'text');
            } else {
                input.attr('type', 'password');
            }

            $(this).find('i').toggleClass('bi-eye bi-eye-slash');
        });

    // fetch state
    $('#country').change(function () {

        var country_id = $(this).val();

        $.ajax({
            url: "/get-states/" + country_id,
            type: "GET",

            success: function (states) {

                $('#state').empty();

                $('#state').append(
                    '<option value="">Select State</option>'
                ); 

                $.each(states, function (key, state) {

                    $('#state').append(
                        '<option value="' + state.id + '">' +
                        state.state_name +
                        '</option>'
                    );

                });
            }
        });

    });

    // fetch districts
    $('#state').change(function () {

        var state_id = $(this).val();

        $.ajax({
            url: "/get-districts/" + state_id,
            type: "GET",

            success: function (districts) {

                $('#district').empty();

                $('#district').append(
                    '<option value="">Select District</option>'
                );

                $.each(districts, function (key, district) {

                    $('#district').append(
                        '<option value="' + district.id + '">' +
                        district.district_name +
                        '</option>'
                    );

                });
            },

            error: function (xhr) {
                console.log(xhr.status);
                console.log(xhr.responseText);
            }
        });

    });

});