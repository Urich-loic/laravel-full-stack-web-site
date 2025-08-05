<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register()
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered(($user = User::create($validated))));

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}; ?>



                  <form  class="flex flex-col gap-6" wire:submit="register" method="post">
                    @csrf
                     <h4 class="text-dark mb-5">Sign Up</h4>
                    <div class="row">
                      <div class="form-group col-md-12 mb-4">
                        <input  class="form-control input-lg"
                         wire:model="name"
                        :label="__('Name')"
                        type="text"
                        required
                        autofocus
                        autocomplete="name"
                        placeholder="'Full name'"
                        >
                      </div>
                      <div class="form-group col-md-12 mb-4">
                        <input type="email" class="form-control input-lg"
                        wire:model="email"
                        :label="__('Email address')"
                        type="email"
                        required
                        autocomplete="email"
                        placeholder="email@example.com"
                        >
                      </div>
                      <div class="form-group col-md-12 ">
                        <input type="password" class="form-control input-lg"
                        id="password"
                        wire:model="password"
                        :label="__('Password')"
                        type="password"
                        required
                        autocomplete="new-password"
                        placeholder="'Password'"
                        viewable
                        >
                      </div>
                      <div class="form-group col-md-12 ">
                        <input
                        type="password"
                        class="form-control input-lg"
                        id="cpassword"
                        wire:model="password_confirmation"
                        :label="__('Confirm password')"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        :placeholder="__('Confirm password')"
                        viewable
                        placeholder="Confirm Password">
                      </div>
                      <div class="col-md-12">
                        <div class="d-inline-block mr-3">
                          <label class="control control-checkbox">
                            <input type="checkbox" />
                            <div class="control-indicator"></div>
                            I Agree the terms and conditions
                          </label>

                        </div>
                        <button type="submit" class="btn btn-lg btn-primary btn-block mb-4">Sign Up</button>
                        <p>Already have an account?
                          <a class="text-blue" href="{{route('login')}}">Sign in</a>
                        </p>
                      </div>
                    </div>
                  </form>
