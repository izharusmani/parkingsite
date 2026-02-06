<?php

namespace App\Http\Controllers;

use App\Membership;
use App\MembershipBuy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MembershipController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $memberships = Membership::get();
        return view('membership.index',compact('memberships'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('membership.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'membership_name' => 'bail|required|max:255',
        ]);
        $data = $request->all();
        $plan = array();
        for ($i=0; $i < count($data['month']); $i++) {
            $temp['month'] = $data['month'][$i];
            $temp['price'] = $data['price'][$i];
            array_push($plan,$temp);
        }
        $data['plan'] = json_encode($plan);
        Membership::create($data);
        return redirect('membership')->withStatus(__('membership created successfully..!!'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $membership = Membership::find($id);
        $membership->plan = json_decode($membership->plan);
        return view('membership.edit',compact('membership'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'membership_name' => 'bail|required|max:255',
        ]);
        $data = $request->all();
        $plan = array();
        for ($i=0; $i < count($data['month']); $i++) {
            $temp['month'] = $data['month'][$i];
            $temp['price'] = $data['price'][$i];
            array_push($plan,$temp);
        }
        $data['plan'] = json_encode($plan);
        Membership::find($id)->update($data);
        return redirect('membership')->withStatus(__('membership updated successfully..!!'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Membership::find($id)->delete();
        return redirect('membership')->withStatus(__('membership deleted successfully..!!'));
    }

    public function membershipHistory()
    {
        $memberships = MembershipBuy::with(['membership','Owner'])->orderBy('id','desc')->get();
        return view('membership.membership_history',compact('memberships'));
    }
}
