 @extends('admin.admin_master')
@section('admin')

<div class="card card-default">
<div class="card-header card-header-border-bottom">
    <h2>User profile</h2>
</div>
<div class="card-body">

    @if(session('message'))
        <div class="alert alert-success mt-2">{{ session('message') }}</div>
        @endif

    <form class="p-3" action="{{route('updateProfileInformation')}}" method="POST" enctype="multipart/form-data">
        @csrf
    {{-- <div class="form-group">
        <label for="exampleInputEmail1" class="form-label">Profile image</label>
        <input type="file" class="form-control-fil" name="image" id="exampleInputEmail1" aria-describedby="emailHelp">
        @error('image')
        <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror
    </div> --}}

    <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">Name</label>
        <input type="text" class="form-control" name="name" id="exampleInputEmail1" aria-describedby="emailHelp" value="{{$user->name}}">
        @error('name')
        <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror
    </div>

        <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">Email</label>
        <input type="email" class="form-control" name="email" id="exampleInputEmail1" aria-describedby="emailHelp" value="{{$user->email}}">
        @error('email')
        <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Update profile</button>
    </form>

</div>
</div>


@endsection
