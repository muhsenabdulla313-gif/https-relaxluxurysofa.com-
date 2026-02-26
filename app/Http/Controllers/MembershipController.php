<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Membership;
class MembershipController extends Controller
{
    public function store(Request $request)
{
    $data = $request->validate([
        'full_name' => 'required|string|max:191',
        'phone' => 'required|string|max:30',
        'email' => 'nullable|email|max:191',
        'address' => 'nullable|string|max:300',
        'message' => 'nullable|string|max:2000',
    ]);

    Membership::create($data);

    return back()->with('success','Thankyou ,Your Response  has been submitted');
}
}
