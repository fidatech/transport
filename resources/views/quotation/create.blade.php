@extends('layouts.base')
@section('body')
    <!-- Body: Body -->
    <div class="body d-flex py-lg-3 py-md-2">
        <form action="{{ route('quotations.store') }}" method="post">
            @csrf()
            <div class="container-xxl">
                <div class="row align-items-center">
                    <div class="border-0 mb-4">
                        <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                            <h3 class="h4 py-3 mb-0">Add Quotation</h3>
                        </div>
                        {{--<a class="pull-right" href="#">Add Roznamcha</a>--}}
                    </div>
                </div> <!-- Row end  -->

                <div class="row g-3 mb-3">
                    <div class="col-3">
                        <label for="ship_line" class="form-label">Date <span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <input type="date" class="form-control" id="date" aria-describedby="inputGroupPrepend" required="" name="date">
                            <div class="invalid-feedback">
                                Error!
                            </div>
                        </div>
                    </div>
                    <div class="col-3">
                        <label for="ship_line" class="form-label">Currency<span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <select class="form-select" aria-describedby="inputGroupPrepend" required="" name="currency_id">

                                <option value="" readonly selected>--Currency--</option>
                                @foreach ($currencies as $currency)

                                    <option value="{{ $currency->id }}">{{ $currency->name }}</option>

                                @endforeach
                            </select>
                            <div class="invalid-feedback">
                                Error!
                            </div>
                            <input type="hidden" id="receiving_exchange">
                        </div>
                    </div>
                    <div class="col-3">
                        <label for="ship_line" class="form-label">Title<span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <input type="text" class="form-control" name="title">
                            <div class="invalid-feedback">
                                Error!
                            </div>
                            <input type="hidden" id="payment_exchange">
                        </div>
                    </div>
                    <div class="col-3">
                        <label for="ship_line" class="form-label">Customer<span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <select class="form-select" onchange="handleCustomerSelection(this)" aria-describedby="inputGroupPrepend" required="" name="customer_id">

                                <option value="" readonly selected>--Customer--</option>

                                @foreach ($customers as $customer)

                                    <option value="{{ $customer->id }}">{{ $customer->name }} - [{{$customer->type}}]</option>

                                @endforeach
                                <option value="other">Other</option>
                            </select>
                            <div id="otherCustomerContainer" style="display: none;">
                                <label for="otherCustomer">Other Customer:</label>
                                <input type="text" name="customer_name" id="otherCustomer" placeholder="Enter customer name">
                            </div>
                            <div class="invalid-feedback">
                                Error!
                            </div>
                            <div id="otherCustomerContainerPhone" style="display: none;">
                                <label for="otherCustomer">Phone Number:</label>
                                <input type="text" name="phone" id="otherCustomerPhone" placeholder="Enter Customer Phone">
                            </div>
                            <div class="invalid-feedback">
                                Error!
                            </div>
                        </div>
                    </div>
                </div>
<hr>
                <div class="row g-3 mb-3" id="productContainer">
                    <div class="col-2">
                        <label for="ship_line" class="form-label">Name<span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <input type="text" class="form-control" name="product_name[]">
                            <div class="invalid-feedback">
                                Error!
                            </div>
                        </div>
                    </div>
                    <div class="col-2">
                        <label for="ship_line" class="form-label">Measurement Type<span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <select class="form-select" aria-describedby="inputGroupPrepend" required="" name="type[]">

                                <option value="" readonly selected>--Type--</option>
                                <option value="CBS">CBS</option>
                                <option value="KGs">KGs</option>
                            </select>

                            <div class="invalid-feedback">
                                Error!
                            </div>
                        </div>
                    </div>
                    <div class="col-2">
                        <label for="ship_line" class="form-label">Description<span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <input type="text" class="form-control" name="description[]">
                            <div class="invalid-feedback">
                                Error!
                            </div>
                        </div>
                    </div>
                    <div class="col-2">
                        <label for="ship_line" class="form-label">Quantity<span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <input type="text" class="form-control" name="quantity[]">
                            <div class="invalid-feedback">
                                Error!
                            </div>
                        </div>
                    </div>
                    <div class="col-2">
                        <label for="ship_line" class="form-label">Price<span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <input type="number" step="any" class="form-control" name="price[]">
                            <div class="invalid-feedback">
                                Error!
                            </div>
                        </div>
                    </div>
                    <div class="col-2">
                        <label for="ship_line" class="form-label">&nbsp;</label>

                        <div class="input-group has-validation">
                            <input onclick="duplicateProduct()" type="button" class="btn btn-primary" value="+">
                        </div>
                    </div>

                </div>


            </div>
            <button type="submit" class="btn btn-primary pull-right" id="save-container-btn">Create</button>
            <button type="button" class="btn btn-secondary pull-right" onclick="goBack()">Close</button>
        </form>

        <script>
            var myModal = document.getElementById('addPackage')
            var myInput = document.getElementById('category_name')

            myModal.addEventListener('shown.bs.modal', function () {
                myInput.focus()
            })
            //            function setAccount(id){
            //                var selectElement = document.getElementById("mySelect");
            //                var selectedOption = selectElement.options[selectElement.selectedIndex];
            //                var selectedOptionText = selectedOption.text;
            //                alert(selectedOptionText);
            //            }

        </script>
        @endsection
        @section('script')
            <script>
                function setAccount(id){
                    var selectedValue = id;
                    if (selectedValue) {
                        $.ajax({
                            url: '/customer-dropdown/' + selectedValue,
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                var secondDropdown = $('#receiving_account');
                                secondDropdown.empty();

                                var secondDropdown = $('#receiving_account');
                                if(data.id == 0){
                                    return getAgents();
                                }
                                else if(data.type == 'customer'){
                                    return getSafe();
                                }
                            }
                        });
                    } else {
                        $('#secondDropdown').empty();
                    }
                }
                function getAgents(){
                    var selectedValue = 'agent';
                    if (selectedValue) {
                        $.ajax({
                            url: '/agent-dropdown/' + selectedValue,
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                var secondDropdown = $('#receiving_account');
                                secondDropdown.empty();
//            secondDropdown.append('<option value="">Select an option</option>');
                                $.each(data, function(key, value) {
                                    secondDropdown.append('<option value="' + value.id + '">' + value.name + ' - [' + value.type + ']</option>');
                                    secondDropdown.prop('disabled',false);
                                });
                            }
                        });
                    } else {
                        $('#secondDropdown').empty();
                    }
                }

                //All Customers
                function getAllCustomers(){
                    var selectedValue = 'customers';
                    if (selectedValue) {
                        $.ajax({
                            url: '/all-customer-dropdown/' + selectedValue,
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                var secondDropdown = $('#receiving_account');
                                secondDropdown.empty();
                                $.each(data, function(key, value) {
                                    secondDropdown.append('<option value="' + value.id + '">' + value.name + ' - [' + value.type + ']</option>');
                                    secondDropdown.prop('disabled',false);
                                });

                            }
                        });
                    } else {
                        $('#secondDropdown').empty();
                    }
                }

                //Safe
                function getSafe(){
                    var selectedValue = 'customers';
                    if (selectedValue) {
                        $.ajax({
                            url: '/safe-dropdown/' + selectedValue,
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                var secondDropdown = $('#receiving_account');
                                secondDropdown.empty();
//            secondDropdown.append('<option value="">Select an option</option>');
                                $.each(data, function(key, value) {
                                    secondDropdown.append('<option value="' + value.id + '">' + value.name + ' - [' + value.type + ']</option>');
                                    secondDropdown.prop('disabled',false);
                                });

                            }
                        });
                    } else {
                        $('#secondDropdown').empty();
                    }
                }

                //                Payment Amount Exchange

                function ExchangeRate(){
                    var paymentCurrency = $('#p_currency option:selected').text();
                    var receivingCurrency = $('#r_currency option:selected').text();

//                    var r_amount = parseFloat($('#receiving_exchange').val());
//                    var exchange = parseFloat($('#exchange').val());

                    var exchangeRate = parseFloat($('#exchange').val()) || 0;
                    var paymentAmount = parseFloat($('#payment_amount').val()) || 0;

                    var receivingAmount;

                    if (paymentCurrency === receivingCurrency) {
                        receivingAmount = paymentAmount;
                    } else if (paymentCurrency === 'USD') {
                        receivingAmount = paymentAmount * exchangeRate;
                    } else if (receivingCurrency === 'USD') {
                        receivingAmount = paymentAmount / exchangeRate;
                    } else if (paymentCurrency === 'AFN') {
                        receivingAmount = paymentAmount * exchangeRate;
                    } else if (receivingCurrency === 'AFN') {
                        receivingAmount = paymentAmount / exchangeRate;
                    } else if (paymentCurrency === 'IRR') {
                        receivingAmount = paymentAmount * (exchangeRate / 10);
                    } else if (receivingCurrency === 'IRR') {
                        receivingAmount = paymentAmount / (exchangeRate / 10);
                    } else if (paymentCurrency === 'PKR') {
                        receivingAmount = paymentAmount * exchangeRate;
                    } else if (receivingCurrency === 'PKR') {
                        receivingAmount = paymentAmount / exchangeRate;
                    } else {
                        receivingAmount = paymentAmount * (1 / exchangeRate);
                        $('#r_amount').val(receivingAmount.toFixed(2));
                    }

                    $('#r_amount').val(receivingAmount.toFixed(2));
                }

                function paymentExchange(){
                    var selectedValue = $('#p_currency').val();
                    if (selectedValue) {
                        $.ajax({
                            url: '/payment-exchange/' + selectedValue,
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                return ExchangeRate();
                            }
                        });
                    }
                }
                function receivingExchange(){
                    var selectedValue = $('#r_currency').val();
                    if (selectedValue) {
                        $.ajax({
                            url: '/receiving-exchange/' + selectedValue,
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                ExchangeRate();
                            }
                        });
                    }
                }
            </script>
            <script>
                function goBack() {
                    window.history.back();
                }
            </script>
            <script>
                function handleCustomerSelection(dropdown) {
                    var otherCustomerContainer = document.getElementById('otherCustomerContainer');
                    var otherCustomerContainerPhone = document.getElementById('otherCustomerContainerPhone');

                    if (dropdown.value === 'other') {
                        otherCustomerContainer.style.display = 'block';
                        otherCustomerContainerPhone.style.display = 'block';
                    } else {
                        otherCustomerContainer.style.display = 'none';
                        otherCustomerContainerPhone.style.display = 'none';
                    }
                }

                function duplicateProduct() {
                    var productContainer = document.getElementById('productContainer');
                    var clonedContainer = productContainer.cloneNode(true);

                    // Replace the "+" button with a "-" button in the cloned row
                    var addButton = clonedContainer.querySelector('.btn-primary');
                    addButton.value = '-';
                    addButton.classList.remove('btn-primary');
                    addButton.classList.add('btn-danger');
                    addButton.setAttribute('onclick', 'removeProduct(this)');

                    // Append the cloned row
                    productContainer.parentNode.appendChild(clonedContainer);
                }
                function removeProduct(button) {
                    var productRow = button.closest('.row');
                    productRow.parentNode.removeChild(productRow);
                }
            </script>
@endsection