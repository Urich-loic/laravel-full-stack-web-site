@extends('admin.admin_master')
@section('admin')


<h1>Brands</h1>
<br>
<div class="row">
<div class="col-8">
    <div class="card">

        @if(session('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('message') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

            @if(session('update_success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('update_success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

    </div>
    <table class="table">
    <thead>
        <tr>
        <th scope="col">SL No</th>
        <th scope="col">Brand Name</th>
        <th scope="col">User Name</th>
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

        @foreach ( $brand as $bran )
        <tr>
        <td scope="row">{{$brand->firstItem()+$loop->index}}</td>
        <td>{{$bran->brand_name}}</td>
        <td>{{$bran->user->name}}</td>
        <td><img src="{{asset($bran->brand_image)}}" alt="" srcset="" width="60"></td>
        <td>{{Carbon\Carbon::parse($bran->created_at)->diffForHumans()}}</td>
        <td class="row">
            <div class="col">
                <a href='{{url("/brand/edit"."/".$bran->id)}}' class="btn btn-info">Edit</a>
            </div>
            <div class="col">
            <form action="{{url('/brand/delete'.'/'.$bran->id)}}" method="POST">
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
    {{$brand->links()}}
</div>

<div class="col-4">
    <div class="card">
        <div class="card-header">
            Add Brand
        </div>
        <form class="p-3" action="{{route('store')}}" method="POST" enctype="multipart/form-data">
            @csrf
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Brand name</label>
            <input type="text" class="form-control" name="brand_name" id="exampleInputEmail1" aria-describedby="emailHelp">
            @error('brand_name')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
            @enderror
        </div>

            <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Brand image</label>
            <input type="file" class="form-control" name="brand_image" id="exampleInputEmail1" aria-describedby="emailHelp">
            @error('brand_image')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Add brand</button>
        </form>
    </div>
</div>


</div>


@endsection




