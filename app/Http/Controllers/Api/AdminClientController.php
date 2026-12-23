<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminClient\CreateClientRequest;
use App\Http\Requests\AdminClient\UpdateClientRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminClientController extends Controller
{
    //

    public function index()
   {
    abort_unless(auth()->user()?->role === 'admin', 403);
    return User::where('role','client')->paginate(6);
   }

   public function store(CreateClientRequest $request)
    {

        $client = User::create([
            'fname'=>$request->fname,
            'lname'=>$request->lname,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'password'=>Hash::make($request->password),
            'role'=>'client'
        ]);

        return response()->json([
            'message'=>'تم إنشاء العميل بنجاح',
            'client'=>$client
        ],201);

    }

    public function show($id)
    {
       abort_unless(auth()->user()?->role === 'admin', 403);
       return User::where('role','client')->findOrFail($id);
    }


    public function update(UpdateClientRequest $request,$id)
    {
        abort_unless(auth()->user()?->role === 'admin', 403);
        $client = User::where('role','client')->findOrFail($id);

        $data = $request->validated(); unset($data['password_confirmation'], $data['role']); if (isset($data['password'])) $data['password'] = Hash::make($data['password']); $client->update($data);

        return response()->json([
            'message'=>'تم تحديث العميل بنجاح',
            'client'=>$client
        ],200);

    }

    public function destroy($id)
    {
        abort_unless(auth()->user()?->role === 'admin', 403);
        $client = User::where('role','client')->findOrFail($id);

        $client->delete();

        return response()->json([
            'message'=>'تم حذف العميل بنجاح'
        ],200);
    }
}