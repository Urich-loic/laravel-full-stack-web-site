<x-layouts.app :title="__('Accounts')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
         <h1>Categories</h1>
       <div class="container">
        <div class="row">

            <div class="col-8">
                <div class="card">
                    <div class="card-header">
                        Update Category
                    </div>
                    <form class="p-3" action="{{url('/category/update/'.$category->id)}}" method="POST">
                        @method('PATCH')
                        @csrf
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Category name</label>
                        <input type="text" value="{{$category->category_name}}"  class="form-control" name="category_name" id="exampleInputEmail1" aria-describedby="emailHelp">
                        @error('category_name')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Update category</button>
                    </form>
                </div>
            </div>
        </div>
       </div>
    </div>
</x-layouts.app>
