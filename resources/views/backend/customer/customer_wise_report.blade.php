@extends('admin.master')
@section('page-title')
    Customer Wise Report
@endsection
@section('admin')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>


<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Customer Wise Report</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->                 
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <strong>Customer Wise Credit Report</strong>
                                <input type="radio" name="customer_wise_report" value="credit_wise" class="search_value">
                                &nbsp; &nbsp;
                                <strong>Customer Wise Paid Report</strong>
                                <input type="radio" name="customer_wise_report" value="paid_wise" class="search_value">
                            </div>
                        </div>
                        <!-- Customer Credit Wise -->
                        <div class="show_credit" style="display:none">
                            <form method="GET" action="{{ route('customer.wise.credit.report') }}" id="myForm" target="_blank">
                                <div class="row">
                                    <div class="col-sm-8 form-group">
                                        <label>Customer Name</label>
                                        <select name="customer_id" class="form-select select2" aria-label="Default select example">
                                            <option value="">Select Customer</option>
                                            @foreach($customers as $customer)
                                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-sm-4" style="padding-top: 28px;">
                                        <button type="submit" class="btn btn-primary">Search</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!-- Customer Credit Wise -->

                        <!-- Customer Paid Wise -->
                        <div class="show_paid" style="display:none">
                            <form method="GET" action="{{ route('customer.wise.paid.report') }}" id="myForm" target="_blank">
                                <div class="row">
                                    <div class="col-sm-8 form-group">
                                        <label>Customer Name</label>
                                        <select name="customer_id" class="form-select select2" aria-label="Default select example">
                                            <option value="">Select Customer</option>
                                            @foreach($customers as $customer)
                                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-sm-4" style="padding-top: 28px;">
                                        <button type="submit" class="btn btn-primary">Search</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!-- Customer Paid Wise -->
                
    
                    </div>
                </div>
            </div> <!-- end col -->
        </div> <!-- end row --> 

    </div> <!-- container-fluid -->
</div>


<script type="text/javascript">
    $(document).on('change','.search_value', function() {
        var search_value = $(this).val();
        if (search_value == 'credit_wise') {
            $('.show_credit').show();
        } else {
            $('.show_credit').hide();
        }
    });
</script>

<script type="text/javascript">
    $(document).on('change','.search_value', function() {
        var search_value = $(this).val();
        if (search_value == 'paid_wise') {
            $('.show_paid').show();
        } else {
            $('.show_paid').hide();
        }
    });
</script>

@endsection