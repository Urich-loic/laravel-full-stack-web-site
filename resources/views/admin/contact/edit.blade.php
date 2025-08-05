@extends('admin.admin_master')
@section('admin')
        <div class="col-lg-12">
            <div class="card card-default">
                <div class="card-header card-header-border-bottom">
                    <h2>Edit contact Form Controls</h2>
                </div>
                <div class="card-body">

                     <form class="p-3" action="{{url('/admin/contact/update/'.$contact->id)}}" method="POST" enctype="multipart/form-data">
                        @method('PATCH')
                        @csrf

                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Adresse</label>
                        <input type="text" value="{{$contact->address}}" class="form-control" name="address" id="exampleInputEmail1" aria-describedby="emailHelp">
                        @error('address')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Email</label>
                        <input type="email" value="{{$contact->email}}" class="form-control" name="email" id="exampleInputEmail1" aria-describedby="emailHelp">
                        @error('email')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                     <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Phone</label>
                        <input type="text" value="{{$contact->phone}}" class="form-control" name="phone" id="exampleInputEmail1" aria-describedby="emailHelp">
                        @error('phone')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>


                    <button type="submit" class="btn btn-primary">Add contact</button>
                    </form>
                </div>
            </div>

        </div>
@endsection
