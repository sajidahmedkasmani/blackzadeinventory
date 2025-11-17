@extends('admin.master')
@section('page-title')
    Customer Wise Credit PDF
@endsection
@section('admin')

<div class="page-content">
<div class="container-fluid">

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Customer Credit Wise Report</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);"></a></li>
                        <li class="breadcrumb-item active">Customer Credit Wise Report</li>
                    </ol>
                </div>

            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <div class="row">
                        <div class="col-12">
                            <div class="invoice-title">
                                <h3>
                                    <!-- <img src="{{ asset('backend/assets/images/logo-sm.png') }}" alt="logo" height="24"/> -->
                                     <img src="{{ asset('logo/bz2.png') }}" alt="logo-light" height="125">
                                </h3>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-6 mt-4">
                                    <address>
                                        <strong>BlackZade Shopping Mall:</strong><br>
                                        Shop # 15, Tariq Road<br>
                                        support@blackzadeshopping.com
                                    </address>
                                </div>
                            </div>
                        </div>
                    </div>

                     <div class="row">
                        <div class="col-12">
                            <div>
                                <div class="p-2">
                                </div>
                                <div class="">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                            <tr>
                                                <td><strong>Sl</strong></td>
                                                <td class="text-center"><strong>Customer Name</strong></td>
                                                <td class="text-center"><strong>Invoice No</strong></td>
                                                <td class="text-center"><strong>Date</strong></td>
                                                <td class="text-center"><strong>Due Amount</strong></td>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <!-- foreach ($order->lineItems as $line) or some such thing here -->
                                            @php
                                                $total_sum = '0';
                                            @endphp
                                            @foreach ($allData as $key => $item)
                                            <tr>
                                                <td class="text-center"> {{ $key+1}} </td>
                                                <td class="text-center"> {{ $item->customer->name }} </td> 
                                                <td class="text-center"> #{{ $item->invoice->invoice_no }} </td> 
                                                <td class="text-center"> {{ date('d-m-Y', strtotime($item->invoice->date)) }} </td> 
                                                <td class="text-center"> ${{ $item->due_amount }} </td>
                                            </tr>
                                            @php
                                                $total_sum += $item->due_amount;
                                            @endphp
                                            @endforeach
                                            <tr>
                                                <td class="no-line"></td>
                                                <td class="no-line"></td>
                                                <td class="no-line"></td>
                                                <td class="no-line text-center">
                                                    <strong>Grand Due Amount</strong></td>
                                                <td class="no-line text-end"><h4 class="m-0">${{ $total_sum }}</h4></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    @php
                                        $date = new DateTime('now', new DateTimeZone('Asia/Karachi'));
                                    @endphp
                                    <i>Printing Time : {{ $date->format('F j, Y, g:i a') }}</i>

                                    <div class="d-print-none mt-3">
                                        <div class="float-end">
                                            <a href="javascript:window.print()" class="btn btn-success waves-effect waves-light"><i class="fa fa-print"></i></a>
                                            <a href="#" class="btn btn-primary waves-effect waves-light ms-2">Download</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div> <!-- end row -->

                </div>
            </div>
        </div> <!-- end col -->
    </div> <!-- end row -->

</div> <!-- container-fluid -->
</div>

@endsection