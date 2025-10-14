<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

// use Illuminate\Support\Facades\
class UserController extends Controller
{
    public function allUsers(){
        // SELECT * from users
        User::all();
        // SELECT * from users where email = 'ahmed@mail.com'
        User::where('email', 'ahmed@mail.com')
        ->where('is_active',true)
        ->limit(10)
        ->orderBy('age')
        ->get();


        User::where('age','>',25)->first();
        User::where('age','>',25)->get();
        User::where('email', 'ahmed@mail.com')->first();

        DB::select('select * from users where active = ?  and where email = ? ', [1,'ahmed@mail.com']);
        DB::insert('insert into users (name , email) values (? , ?)',['ali' , 'ali@mail.com']);
        DB::update();
        DB::delete();

        $user = User::where('email','ahmed@mail.com')->first();
        $user = User::where('email','ahmed@mail.com')->firstOrFail();
        $users = User::where()->get('email','like','%ahmed%');
        $user_3 = User::where('id',3)->first();
        $user_3 = User::find(3); // User or null
        if($user_3){
            $user_3->name;
        }
        $user_4 = User::findOrFail(4);

        User::where('id',3)->exists();
        User::where('id',3)->doesntExist();
        // SELECT EXISTS(SELECT * FROM users WHERE is = 3)

        User::where('age','>',20)->where('age','<',40)->get();
        User::whereBetween('age',[20,40])->get();

        User::whereIn('id',[3,2,5,4,8])->get();
        User::whereNotIn('id',[3,2,5,4,8])->get();

        User::whereNull('address')->get();
        User::whereNotNull('address')->get();

        // oldest()
        // latest()
        // paginate(10)

        User::select('id','name','email')->where('email','like','%ahmed%')->get();

        User::pluck('name');


        User::where('email',"like",'%aasdsa%')->value('age');


        User::where('age','>',25)->count();
        User::avg('age');
        User::where('age',25)->sum('salary');


        $new_user = new User ;
        $new_user->name = 'ali';
        $new_user->email = 'ali@gmail.com';
        $new_user->phone = '+2012021212';
        $new_user->password = Hash::make(123456789);
        $new_user->save();

        User::create([
            'name' => 'ali',
            'email' => 'ali@gmail.com',
            'phone' => '+2012021212',
            'password' => Hash::make(123456789),
        ]);

        $user_2 = User::find(2);

        $user_2->name = 'sara';
        $user_2->email = 'sara@gmail.com';
        $user_2->save();


        $user_2->update([
            'name' => 'sara',
            'email' => 'sara@gmail.com'
        ]);

        User::updateOrCreate(
            ['email' => 'sara@gmail.com'], // attributes that he will search for in the table
            ['phone' => '+2011101100' , 'name' => 'sara']
        );
        $data['name'] = 'tets';
        dd($data['phone']);

    }
    public function testAddUser(){
        // $user = User::updateOrCreate(
        //     ['email' => 'Ali@gmail.com'],
        //     ['name' => 'Ali' , 'phone' => '+20110000002','password' => Hash::make(123456789)]
        // );
        // if($user->wasRecentlyCreated){
        //     return 'User Created';
        // }else{
        //     return 'User Updated';
        // }
        // $user = User::where('email' , 'sara@amil.com')->first();
        // $user->update([
        //     'email' => 'sara@gmail.com'
        // ]);
        $user = User::where('email' , 'Ali@gmail.com')->first();
        $user->delete();
        return 'User Delted';


        $users = User::all();

        $deleted_users = User::onlyTrashed();

        $all_users = User::withTrashed();

        $deleted_user->restore();

        $user->forceDelete();

        // 5
        $x = User::find(5);
        $y = User::withTrashed()->find(5);
        $y->restore();
    }
}

$post = Post::find(3);
$user_name = $post->user->name ; // read name on null

$user = User::fist();
$posts = $user->posts;



// php artisan make:model Post (posts)
// user_posts
// php artisan make:model UserPost -m

// php artisan make:migration create_posts_table

// php artisan make:migration add_views_count_to_posts_table --table=posts
