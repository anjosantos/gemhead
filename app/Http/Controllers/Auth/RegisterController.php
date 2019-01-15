<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use App\Jobs\SendVerificationEmail;
use App\User;
use App\Location;
use App\Log;
use Auth;
use Config;
use DB;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Show the application registration form.
     *
     * @return \Illuminate\Http\Response
     */
    public function showRegistrationForm()
    {
        $country = Config::get('constants.default.COUNTRY');
        $alllocations = Location::where('country', '=', $country)->
            orderBy('province', 'ASC')->
            orderBy('city', 'ASC')->
            get();
        $provincesManila = DB::table('locations')
                        ->groupBy('province')
                        ->where([['country', '=', $country],['province', '=', 'Metro Manila']])
                        ->orderBy('province', 'ASC')
                        ->pluck('province');
        $provincesOutsideManila = DB::table('locations')
                        ->groupBy('province')
                        ->where([['country', '=', $country],['province', '<>', 'Metro Manila']])
                        ->orderBy('province', 'ASC')
                        ->pluck('province');

        $alllocationsHtml = view('app.listing.ajax.locationselect')
            ->with('provincesManila', $provincesManila)
            ->with('provincesOutsideManila', $provincesOutsideManila)
            ->with('locations', $alllocations)
            ->render();

        return view('auth.register')
            ->with('alllocationsHtml', $alllocationsHtml)  
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'));
    }

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/listing/all';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\User
     */
    protected function create(array $data)
    {

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'number' => $data['number'],
            'password' => Hash::make($data['password']),
            'email_token' => base64_encode($data['email']),
            'updateemail' => '',
            'isadmin' => false,
        ]);

        $cities = $data['cities'];
        foreach ($cities as $city) {
            $user->locations()->attach($city);
        }

        //Logs
        $log = new Log;
        $log->user_id = $user->id;
        $log->table = Config::get('constants.table.USER');
        $log->action = Config::get('constants.action.REGISTER');
        $log->description = 'User Register - '.$user.' with locations:['.implode(",",$cities).']';
        $log->save();

        return $user;
    }

     /**
     * Handle a registration request for the application.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function register(Request $request)
    {
        $this->validator($request->all())->validate();
        event(new Registered($user = $this->create($request->all())));

        dispatch(new SendVerificationEmail($user));

        return view('app.email.verification')
            ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
            ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
            ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'));
    }

    /**
     * Handle a registration request for the application.
     *
     * @param $token
     * @return \Illuminate\Http\Response
     */
    public function verify($token)
    {
        $user = User::where('email_token', $token)->first();
        $user->verified = 1;

        //Logs
        $log = new Log;
        $log->user_id = $user->id;
        $log->table = Config::get('constants.table.USER');
        $log->action = Config::get('constants.action.VERIFY');
        $log->description = 'User Verified - '.$user;
        $log->save();

        if($user->save()){
            return view('app.email.emailconfirm', ['user' => $user])
                ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
                ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
                ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'));
        }
    }
    /**
     * Handle a registration request for the application.
     *
     * @param $token
     * @return \Illuminate\Http\Response
     */
    public function updateemail($token)
    {
        Auth::logout();
        $user = User::where('email_token', $token)->first();
        $user_old = clone $user;
        $user->email = $user->updateemail;
        $user->updateemail = '';

         //Logs
         $log = new Log;
         $log->user_id = $user->id;
         $log->table = Config::get('constants.table.USER');
         $log->action = Config::get('constants.action.UPDATE');
         $log->description = 'Update Email confirmed - FROM:'.$user_old->email." TO:".$user->email;
         $log->save();

        if($user->save()){
            return view('app.email.updateemailconfirm', ['user' => $user])
                ->with('seoprimary', Config::get('constants.seo.DEFAULT.PRIMARY'))  
                ->with('seoopengraph', Config::get('constants.seo.DEFAULT.OG'))  
                ->with('seotwitter', Config::get('constants.seo.DEFAULT.TWITTER'));
        }
    }
}
