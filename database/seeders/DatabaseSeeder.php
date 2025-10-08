<?php
namespace Database\Seeders;

use App\Blog;
use App\User;
use App\Categories;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // $this->call(UserSeeder::class);
        // User::factory(10)->create();
    Schema::disableForeignKeyConstraints();


    // factory(User::class, 10)->create();

    // Categories::truncate();
    // Blog::truncate();
    //  User::truncate();

     Schema::enableForeignKeyConstraints();

    $mgmg=User::factory()->create(['name'=>'mgmg','username'=>'mgmg']);
    $koko=User::factory()->create(['name'=>'koko','username'=>'koko']);


   $frontend=Categories::factory()->create(['name'=>'frontend','slug'=>'frontend']);
   $backend=Categories::factory()->create(['name'=>'backend','slug'=>'backend']);

    Blog::factory(2)->create(['categories_id'=>$frontend->id,'user_id'=>$mgmg->id]);
    Blog::factory(2)->create(['categories_id'=>$backend->id,'user_id'=>$koko]);

        $this->call([
            QuizSeeder::class,
            QuestionSeeder::class,
            OptionSeeder::class,
        ]);
     }
}
