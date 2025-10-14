<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserCourse extends Model
{
    protected $table = 'userCourses';
    // uuid
    // universal unique id

    // protected $primaryKey = 'uuid';
}


// class Person {
//     private $name = "Ahmed";
//     protected $age = 25;

//     public function showData(){
//         echo "name is : $this->name, Age is $this->age";
//     }
// }


// class Student extends Person{
//     public function showInfo(){
//         echo $this->age ;
//     }
// }
