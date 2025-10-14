<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use SoftDeletes;

    // $table
    // $primaryKey

    // protected $fillable = [
    //     'name', 'image' , 'views' , 'likes'
    // ];
    protected $guarded = ['id','created_at','updated_at'];

    protected $casts = [
        'is_active' => 'boolean',
        'name' => 'array'
    ];

    // public function user(){
    //     return $this->belongsTo(User::class);
    // } //user_id

    public function user(){
        return $this->belongsTo(User::class,'other_id')->withDefault([
            'name' => 'undefined user',
            'email' => '---'
        ]);
    }

}
// name (json) {"en":"watch,"ar":"ساعة"}
// true
// false
// 1 => '1'
// 0 => '0'


// orders


// public function products(){
//     return $this->belongsToMany(Product::class);
// }



// products

// public function orders(){
//     return $this->belongsToMany(Order::class);
// }


// order_products (product_id , order_id)


// Country
// public function posts(){
//     return $this->hasManyThrough(Post::class, User::class);
// }
