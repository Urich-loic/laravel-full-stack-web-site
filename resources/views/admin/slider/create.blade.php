@extends('admin.admin_master')
@section('admin')
        <div class="col-lg-12">
            <div class="card card-default">
                <div class="card-header card-header-border-bottom">
                    <h2>Basic Form Controls</h2>
                </div>
                <div class="card-body">

                      <form class="p-3" action="{{route('PostSlide')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Brand name</label>
                        <input type="text" class="form-control" name="title" id="exampleInputEmail1" aria-describedby="emailHelp">
                        @error('title')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                        <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Brand image</label>
                        <textarea type="file" class="form-control" name="description" id="exampleInputEmail1" aria-describedby="emailHelp"></textarea>
                        @error('description')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1" class="form-label">Brand name</label>
                        <input type="file" class="form-control-fil" name="image" id="exampleInputEmail1" aria-describedby="emailHelp">
                        @error('image')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Add Slide</button>
                    </form>

                </div>
            </div>

        </div>
@endsection
