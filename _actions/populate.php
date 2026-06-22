<?php
include("../vendor/autoload.php");
use Faker\Factory as Faker;
use Libs\Database\MySQL;
use Libs\Database\Userstable;
$faker = Faker::create();
$table = new Userstable(new MySQL());

if($table){
    echo "Connected to database successfully!<br>";
    for($i=0; $i<10; $i++){
        $data = [
            'name' => $faker->name(),
            'email' => $faker->email(),
            'phone' => $faker->phoneNumber(),
            'address' => $faker->address(),
            'password' => md5('password'),
            'role_id' => $i<5? rand(1,3):1
        ];
        $table->insert($data);
    }
    echo "Data inserted successfully! \n";
}