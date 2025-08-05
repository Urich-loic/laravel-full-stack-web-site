@extends('admin.admin_master')
@section('admin')

<div class="card card-default">
    <div class="card-header card-header-border-bottom">
        <h2>Change password</h2>
    </div>
    <div class="card-body">
        <form method='POST' action="{{route('updatePass')}}">
            @csrf
            
            <div class="form-group">
                <label for="exampleFormControlPassword3">Current password</label>
                <input
                type="password"
                name="old_password"
                class="form-control"
                id="exampleFormControlPassword3"
                placeholder="password"
                >
                @error('password')
                <span class="text-danger">{{$message}}</span>
                @enderror
            </div>

             <div class="form-group">
                <label for="exampleFormControlPassword3">New password</label>
                <input
                type="password"
                name="password"
                class="form-control"
                id="exampleFormControlPassword3"
                placeholder="password"
                >
                @error('password')
                <span class="text-danger">{{$message}}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="exampleFormControlPassword3">Confirmation password</label>
                <input
                type="password"
                class="form-control"
                id="exampleFormControlPassword3"
                name="password_confirmation"
                autocomplete="new-password"
                placeholder="Confirmation password">
                @error('password_confirmation')
                <span class="text-danger">{{$message}}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary btn-default">Save</button>
        </form>
    </div>
</div>

@endsection
