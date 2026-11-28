@extends('layouts.base')
@section('body')
    <!-- Body: Body -->
    <div class="body d-flex py-lg-3 py-md-2">
        <form action="{{ route('roznamcha.update',$debit->code) }}" method="post">
            @method('PUT')
            @csrf()
            <div class="container-xxl">
                <div class="row align-items-center">
                    <div class="border-0 mb-4">
                        <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                            <h3 class="h4 py-3 mb-0">Add Journal</h3>
                        </div>
                        {{--<a class="pull-right" href="#">Add Roznamcha</a>--}}
                    </div>
                </div> <!-- Row end  -->

                <div class="row g-3 mb-3">
                    <div class="col-3">
                        <label for="ship_line" class="form-label">Date <span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <input type="date" class="form-control" id="date" value="{{ $debit->date }}" aria-describedby="inputGroupPrepend" required="" name="date">
                            <div class="invalid-feedback">
                                Error!
                            </div>
                        </div>
                    </div>
                    <div class="col-3">
                        <label for="ship_line" class="form-label">Receiving Currency<span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <input type="hidden" value="{{ $debit->id }}" name="debit_id">
                            <input type="hidden" value="{{ $credit->id }}" name="credit_id">
                            <select class="form-select" onchange="receivingExchange()" id="r_currency" aria-describedby="inputGroupPrepend" required="" name="r_currency_id">


                                <option value="{{ $debit->currency_id }}" readonly selected>{{ $debit->_currency->name }}</option>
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
                        <label for="ship_line" class="form-label">Payment Currency<span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <select class="form-select" onchange="paymentExchange()" id="p_currency" aria-describedby="inputGroupPrepend" required="" name="p_currency_id">


                                <option value="{{ $credit->currency_id }}" readonly selected>{{ $credit->_currency->name }}</option>

                                @foreach ($currencies as $currency)

                                    <option value="{{ $currency->id }}">{{ $currency->name }}</option>

                                @endforeach


                            </select>
                            <div class="invalid-feedback">
                                Error!
                            </div>
                            <input type="hidden" id="payment_exchange">
                        </div>
                    </div>
                    <div class="col-3">
                        <label for="ship_line" class="form-label">Exchange Rate <span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <input type="text" class="form-control" onchange="ExchangeRate()" id="exchange" aria-describedby="inputGroupPrepend" required="" name="exchange">
                            <div class="invalid-feedback">
                                Error!
                            </div>
                        </div>
                    </div>

                </div>

                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label for="ship_line" class="form-label">Receiving Account<span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <select  class="form-control form-select" id="receiving_account" disabled aria-describedby="inputGroupPrepend" required="" name="r_account">
                                <option value="{{ $debit->_customer->name }}" readonly selected>{{ $debit->_customer->name }} - [{{ $debit->_customer->type }}]</option>


                            </select>

                            <div class="invalid-feedback">
                                Error!
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <label for="ship_line" class="form-label">Payment Account<span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <select class="form-select" onchange="setAccount(this.value)" id="payment_account" aria-describedby="inputGroupPrepend" required="" name="p_account">

                                <option value="{{ $credit->_customer->name }}" readonly selected>{{ $credit->_customer->name }} - [{{ $credit->_customer->type }}]</option>


                                @foreach ($customers as $customer)

                                    <option value="{{ $customer->id }}">{{ $customer->name }} - [{{$customer->type}}]</option>

                                @endforeach
                            </select>

                            <div class="invalid-feedback">
                                Error!
                            </div>
                        </div>
                    </div>

                </div>


                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label for="ship_line" class="form-label">Receiving Amount<span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <input type="text" id="r_amount" value="{{ $debit->debit }}" class="form-control" readonly aria-describedby="inputGroupPrepend" required="" name="r_amount">

                            <div class="invalid-feedback">
                                Error!
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <label for="ship_line" class="form-label">Payment Amount<span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                            <input type="text" onchange="exchange(this.value)" value="{{ $credit->credit }}" id="payment_amount" class="form-control" aria-describedby="inputGroupPrepend" required="" name="p_amount">

                            <div class="invalid-feedback">
                                Error!
                            </div>

                            <div class="invalid-feedback">
                                Error!
                            </div>
                        </div>
                    </div>

                </div>


                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label for="ship_line" class="form-label">Receiving Details<span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                        <textarea row="3" class="form-control" aria-describedby="inputGroupPrepend" required="" name="r_details">
                            {!! $debit->description  !!}
                        </textarea>
                            <div class="invalid-feedback">
                                Error!
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <label for="ship_line" class="form-label">Payment Details<span class="text-danger">*</span></label>
                        <div class="input-group has-validation">
                        <textarea row="3" class="form-control" aria-describedby="inputGroupPrepend" required="" name="p_details">
                        {!! $credit->description !!}
                        </textarea>
                            <div class="invalid-feedback">
                                Error!
                            </div>
                        </div>
                    </div>

                </div>
                <button type="submit" class="btn btn-primary pull-right" id="save-container-btn">Update</button>
                <button type="button" class="btn btn-secondary pull-right" onclick="goBack()">Close</button>
            </div>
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
@endsection