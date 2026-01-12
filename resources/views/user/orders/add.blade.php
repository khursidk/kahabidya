@extends('user.usermaster')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Your Profile Data</h4>
                <form action="{{url('user/saveorder')}}" method="post" enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="user_id" value="{{Auth::user()->id}}" />
                    <input type="hidden" name="name" value="{{Auth::user()->name}}" />
                    <input type="hidden" name="email" value="{{Auth::user()->email}}" />
                    @if(empty($services))
                        <p>Not found products</p>
                    @else
                        <div class="mb-3 row">
                            <label for="example-url-input" class="col-md-2 col-form-label">Selected services</label>
                            <div class="col-md-10">
                                <input class="form-control" type="text" placeholder="Selected services"
                               id="selected-services" 
                               value="{{ $services->service_platform }} - {{ $services->service_title }}. Speed is {{ $services->speed }} " readonly>
                            </div>
                        </div>
                        <input type="hidden" name="service_id" value="{{ $services->id }}">

                        <div class="mb-3 row">
                            <label for="example-url-input" class="col-md-2 col-form-label">Link</label>
                            <div class="col-md-10">
                                <input class="form-control" type="url" placeholder="Enter URL" name="link"
                                    id="example-url-input" required>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="example-text-input" class="col-md-2 col-form-label">Phone No</label>
                            <div class="col-md-10">
                                <input class="form-control" type="text" placeholder="phone" id="example-text-input"
                                    name="phone" required>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="price" class="col-md-2 col-form-label">Price per 1000</label>
                            <div class="col-md-10">
                                <input class="form-control" type="number" value="{{ $services->price }}" name="price"
                                    id="price" readonly>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="quantity" class="col-md-2 col-form-label">Quantity</label>
                            <div class="col-md-10">
                                <input class="form-control" type="text" placeholder="Enter Quantity" name="quantity"
                                    id="quantity">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="amount" class="col-md-2 col-form-label">Amount</label>
                            <div class="col-md-10">
                                <input class="form-control" type="text" placeholder="Enter Amount" name="amount"
                                    id="amount" readonly>
                            </div>
                        </div>
                    @endif
                    <button type="submit" class="btn btn-primary">proceed</button>
                </form>
            </div>
        </div>
    </div> <!-- end col -->
</div>


<script>
        document.getElementById('quantity').addEventListener('input', function () {
            var quantity = parseFloat(this.value) || 0;
            var price = parseFloat(document.getElementById('price').value) || 0;
            
            var amount = quantity * price/1000;
           
            document.getElementById('amount').value = amount.toFixed(2);
        });
    </script>
 

@endsection
 