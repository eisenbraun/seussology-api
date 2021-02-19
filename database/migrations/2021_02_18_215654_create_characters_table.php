<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateCharactersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('characters', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->timestamps();
        });

        DB::table('characters')->insert([
            [
                'id' => 1,
                'name' => "Marco from Mulberry Street", 
                'description' => "As he walks home along Mulberry Street, Marco's wild imagination dreams up a great story."
            ],
            [
                'id' => 2,
                'name' => "Sergeant Mulvaney", 
                'description' => "Sergeant Mulvaney leads the great parade down Mulberry Street."
            ],
            [
                'id' => 3,
                'name' => "Aunt Annie", 
                'description' => "Aunt Annie has an alligator."
            ],
            [
                'id' => 4,
                'name' => "David Donald Doo", 
                'description' => "\"David Donald Doo dreamed a dozen doughnuts and a duck-dog, too.\""
            ],
            [
                'id' => 5,
                'name' => "Icabod", 
                'description' => "\"Icabod is itchy\""
            ],
            [
                'id' => 6,
                'name' => "Jerry Jordan", 
                'description' => "Jerry Jordan has a jelly jar."
            ],
            [
                'id' => 7,
                'name' => "Little Lola Lopp", 
                'description' => "Little Lola Lopp has a name that begins with 'L'"
            ],
            [
                'id' => 8,
                'name' => "Peter Pepper", 
                'description' => "Peter Pepper has a puppy."
            ],
            [
                'id' => 9,
                'name' => "Queen of Quincy", 
                'description' => "Queen of Quincy has a quacking quacker-oo"
            ],
            [
                'id' => 10,
                'name' => "Rosy Robin Ross", 
                'description' => "\"Rosy's going riding on her red rhinoceros.\""
            ],
            [
                'id' => 11,
                'name' => "Sammy Slick", 
                'description' => "\"Silly Sammy Slick sipped six sodas and got sick sick sick.\""
            ],
            [
                'id' => 12,
                'name' => "Uncle Ubb", 
                'description' => "Uncle Ubb has an umbrella and underwear, too."
            ],
            [
                'id' => 13,
                'name' => "Vera Violet Vinn", 
                'description' => "\"Vera Violet Vinn is very very very awful on her violin\""
            ],
            [
                'id' => 14,
                'name' => "Willy Waterloo", 
                'description' => "\"Willy Waterloo washes Warren Wiggns...\""
            ],
            [
                'id' => 15,
                'name' => "Warren Wiggins", 
                'description' => "Warren Wiggins is washing Waldo Woo."
            ],
            [
                'id' => 16,
                'name' => "Waldo Woo", 
                'description' => "Waldo Woo is being washed by Warren Wiggins."
            ],
            [
                'id' => 17,
                'name' => "Yolanda Yorgenson", 
                'description' => "\"Young Yolanda Yorgenson is yelling on his back.\""
            ],
            [
                'id' => 18,
                'name' => "Zizzer-Zazzer-Zuzz", 
                'description' => "\"I am a Zizzer-Zazzer-Zuzz as you can plainly see\""
            ],
            [
                'id' => 19,
                'name' => "Bartholomew Cubbins", 
                'description' => "Bartholomew Cubbins lives in the Kingdom of Didd and serves as a page boy for the King."
            ],
            [
                'id' => 20,
                'name' => "King Derwin", 
                'description' => "King Derwin is the King for the Kingdom of Didd."
            ],
            [
                'id' => 21,
                'name' => "King Derwin's Magicians", 
                'description' => "King Derwin's Magicians are black-gowned mysterious men who chant and practice art of black magic."
            ],
            [
                'id' => 22,
                'name' => "King Derwin's Royal Bell Ringer", 
                'description' => "King Derwin's Royal Bell Ringer rings the great bell to for all the citizen's of the Kingdom of Didd to hear."
            ],

            // [
            //     'id' => 3,
            //     'name' => "", 
            //     'description' => ""
            // ],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('characters');
    }
}
