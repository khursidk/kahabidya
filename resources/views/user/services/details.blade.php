@extends('user.usermaster')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Service Details</h4>
                <form action="#"  >
                   
                    @if(empty($services))
                        <p>Not found products</p>
                    @else
                        <div class="mb-3 row">
                            <label for="example-url-input" class="col-md-2 col-form-label">service_platform</label>
                            <div class="col-md-10">
                                <input class="form-control" type="text" placeholder="Selected services"
                               id="selected-services" 
                               value="{{ $services->service_platform }}" readonly>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="example-url-input" class="col-md-2 col-form-label">service_title</label>
                            <div class="col-md-10">
                                <input class="form-control" type="text" placeholder="Selected services"
                               id="selected-services" 
                               value="{{ $services->service_title }}" readonly>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="example-url-input" class="col-md-2 col-form-label">service ref. link</label>
                            <div class="col-md-10">
                                <input class="form-control" type="text" placeholder="Selected services"
                               id="selected-services" 
                               value="{{ $services->ref_link }}" readonly>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="example-url-input" class="col-md-2 col-form-label">start_time</label>
                            <div class="col-md-10">
                                <input class="form-control" type="text" placeholder="Selected services"
                               id="selected-services" 
                               value="{{ $services->start_time }}" readonly>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="example-url-input" class="col-md-2 col-form-label">min_order</label>
                            <div class="col-md-10">
                                <input class="form-control" type="text" placeholder="Selected services"
                               id="selected-services" 
                               value="{{ $services->min_order }}" readonly>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="example-url-input" class="col-md-2 col-form-label">max_order</label>
                            <div class="col-md-10">
                                <input class="form-control" type="text" placeholder="Selected services"
                               id="selected-services" 
                               value="{{ $services->max_order }}" readonly>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="example-url-input" class="col-md-2 col-form-label">speed</label>
                            <div class="col-md-10">
                                <input class="form-control" type="text" placeholder="Selected services"
                               id="selected-services" 
                               value="{{ $services->speed }}" readonly>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="example-url-input" class="col-md-2 col-form-label">price</label>
                            <div class="col-md-10">
                                <input class="form-control" type="text" placeholder="Selected services"
                               id="selected-services" 
                               value="{{ $services->price }}" readonly>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="example-url-input" class="col-md-2 col-form-label">rating</label>
                            <div class="col-md-10">
                                <input class="form-control" type="text" placeholder="Selected services"
                               id="selected-services" 
                               value="{{ $services->rating }}" readonly>
                            </div>
                        </div>
                      
                         
                        <div class="mb-3 row">
                            <label for="example-url-input" class="col-md-2 col-form-label">service description</label>
                            <div class="col-md-10">
                            {!! $services->description !!}
                            </div>
                        </div>
 
                    
                    @endif
                 </form>
            </div>
        </div>
    </div> <!-- end col -->
</div>


<script>
        
    </script>
 

@endsection
 