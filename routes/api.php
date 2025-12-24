<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

Route::post('/login', function (Request $request) {

    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json([
            'message' => 'Credenciales incorrectas'
        ], 401);
    }

    $token = $user->createToken('api-token')->plainTextToken;

    return response()->json([
        'token' => $token
    ]);
});

Route::middleware('auth:sanctum')->get('/perfil', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:sanctum')->get('/usuarios', function () {
    return \App\Models\User::all();
});

Route::middleware('auth:sanctum')->post('/usuarios', function (Request $request) {

    $user = \App\Models\User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
    ]);

    return response()->json($user, 201);
});

Route::middleware('auth:sanctum')->put('/usuarios/{id}', function (Request $request, $id) {

    $user = \App\Models\User::findOrFail($id);

    $user->update($request->only(['name', 'email']));

    return response()->json($user);
});

Route::middleware('auth:sanctum')->delete('/usuarios/{id}', function ($id) {

    \App\Models\User::destroy($id);

    return response()->json(['message' => 'Usuario eliminado']);
});

Route::middleware('auth:sanctum')->get('/stats/dia', function () {

    return [
        'usuarios_hoy' => \App\Models\User::whereDate('created_at', now())->count()
    ];
});

Route::middleware('auth:sanctum')->get('/stats/semana', function () {

    return [
        'usuarios_semana' => \App\Models\User::where('created_at', '>=', now()->subDays(7))->count()
    ];
});

Route::middleware('auth:sanctum')->get('/stats/mes', function () {

    return [
        'usuarios_mes' => \App\Models\User::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count()
    ];
});



/*1|NGSoNakdRlmjFmuxE689QlpIBzqTd7cL6Jy0Sjv8e50561fe*/