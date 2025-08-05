@extends('admin.admin_master')
@section('admin')

<div class="row">
<div class="col-10">
<h1>Slides</h1>
</div>
<div class="col-2">
        <a href="/create" class="btn btn-primary">Add Slide</a>
</div>
</div>
<br>
<div class="row">
<div class="col-12">
    <div class="card">

        {{-- @if(session('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('message') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif --}}

    </div>
    <table class="table">
    <thead>
        <tr>
        <th scope="col">SL No</th>
        <th scope="col">Title</th>
        <th scope="2">Description</th>
        <th scope="col">Brand image</th>
        <th scope="col">Created at</th>
        <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
        @php
        $i =1;
        // dd($categories);
        @endphp

        @foreach ( $slider as $slide )
        <tr>
        <td scope="row">{{$slider->firstItem()+$loop->index}}</td>
        <td>{{$slide->title}}</td>
        <td>{{$slide->description}}</td>
        <td><img src="{{asset($slide->image)}}" alt="" srcset="" width="60"></td>
        <td>{{Carbon\Carbon::parse($slide->created_at)->diffForHumans()}}</td>
        <td class="row">
            <div class="col">
                <a href='{{url("/slider/edit"."/".$slide->id)}}' class="btn btn-info">Edit</a>
            </div>
            <div class="col">
            <form action="{{url('/slider/delete'.'/'.$slide->id)}}" method="POST">
                @method('DELETE')
                @csrf
            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure ?')">delete <span><i class="bi bi-trash3"></i></span></button>
            </form>
            </div>
        </td>
        </tr>
        @endforeach
    </tbody>
    </table>
    {{$slider->links()}}
</div>

{{-- <div class="col-4">
    <div class="card">
        <div class="card-header">
            Add Slide
        </div>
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
         <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Brand name</label>
            <input type="file" class="form-control" name="image" id="exampleInputEmail1" aria-describedby="emailHelp">
            @error('image')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Add Slide</button>
        </form>
    </div>
</div> --}}


</div>


@endsection




