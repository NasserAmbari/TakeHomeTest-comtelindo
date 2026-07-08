<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(){
        $members = Member::all();
        return response()->json($members);
    }

    public function store(Request $request){
        $validated = $request->validate([
            'name'               => 'required|string|max:255',
            'phone'              => 'required|string',
            'address'            => 'required|string',
            'join_date'          => 'required',
            'status'             => 'required',
            'expired_membership' => 'required',
            'membership_id'      => 'required|integer',
        ]);

        $members = Member::create($validated);
        return response()->json([
            'message' => 'success retrieved Membership',
            'data' => $members,
        ],201);
    }

    public function update(Request $request, $id){   
        $validated = $request->validate([
            'name'               => 'required|string|max:255',
            'phone'              => 'required|string',
            'address'            => 'required|string',
            'join_date'          => 'required',
            'status'             => 'required',
            'expired_membership' => 'required',
            'membership_id'      => 'required|integer',
        ]);

        $members = Member::where('id',$id)->update($validated);

        return response()->json([
            'message' => 'success updated member',
            'data' => $validated,
        ],201);
    }

    public function destroy($id){
        $members = Member::destroy($id);
        return response()->json([
            'message' => 'success deleted member'
        ],200);
    }
}
