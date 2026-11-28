@extends('layouts.base')
@section('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugin/datatables/responsive.dataTables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugin/datatables/dataTables.bootstrap5.min.css') }}">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    <style type="text/css" media="all">
        #wrapper {
            min-width: 250px;
            margin: 0px auto;
        }

        #wrapper img {
            max-width: 300px;
            width: auto;
        }

        h2,
        h3,
        p {
            margin: 5px 0;
        }

        .left {
            width: 100%;
            float: right;
            text-align: right;
            margin-bottom: 3px;
            margin-top: 3px;
        }

        .right {
            width: 100%;
            float: right;
            text-align: right;
            margin-bottom: 3px;
        }

        .table,
        .totals {
            width: 100%;
            margin: 10px 0;
        }

        .table th {
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
            padding-top: 4px;
            padding-bottom: 5px;
        }

        .table td {
            padding: 0;
        }

        .totals td {
            width: 24%;
            padding: 0;
        }

        .table td:nth-child(2) {
            overflow: hidden;
        }

        @media print {
            body {
                text-transform: uppercase;
            }

            #buttons {
                display: none;
            }

            #wrapper {
                width: 100%;
                margin: 0;
                font-size: 9pt;
            }

            #wrapper img {
                max-width: 300px;
                width: 80%;
            }

            #bkpos_wrp {
                display: none;
            }
        }
    </style>
@stop
@section('body')
    <div class="body d-flex py-lg-3 py-md-2">
        <div class="payment-xxl">
            <div class="row align-items-center">
                <div class="border-0 mb-4">
                    <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                        <h3 class="h4 mb-0">Payment Receipt</h3>
                        <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                          <button class="btn btn-primary mx-2" onclick="printDiv('wrapper')"><i class="icofont-printer"></i> Print</button>
                          <button class="btn btn-warning" onclick="history.back()"><i class="icofont-arrow-left"></i> Go Back!</button>
                        </div>
                      </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6">
            <div id="wrapper">
                <table border="0" style="border-collapse: collapse; width: 100%; height: auto; margin-top:-20px;">
                    <tr>
                        <td width="100%" align="center">
                            <center>
                                <img src="{{ asset('assets/images/' . $settings->logo) }}"
                                    style="width: 200px; height: 120px" />
                            </center>
                        </td>
                    </tr>
                    <tr>
                        <td width="100%" align="center">
                            <h2 style="padding-top: 0px; font-size: 13pt;" class="py-3"><strong>د ارګ پاور تجارتي او ترانزیتي شرکت</strong></h2>
                        </td>
                    </tr>
                    <tr>
                        <td width="100%">
                            <span class="right" style="text-align: right; font-size: 9pt important;">پته:
                                حیدري مارکیټ، دوهم پوړ، د دفتر شمېره 184، کابل افغانستان
                            </span>
                            <span class="right" style="text-align: right; font-size: 9pt important; direction:rtl;">د اړیکو
                                شمېرې:
                            </span>

                            <span class="right" style="text-align: righ; font-size: 9pt important;">
                                محمد آصف: 0093785955716
                                <br>
                                منیب الرحمن: 0093777709583
                                <br>

                            </span>
                        </td>
                    </tr>
                </table>



                <div style="clear:both;"></div>

                <table class="table table-bordered table-responsive">
                    <thead>
                        <tr>
                            <th class="text-center fw-bold py-3" style="font-size: 13pt" colspan="2">د تادیې رسید</th>
                        </tr>
                    </thead>
                    <tbody style="direction: right; text-align: right;">
                        <tr>
                            <td><strong>{{ str_pad($payment->id, 5, '0', STR_PAD_LEFT) }}</strong> </td>
                            <td> مسلسل نمبر &nbsp;&nbsp;</td>
                        </tr>
                        <tr>
                            <td><strong>{{ Carbon\Carbon::parse($payment->date)->format('d, M, Y') }}</strong> </td>
                            <td> د تادیې تاریخ &nbsp;&nbsp; </td>
                        </tr>
                        <tr>
                            <td><strong>{{ $payment->customer->customer_code }}</strong> </td>
                            <td> کوډ نمبر &nbsp;&nbsp; </td>
                        </tr>
                        <tr>
                            <td><strong>{{ $payment->customer->name }}</strong> </td>
                            <td> د مشتري نوم &nbsp;&nbsp; </td>
                        </tr>
                        <tr>
                            <td><strong>{{ $payment->customer->whatsapp }}</strong> </td>
                            <td> د مشتري شمېره &nbsp;&nbsp; </td>
                        </tr>

                        <tr>
                            <td><strong>${{ $payment->amount }}</strong> </td>
                            <td> مقدار &nbsp;&nbsp; </td>
                        </tr>
                        <tr>
                            <td><strong>{{ $payment->description }}</strong> </td>
                            <td> تفصیل &nbsp;&nbsp; </td>
                        </tr>

                    </tbody>
                </table>

                <div style="border-top:1px solid #000; padding-top:10px; text-align:center;">
                    <tr>
                        <td style="font-size: 5pt important;">
                            مهر او لاسلیک&nbsp;&nbsp;
                        </td>
                        <br><br><br><br>
                    </tr>

                    <br>
                    <span>{{ date('Y-m-d h:i:s A') }}</span>
                </div>
                <div style="border-top:1px solid #000; padding-top:10px; text-align:center;">
                    <tr>
                        <td style="font-size: 5pt important; direction:rtl; float: rtl;">
                            نوټ: پورتنی رسید د مهر او لاسلیک پرته د منلو وړ نه دی&nbsp;&nbsp;
                        </td>
                    </tr>

                </div>

            </div>
        </div>
    </div>
    <script>
        function printDiv(divId) {
          var printContents = document.querySelector(`#${divId}`).innerHTML;
          var originalContents = document.body.innerHTML;
          document.body.innerHTML = printContents;
          window.print();
          document.body.innerHTML = originalContents;
        }
      </script>
@endsection
