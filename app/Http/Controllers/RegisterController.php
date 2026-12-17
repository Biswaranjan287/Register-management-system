<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\District;
use App\Models\Register;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{

    /* registration page */
    public function index()
    {
        $countries = Country::all();
        return view('index', compact('countries'));
    }

    /* country */
    public function country()
    {
        $countries = Country::all();
        return view('country', compact('countries'));
    }
    public function getCountries()
    {
        $countries = Country::all();

        return response()->json($countries);
    }
    public function storeCountry(Request $request)
    {
        Country::create([
            'country_name' => $request->country_name
        ]);
        return redirect()->back()->with('success', 'Country added successfully');
    }

    /* state */
    public function state()
    {
        $countries = Country::all();

        return view('state', compact('countries'));
    }
    public function storeState(Request $request)
    {
        State::create([
            'country_id' => $request->country_id,
            'state_name' => $request->state_name
        ]);
        return redirect()->back()->with('success', 'State added successfully');
    }

    /* district */
    public function district()
    {
        $countries = Country::all();

        return view('district', compact('countries'));
    }
    public function getStates($country_id)
    {
        $states = State::where('country_id', $country_id)->get();

        return response()->json($states);
    }
    public function getDistricts($state_id)
    {
        $districts = District::where('state_id', $state_id)->get();

        return response()->json($districts);
    }
    public function storeDistrict(Request $request)
    {
        District::create([
            'state_id' => $request->state_id,
            'district_name' => $request->district_name
        ]);
        return redirect()->back()->with('success', 'District added successfully');
    }

    // validation
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'phone' => 'required|digits:10',
            'email' => 'required|email',
            'password' => 'required|min:8',
            'c_password' => 'required|same:password',
            'country_id' => 'required',
            'state_id' => 'required',
            'district_id' => 'required',
            'address' => 'required'
        ]);

        Register::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'country_id' => $request->country_id,
            'state_id' => $request->state_id,
            'district_id' => $request->district_id,
            'address' => $request->address,
        ]);

        return redirect()->back()->with('success', 'Registration successfull');
    }

    public function showUsers()
    {
        $users = Register::with(['country', 'state', 'district'])->get();

        return view('viewRegisters', compact('users'));
    }
}
