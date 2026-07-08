<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Membership;

class MembershipController extends Controller
{
    public function index(){
        $memberships = Membership::all();
        return response()->json($memberships);
    }

    public function store(Request $request){
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|integer',
        ]);

        $membership = Membership::create($validated);
        return response()->json([
            'message' => 'success retrieved Membership',
            'data' => $membership,
        ],201);
    }

    public function update(Request $request, $id){   
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|integer',
        ]);

        $membership = Membership::where('id',$id)->update($validated);

        return response()->json([
            'message' => 'success updated Membership',
            'data' => $validated,
        ],201);
    }

    public function destroy($id){
        $membership = Membership::destroy($id);
        return response()->json([
            'message' => 'success deleted membership'
        ],200);
    }
}
