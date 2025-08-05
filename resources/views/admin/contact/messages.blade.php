@extends('admin.admin_master')
@section('admin')

<div class="row">
<h1>Client messages</h1>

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
        <th scope="col">Name</th>
        <th scope="2">Email</th>
        <th scope="col">Subject</th>
        <th scope="col">Message</th>
        <th scope="col">Created at</th>
        <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ( $messages as $message )
        <tr>
        <td>{{$message->name}}</td>
        <td>{{$message->email}}</td>
        <td>{{$message->subject}}</td>
        <td>{{$message->message}}</td>
        <td>{{Carbon\Carbon::parse($message->created_at)->diffForHumans()}}</td>
        <td class="row">
            <div class="col">
                <form action="{{url('/admin/messages/delete/'.$message->id)}}" method="POST">
                @method('DELETE')
                @csrf
            <button type="submit" class="btn btn-danger">Delete</button>
            </form>
            </div>
        </td>
        </tr>
        @endforeach
    </tbody>
    </table>
    {{$messages->links()}}
</div>




</div>


@endsection




