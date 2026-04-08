<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminDriver\CreateDriverRequest;
use App\Http\Requests\AdminDriver\UpdateDriverRequest;
use App\Models\Driver;
use App\Models\Order;

class AdminDriverController extends Controller
{
    //

    public function index()
   {
       $this->authorize('get',Order::class);
        
        $drivers= Driver::paginate(6);
       
        return response()->json([
            'message'=>'قائمة السائقين',
            'drivers'=>$drivers
        ],200);
   }

   public function gettAllAvailableDrivers()
   {
        $this->authorize('get',Order::class);

        $drivers=Driver::where('is_available', true)->paginate(6);
        
        return response()->json([
            'message' => 'تم استرجاع السائقين المتاحين بنجاح',
            'drivers' => $drivers
        ], 200);
        
   }

   public function store(CreateDriverRequest $request)
    {

        $driver = Driver::create([
            'fname'=>$request->fname,
            'lname'=>$request->lname,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'password'=>bcrypt($request->password),
            'is_available'=>true,
            'role'=>'driver'
        ]);

        return response()->json([
            'message'=>'تم إنشاء السائق بنجاح',
            'driver'=>$driver
        ],201);

    }

    public function show($id)
    {
       $driver = Driver::findOrFail($id);
         return response()->json([
              'message'=>'تفاصيل السائق',
              'driver'=>$driver
         ],200);
    }


    public function update(UpdateDriverRequest $request,$id)
    {
        $driver = Driver::findOrFail($id);

        $driver->update($request->validated());

        return response()->json([
            'message'=>'تم تحديث السائق بنجاح',
            'driver'=>$driver
        ],200);

    }

    public function destroy($id)
    {
        $driver = Driver::findOrFail($id);

        $driver->delete();

        return response()->json([
            'message'=>'تم حذف السائق بنجاح',
        ],200);
    }
}