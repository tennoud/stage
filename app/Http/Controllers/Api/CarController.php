<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Car;

class CarController extends Controller
{
    // 📌 GET all cars
    public function index()
    {
        $cars = Car::with('user')->get();

        return response()->json($cars);
    }

    // 📌 GET one car
    public function show($id)
    {
        $car = Car::with('user')->find($id);

        if (!$car) {
            return response()->json([
                'message' => 'Car not found'
            ], 404);
        }

        return response()->json($car);
    }

    // 📌 CREATE car
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'model' => 'required',
            'couleur' => 'required',
            'nom' => 'required',
            'prix' => 'required|numeric',
        ]);

        $car = Car::create([
            'user_id' => $request->user_id,
            'model' => $request->model,
            'couleur' => $request->couleur,
            'nom' => $request->nom,
            'prix' => $request->prix,
            'ligne_images' => $request->ligne_images,
            'ligne_videos' => $request->ligne_videos,
            'douane' => $request->douane ?? false,
        ]);

        return response()->json([
            'message' => 'Car created successfully',
            'car' => $car
        ]);
    }

    // 📌 UPDATE car
    public function update(Request $request, $id)
    {
        $car = Car::find($id);

        if (!$car) {
            return response()->json([
                'message' => 'Car not found'
            ], 404);
        }

        $car->update($request->all());

        return response()->json([
            'message' => 'Car updated successfully',
            'car' => $car
        ]);
    }

    // 📌 DELETE car
    public function destroy($id)
    {
        $car = Car::find($id);

        if (!$car) {
            return response()->json([
                'message' => 'Car not found'
            ], 404);
        }

        $car->delete();

        return response()->json([
            'message' => 'Car deleted successfully'
        ]);
    }
}