@extends('admin.admin_master')
@section('admin')

<div class="row">
<div class="col-10">
<h1>Contact</h1>
</div>
<div class="col-2">
        <a href="{{route('create')}}" class="btn btn-primary">Add contact</a>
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
        <th scope="col">Address</th>
        <th scope="2">Email</th>
        <th scope="col">Phone</th>
        <th scope="col">Created at</th>
        <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ( $contacts as $contact )
        <tr>
        <td>{{$contact->address}}</td>
        <td>{{$contact->email}}</td>
        <td>{{$contact->phone}}</td>
        <td>{{Carbon\Carbon::parse($contact->created_at)->diffForHumans()}}</td>
        <td class="row">
            <div class="col">
                <a href='{{url("/admin/contact/edit")."/".$contact->id}}' class="btn btn-info">Edit</a>
            </div>
            <div class="col">
            <form action="{{url('/admin/contact/delete'.'/'.$contact->id)}}" method="POST">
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
    {{$contacts->links()}}
</div>




</div>


@endsection




