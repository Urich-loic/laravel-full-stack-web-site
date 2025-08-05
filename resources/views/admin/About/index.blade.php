@extends('admin.admin_master')
@section('admin')

<div class="row">
<div class="col-10">
<h1>About</h1>
</div>
<div class="col-2">
        <a href="{{route('createAbout')}}" class="btn btn-primary">Add about</a>
</div>
</div>
<br>
<div class="row">
<div class="col-12">

        @if(session('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('message') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
    <table class="table">
    <thead>
        <tr>
        <th scope="col">Title</th>
        <th scope="2">short description</th>
        <th scope="col">long description</th>
        <th scope="col">Created at</th>
        <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ( $abouts as $about )
        <tr>
        <td>{{$about->title}}</td>
        <td>{{$about->short_description}}</td>
        <td>{{$about->long_description}}</td>
        <td>{{Carbon\Carbon::parse($about->created_at)->diffForHumans()}}</td>
        <td class="row">
            <div class="col">
                <a href='{{url("/admin/about/edit")."/".$about->id}}' class="btn btn-info">Edit</a>
            </div>
            <div class="col">
            <form action="{{url('/admin/about/delete'.'/'.$about->id)}}" method="POST">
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
    {{-- {{$slider->links()}} --}}
</div>




</div>


@endsection




