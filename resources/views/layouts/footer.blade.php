        </div>
        </div>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"
            integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
        {{-- toastr js --}}
        <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            // Assuming you're using jQuery
            $('#changePasswordForm').on('submit', function(event) {
                event.preventDefault(); // Prevent the default form submission

                // Get the form data
                var formData = $(this).serialize();

                // Send the AJAX request
                $.ajax({
                    type: 'POST',
                    url: '{{ route('change-password') }}',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        // Handle the successful response
                        if (response.success) {
                            // Display a success message
                            $('#password-change-message').text(response.message).addClass('text-success')
                                .removeClass('text-danger');
                            $('#exampleModal').modal('hide');
                            Swal.fire({
                                position: 'center',
                                icon: 'success',
                                title: 'Password changed successfully.',
                                showConfirmButton: false,
                                timer: 2000
                            })
                        } else {
                            // Display an error message
                            $('#password-change-message').text(response.message).addClass('text-danger')
                                .removeClass('text-success');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log(xhr.responseJSON);
                        // Handle the error response
                        $('#password-change-message').text('An error occurred. Please try again.').addClass(
                            'text-danger').removeClass('text-success');
                        console.error(error);
                    }
                });
            });
        </script>
        <script>
            $(document).ready(function() {
                @if (Session::has('error'))
                    Swal.fire({
                        position: 'center',
                        icon: 'error',
                        title: '{{ Session::get('error') }}',
                        showConfirmButton: true
                    })
                @elseif (Session::has('success'))
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: '{{ Session::get('success') }}',
                        showConfirmButton: false,
                        timer: 2000
                    })
                @elseif (Session::has('info'))
                    Swal.fire({
                        position: 'center',
                        icon: 'info',
                        title: '{{ Session::get('info') }}',
                        showConfirmButton: false,
                        timer: 2000
                    })
                @elseif (Session::has('warning'))
                    Swal.fire({
                        position: 'center',
                        icon: 'warning',
                        title: '{{ Session::get('warning') }}',
                        showConfirmButton: false,
                        timer: 2000
                    })
                @endif
            });
        </script>

        <!-- Jquery Core Js -->
        <script src="{{ asset('assets/bundles/libscripts.bundle.js') }}"></script>
        <script src="{{ asset('assets/bundles/select2/select2.full.min.js') }}"></script>
        <!-- Jquery Page Js -->
        <script>
            $(document).ready(function() {
                // Initialize Select2 on all select elements outside modals
                $('select').not('.modal select').select2();

                // Initialize Select2 on select element within the modal
                $('.modal.bs select').select2();
            });
        </script>

        <script src="{{ asset('assets/js/template.js') }}"></script>
        @yield('script')
        </body>

        </html>
