@extends('admin.admin_master')
@section('admin')
        <div class="col-lg-12">
            <div class="card card-default">
                <div class="card-header card-header-border-bottom">
                    <h2>Edit About Form Controls</h2>
                </div>
                <div class="card-body">

                      <form class="p-3" action="{{url('/admin/about/update/'.$about->id)}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">About title</label>
                        <input type="text" value="{{$about->title}}" class="form-control" name="title" id="exampleInputEmail1" aria-describedby="emailHelp">
                        @error('title')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Short scription</label>
                        <input type="text" value="{{$about->short_description}}" class="form-control" name="short_description" id="exampleInputEmail1" aria-describedby="emailHelp">
                        @error('short_description')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                        <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Long description </label>
                        <textarea class="form-control" name="long_description" id="exampleInputEmail1" aria-describedby="emailHelp">
                            {{$about->long_description}}
                        </textarea>
                        @error('long_description')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Update about</button>
                    </form>

                </div>
            </div>

        </div>
@endsection
