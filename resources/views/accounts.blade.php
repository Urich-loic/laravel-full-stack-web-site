<x-layouts.app :title="__('Accounts')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <h1>Users</h1>
       <div class="container">
        <div class="row">
            <table class="table">
                <thead>
                    <tr>
                    <th scope="col">SL No</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Created at</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ( $users as $user )
                    <tr>
                    <th scope="row">{{$user->id}}</th>
                    <td>{{$user->name}}</td>
                    <td>{{$user->email}}</td>
                    <td>{{Carbon\Carbon::parse($user->created_at)->diffForHumans()}}</td>
                    </tr>
                    @endforeach
                </tbody>
                </table>
        </div>
       </div>
    </div>
</x-layouts.app>
