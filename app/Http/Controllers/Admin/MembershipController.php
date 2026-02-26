<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Membership;

class MembershipController extends Controller
{
     public function index()
    {
        $memberships = Membership::latest()->paginate(20);
        return view('admin.memberships.index', compact('memberships'));
    }

    public function show(Membership $membership)
    {
        return view('admin.memberships.show', compact('membership'));
    }

    public function destroy(Membership $membership)
    {
        $membership->delete();
        return back()->with('success', 'Membership request deleted.');
    }
}
