@section('print_logo')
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
@endsection