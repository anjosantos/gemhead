<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password', 'email_token', 'updateemail', 'isadmin', 'number'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    public function getInitialsAttribute(){
        $fullname = $this->name;
        $names = explode(" ", $fullname);
        $first = $names[0];
        $last = end($names);

        return strtoupper(substr($first, 0, 1).substr($last, 0, 1));
    }

    public function getFInitialsAttribute(){
        $fullname = $this->name;
        $names = explode(" ", $fullname);
        $first = $names[0];

        return strtoupper(substr($first, 0, 1));
    }

    public function getLInitialsAttribute(){
        $fullname = $this->name;
        $names = explode(" ", $fullname);
        $last = end($names);

        return strtoupper(substr($last, 0, 1));
    }

    public function locations(){
        return $this->belongsToMany('App\Location');
    }
}
