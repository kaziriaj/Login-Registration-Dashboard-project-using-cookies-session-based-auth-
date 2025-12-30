<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    private function readJson($file)
    {
        return json_decode(file_get_contents(storage_path("app/$file")), true);
    }

    private function writeJson($file, $data)
    {
        file_put_contents(storage_path("app/$file"), json_encode($data, JSON_PRETTY_PRINT));
    }

    // 1️⃣ Register
    public function register(Request $request)
    {
        $users = $this->readJson('users.json');

        $users[] = [
            'id' => Str::uuid(),
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ];

        $this->writeJson('users.json', $users);

        return response()->json(['message' => 'User registered']);
    }

    // 2️⃣ Read all users
    public function users()
    {
        return response()->json($this->readJson('users.json'));
    }

    // 3️⃣ Login
    public function login(Request $request)
    {
        $users = $this->readJson('users.json');

        foreach ($users as $user) {
            if ($user['email'] === $request->email &&
                password_verify($request->password, $user['password'])) {

                $token = Str::random(40);
                $sessions = $this->readJson('sessions.json');

                $sessions[] = [
                    'token' => $token,
                    'user_id' => $user['id'],
                ];

                $this->writeJson('sessions.json', $sessions);

                return response()
                    ->json(['message' => 'Login successful'])
                    ->cookie('session_token', $token, 60);
            }
        }

        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    // 4️⃣ Dashboard
    public function dashboard(Request $request)
    {
        return response()->json(['message' => 'Welcome to Dashboard']);
    }



    // private $usersFile = 'users.json';
    // private $sessionsFile = 'sessions.json';

    // // Helper function to read JSON
    // private function readJson($file) {
    //     $path = storage_path("app/$file");
    //     if (!file_exists($path)) {
    //         file_put_contents($path, json_encode([]));
    //     }
    //     $data = json_decode(file_get_contents($path), true);
    //     return $data;
    // }

    // // Helper function to write JSON
    // private function writeJson($file, $data) {
    //     file_put_contents(storage_path("app/$file"), json_encode($data, JSON_PRETTY_PRINT));
    // }

    // // Register
    // public function register(Request $request) {
    //     $request->validate([
    //         'name'=>'required',
    //         'email'=>'required|email',
    //         'password'=>'required'
    //     ]);

    //     $users = $this->readJson($this->usersFile);

    //     // Check if user exists
    //     foreach($users as $user) {
    //         if($user['email'] == $request->email){
    //             return response()->json(['status'=>'error','message'=>'User already exists']);
    //         }
    //     }

    //     $users[] = [
    //         'name' => $request->name,
    //         'email' => $request->email,
    //         'password' => Hash::make($request->password)
    //     ];

    //     $this->writeJson($this->usersFile, $users);

    //     return response()->json(['status'=>'success','message'=>'User registered successfully']);
    // }

    // // Login
    // public function login(Request $request) {
    //     $request->validate([
    //         'email'=>'required|email',
    //         'password'=>'required'
    //     ]);

    //     $users = $this->readJson($this->usersFile);
    //     $sessions = $this->readJson($this->sessionsFile);

    //     foreach($users as $user){
    //         if($user['email'] == $request->email && Hash::check($request->password, $user['password'])){
    //             // create session
    //             $token = bin2hex(random_bytes(16));
    //             $sessions[] = [
    //                 'email'=>$user['email'],
    //                 'token'=>$token
    //             ];
    //             $this->writeJson($this->sessionsFile, $sessions);

    //             return response()->json(['status'=>'success','token'=>$token]);
    //         }
    //     }

    //     return response()->json(['status'=>'error','message'=>'Invalid credentials']);
    // }

    // // Read all users
    // public function getUsers(Request $request){
    //     $users = $this->readJson($this->usersFile);
    //     // Hide passwords
    //     $users = array_map(fn($u)=>['name'=>$u['name'],'email'=>$u['email']], $users);
    //     return response()->json($users);
    // }

    // // Dashboard (Protected)
    // public function dashboard(Request $request){
    //     $token = $request->header('Authorization'); // Bearer token
    //     if(!$token) return response()->json(['status'=>'error','message'=>'Unauthorized'],401);

    //     $sessions = $this->readJson($this->sessionsFile);

    //     foreach($sessions as $session){
    //         if($session['token'] == $token){
    //             return response()->json(['status'=>'success','message'=>'Welcome to dashboard']);
    //         }
    //     }

    //     return response()->json(['status'=>'error','message'=>'Unauthorized'],401);
    // }
}
