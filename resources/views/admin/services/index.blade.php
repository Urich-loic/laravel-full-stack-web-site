@extends('admin.admin_master')
@section('admin')

<div class="row">
<div class="col-10">
<h1>Services</h1>
</div>
<div class="col-2">
        <a href="{{route('createService')}}" class="btn btn-primary">Add Serivce</a>
</div>
</div>
<br>
<div class="row">
<div class="col-12">
    <div class="card">

        @if(session('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('message') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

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

        @foreach ( $services as $service )
        <tr>
        <td scope="row">{{$services->firstItem()+$loop->index}}</td>
        <td>{{$service->title}}</td>
        <td>{{$service->description}}</td>
        <td><img src="{{asset($service->image)}}" alt="" srcset="" width="60"></td>
        <td>{{Carbon\Carbon::parse($service->created_at)->diffForHumans()}}</td>
        <td class="row">
            <div class="col">
                <a href='{{url("/admin/services/edit"."/".$service->id)}}' class="btn btn-info">Edit</a>
            </div>
            <div class="col">
            <form action="{{url('/admin/services/delete'.'/'.$service->id)}}" method="POST">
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
    {{$services->links()}}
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




