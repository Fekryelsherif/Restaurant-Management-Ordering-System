<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminClient\CreateClientRequest;
use App\Http\Requests\AdminClient\UpdateClientRequest;
use App\Models\User;

class AdminClientController extends Controller
{
    //

    public function index()
   {
    return User::where('role','client')->paginate(6);
   }

   public function store(CreateClientRequest $request)
    {

        $client = User::create([
            'fname'=>$request->fname,
            'lname'=>$request->lname,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'password'=>bcrypt($request->password),
            'role'=>'client'
        ]);

        return response()->json([
            'message'=>'تم إنشاء العميل بنجاح',
            'client'=>$client
        ],201);

    }

    public function show($id)
    {
       return User::where('role','client')->findOrFail($id);
    }


    public function update(UpdateClientRequest $request,$id)
    {
        $client = User::where('role','client')->findOrFail($id);

        $client->update($request->validated());

        return response()->json([
            'message'=>'تم تحديث العميل بنجاح',
            'client'=>$client
        ],200);

    }

    public function destroy($id)
    {
        $client = User::where('role','client')->findOrFail($id);

        $client->delete();

        return response()->json([
            'message'=>'تم حذف العميل بنجاح'
        ],200);
    }
}