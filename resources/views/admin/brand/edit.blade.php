@extends('admin.admin_master')
@section('admin')


         <h1>Categories</h1>
        <div class="row">

            <div class="col-8">
                <div class="card">
                    <div class="card-header">
                        Update Brand
                    </div>
                     <form class="p-3" action="{{url('/brand/update'.'/'.$brand->id)}}" method="POST" enctype="multipart/form-data">
                        @method('PATCH')
                        @csrf
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Brand name</label>
                        <input type="text" value="{{$brand->brand_name}}" class="form-control" name="brand_name"  aria-describedby="emailHelp">
                        @error('brand_name')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                     <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Brand image</label>
                        <input type="file" value="{{$brand->brand_image}}" class="form-control" name="brand_image" id="exampleInputEmail1" >
                        <input type="hidden" value="{{$brand->brand_image}}" class="form-control" name="old_brand_image" id="exampleInputEmail1" >
                        @error('brand_image')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-ågroup mb-3">
                        <img src="{{asset($brand->brand_image)}}" alt="">
                    </div>
                    <button type="submit" class="btn btn-primary">Update brand</button>
                    </form>
                </div>
            </div>
        </div>

@endsection



