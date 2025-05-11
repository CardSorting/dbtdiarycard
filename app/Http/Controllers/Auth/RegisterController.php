<?php

namespace App\Http\Controllers\Auth;

use App\Domain\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class RegisterController extends Controller
{
    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Show the application registration form.
     *
     * @param Request $request
     * @param string|null $role
     * @return View
     */
    public function showRegistrationForm(Request $request, string $role = null): View
    {
        // Use the role from the URL path or from query parameter
        $role = $role ?? $request->query('role', UserRole::Client->value);

        // Validate that the role is valid
        if (!in_array($role, [
            UserRole::Client->value,
            UserRole::Therapist->value,
            UserRole::OrganizationAdmin->value
        ])) {
            $role = UserRole::Client->value;
        }

        return view('auth.register', ['role' => $role]);
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param array $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'string', 'in:' . implode(',', [
                UserRole::Client->value,
                UserRole::Therapist->value,
                UserRole::OrganizationAdmin->value
            ])]
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param array $data
     * @return User
     */
    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
        ]);
    }

    /**
     * The user has been registered.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function registered(Request $request, $user)
    {
        // You could add code here to create additional records based on the user role
        // For example, if user is a client, create a Client record
        
        return redirect($this->redirectTo);
    }
}
