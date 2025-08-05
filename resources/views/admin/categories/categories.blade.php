<x-layouts.app :title="__('Accounts')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
         <h1>Categories</h1>
       <div class="container">
        <div class="row">
            <div class="col-8">
                <div class="card">

                    @if(session('message'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('message') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    <div class="card-header">
                        Categories
                    </div>
                </div>
                <table class="table">
                <thead>
                    <tr>
                    <th scope="col">SL No</th>
                    <th scope="col">Name</th>
                    <th scope="col">User id</th>
                    <th scope="col">Created at</th>
                    <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $i =1;
                    // dd($categories);
                    @endphp

                    @foreach ( $categories as $category )
                    <tr>
                    <th scope="row">{{$categories->firstItem()+$loop->index}}</th>
                    <td>{{$category->category_name}}</td>
                    <td>{{$category->user->name}}</td>
                    <td>{{Carbon\Carbon::parse($category->created_at)->diffForHumans()}}</td>
                    <td class="row">
                        <div class="col">
                            <a href='{{url("/category/edit")."/".$category->id}}' class="btn btn-info">Edit</a>
                        </div>
                        <div class="col">
                            <form action="{{url('/softdelete/delete/'.$category->id)}}" method="POST">
                            @method('DELETE')
                            @csrf
                        <button type="submit" class="btn btn-danger">delete</button>
                        </form>
                        </div>

                    </td>
                    </tr>
                    @endforeach
                </tbody>
                </table>
                {{$categories->links()}}
            </div>
            <div class="col-4">
                <div class="card">
                    <div class="card-header">
                        Add Category
                    </div>
                    <form class="p-3" action="{{route('store')}}" method="POST">
                        @csrf
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Category name</label>
                        <input type="text" class="form-control" name="category_name" id="exampleInputEmail1" aria-describedby="emailHelp">
                        @error('category_name')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Add category</button>
                    </form>
                </div>
            </div>
        </div>
        <br>
         <div class="row">
            <div class="col-8">
                <div class="card">
                    @if(session('restore_message'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('restore_message') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    <div class="card-header">
                        Trashed Categories <i class="bi bi-trash3"></i>
                    </div>
                </div>
                <table class="table">
                <thead>
                    <tr>
                    <th scope="col">SL No</th>
                    <th scope="col">Name</th>
                    <th scope="col">User id</th>
                    <th scope="col">Deleted at</th>
                    <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $i =1;
                    // dd($categories);
                    @endphp

                    @foreach ( $trashedCategories as $category )
                    <tr>
                    <th scope="row">{{$trashedCategories->firstItem()+$loop->index}}</th>
                    <td>{{$category->category_name}}</td>
                    <td>{{$category->user->name}}</td>
                    <td>{{Carbon\Carbon::parse($category->deleted_at)->diffForHumans()}}</td>
                    <td class="d-flex gap-2 align-middle justify-center">
                        <a href='{{url("/category/restore")."/".$category->id}}' class="btn btn-info">Put back</a>
                         <form class="p-3" action="{{url('/p-delete/category/'.$category->id)}}" method="POST">
                            @method('DELETE')
                            @csrf
                        <button type="submit" class="btn btn-danger">delete</button>
                        </form>
                    </td>
                    </tr>
                    @endforeach
                </tbody>
                </table>
                {{$trashedCategories->links()}}
            </div>

        </div>
       </div>
    </div>
</x-layouts.app>
