
@extends('admin.admin_master')
@section('admin')
         <h1>Portfolio</h1>
        <div class="row">
            <div class="col-8">
               <div class="row flex flex-wrap pb-5">

                   @foreach ( $images as $image )
                    <div class="col-md-4 mt-3">
                   <div class="card">
                     <img src="{{asset($image->pic_name)}}" class="img-thumbnail" alt="...">
                   </div>
                   </div>
                   @endforeach

                </div>
                {{ $images->links() }}
            </div>

            <div class="col-4">
                <div class="card">
                    <div class="card-header">
                        Add Brand
                    </div>
                    <form class="p-3" action="{{route('storeImg')}}" method="POST" enctype="multipart/form-data">
                        @csrf

                     <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Multiple image</label>
                        <input type="file" class="form-control-file" name="pic_name[]" id="exampleInputEmail1" aria-describedby="emailHelp" multiple>
                        @error('brand_image')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Add image</button>
                    </form>
                </div>
            </div>


        </div>

@endsection



