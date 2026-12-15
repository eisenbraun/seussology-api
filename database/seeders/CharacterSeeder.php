<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CharacterSeeder extends Seeder
{
    /**
     * Characters. Commented-out entries are incomplete and pending review.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function rows(): array
    {
        return [
            [
                'id' => 1,
                'name' => "Marco",
                'description' => "Marco is known for his outlandish tales, whether it is an excuse for being late for school, what he saw on his way home, or the type of fish he could catch in McElligot's Pool."
            ],
            [
                'id' => 2,
                'name' => "Marco's Father",
                'description' => "Marco's Father finds his son's eyesight \"too keen,\" claiming he should see the world as it really is, and not what he dreams it to be."
            ],
            [
                'id' => 3,
                'name' => "Sergeant Mulvaney",
                'description' => "The lead policeman whom Marco imagines leading the elephant-drawn brass band with his squadron to avoid oncoming traffic from the perpendicular Bliss Street."
            ],
            [
                'id' => 4,
                'name' => "The Mayor and Aldermen",
                'description' => "The important town leaders who attend the parade Marco dreams up, said to be waving red, white, and blue patriotic flags."
            ],

            [
                'id' => 5,
                'name' => "Bartholomew Cubbins",
                'description' => "Bartholomew Cubbins lived in the Kingdom of Didd and owned perhaps the oldest and plainest hat in the whole kingdom. He served as the King Derwin's page boy and \"if it hadn't been for Bartholomew Cubbins, that King and that Sky would have wrecked that little Kingdom.\""
            ],
            [
                'id' => 6,
                'name' => "King Derwin",
                'description' => "King Derwin was the King for the Kingdom of Didd. He was easy to anger and often made rash and dangerous decisions."
            ],
            [
                'id' => 7,
                'name' => "Captain of the King's Own Guards",
                'description' => "The Captain of the King's Own Guards had a sworn duty to protect King Derwin and shouted to the people when king approached. During the day the Oobleck fell, he ignored Bartholomew's warnings and attempted to eat some. \"[H]is mouth was glued tight shut with Oobleck. He tried to speak but no words came out.\""
            ],
            [
                'id' => 8,
                'name' => "Sir Alaric",
                'description' => "Sir Alaric was the Kepper of the King's Records for the Kingdom of Didd. \"He wore in his belt, instead of a sword, a long silver ruler.\""
            ],
            [
                'id' => 9,
                'name' => "Sir Snipps",
                'description' => "Sir Snipps was the \"maker of hats\" for the Kingdom of Didd. He was a very small man who wore very tall hats. \"Instead of a sword, he wore at his side a large pair of scissors.\""
            ],
            [
                'id' => 10,
                'name' => "Nadd",
                'description' => "Nadd was a old, old man who knew about everything in the Kingdom of Didd."
            ],
            [
                'id' => 11,
                'name' => "Father of Nadd",
                'description' => "The Father of Nadd was an even older man than Nadd who knew about everything in the Kingdom of Didd and in all the world beyond."
            ],
            [
                'id' => 12,
                'name' => "Father of the Father of Nadd",
                'description' => "The Father of the Father of Nadd was the oldest man of all who knew about everything in the Kingdom of Didd, in all the world beyond, and in all other worlds that may happen to be."
            ],
            [
                'id' => 13,
                'name' => "Grand Duke Wilfred",
                'description' => "The Grand Duke Wilfred, the newphew of King Derwin, was a very proud and spoiled little boy."
            ],
            [
                'id' => 14,
                'name' => "Yeoman of the Bowmen",
                'description' => "Yeoman of the Bowmen wielded the mightiest bow and arrow in the whole Kingdom of Didd. \"His bow was as big as the branch of a tree. The arrow was twice as long as Bartholomew, and thicker than his wrist.\""
            ],
            [
                'id' => 15,
                'name' => "King Derwin's Magicians",
                'description' => "King Derwin's Magicians are black-gowned mysterious men who chant and practice the art of black magic."
            ],
            [
                'id' => 16,
                'name' => "King Derwin's Executioner",
                'description' => "King Derwin's Executioner worked in the dungeon of the king's castle. \"In spite of his business, he really seemed to be a very pleasant man.\""
            ],

            [
                'id' => 17,
                'name' => "King Birtram",
                'description' => "King Birtram was the king for the Kingdom of Binn. \"When he worked, he really worked... but when he played, he really PLAYED.\""
            ],
            [
                'id' => 18,
                'name' => "Eric",
                'description' => "Eric lived in the Kingdom of Binn and served as the page boy for the King Birtram."
            ],
            [
                'id' => 19,
                'name' => "Lord Droon",
                'description' => "Lord Droon lived in the Kingdom of Binn and served King Birtram. Lord Droon didn't like fun. \"He didn't like games. He didn't like laughing.\""
            ],
            [
                'id' => 20,
                'name' => "Nizzard",
                'description' => "A Nizzard was \"a giant blackbird with a sharp and pointed beak.\" Nizzards found the roots of the Dike Trees very tasty."
            ],
            [
                'id' => 21,
                'name' => "Patrol Cats",
                'description' => "Patrol Cats were \"the largest and the smartest cats in all the world\" They were trained by King Birtram to chase the Nizzards away."
            ],
            [
                'id' => 22,
                'name' => "Chief-in-charge-of-Fish",
                'description' => "The Chief-in-charge-of-Fish was responsible for feeding the Patrol Cats in the Kingdom of Binn."
            ],
            [
                'id' => 23,
                'name' => "Mayzie",
                'description' => "Mayzie was a lazy bird who convinced Horton to sit on her egg, while she took a vacation."
            ],
            [
                'id' => 24,
                'name' => "Horton",
                'description' => "Horton was a kind and faithful elephant who lived in the Jungle of Nool. He helped Mayzie hatch an egg and heard the Whos."
            ],
            [
                'id' => 25,
                'name' => "Farmer",
                'description' => "The skeptic, who informs Marco of the futility of his act and \"wishes,\" believing he \"might as well know it.\" He stays, however, to listen to Marco's long-winded rationale with some degree of awe."
            ],
            [
                'id' => 26,
                'name' => "A THING-A-MA-JIGGER",
                'description' => "\"A fish that's so big if you know what I mean, that he makes a whale look like a tiny sardine!\""
            ],
            [
                'id' => 27,
                'name' => "Thidwick",
                'description' => "Thidwick is a big-hearted moose who lives at lake Winna-Bango and enjoys eating moose-moss. He also believes that a \"host, above all, must be nice to his guest.\""
            ],
            [
                'id' => 28,
                'name' => "King Derwin's Royal Bell Ringer",
                'description' => "King Derwin's Royal Bell Ringer lives in the high bell tower and awaits orders by the king to ring the bell, often for holidays."
            ],
            [
                'id' => 29,
                'name' => "King Derwin's Royal Trumpeter",
                'description' => "King Derwin's Royal Trumpeter lives in the trumpeter's tower and uses his trumpet to \"blow the alarm\" when there is danger."
            ]




            // [
            //     'id' => 3,
            //     'name' => "Aunt Annie",
            //     'description' => "Aunt Annie has an alligator."
            // ],
            // [
            //     'id' => 4,
            //     'name' => "David Donald Doo",
            //     'description' => "\"David Donald Doo dreamed a dozen doughnuts and a duck-dog, too.\""
            // ],
            // [
            //     'id' => 5,
            //     'name' => "Icabod",
            //     'description' => "\"Icabod is itchy\""
            // ],
            // [
            //     'id' => 6,
            //     'name' => "Jerry Jordan",
            //     'description' => "Jerry Jordan has a jelly jar."
            // ],
            // [
            //     'id' => 7,
            //     'name' => "Lola Lopp",
            //     'description' => "Lola Lopp has a name that begins with 'L'"
            // ],
            // [
            //     'id' => 8,
            //     'name' => "Peter Pepper",
            //     'description' => "Peter Pepper has a puppy."
            // ],
            // [
            //     'id' => 9,
            //     'name' => "Queen of Quincy",
            //     'description' => "Queen of Quincy has a quacking quacker-oo"
            // ],
            // [
            //     'id' => 10,
            //     'name' => "Rosy Robin Ross",
            //     'description' => "\"Rosy's going riding on her red rhinoceros.\""
            // ],
            // [
            //     'id' => 11,
            //     'name' => "Sammy Slick",
            //     'description' => "\"Silly Sammy Slick sipped six sodas and got sick sick sick.\""
            // ],
            // [
            //     'id' => 12,
            //     'name' => "Uncle Ubb",
            //     'description' => "Uncle Ubb has an umbrella and underwear, too."
            // ],
            // [
            //     'id' => 13,
            //     'name' => "Vera Violet Vinn",
            //     'description' => "\"Vera Violet Vinn is very very very awful on her violin\""
            // ],
            // [
            //     'id' => 14,
            //     'name' => "Willy Waterloo",
            //     'description' => "\"Willy Waterloo washes Warren Wiggns...\""
            // ],
            // [
            //     'id' => 15,
            //     'name' => "Warren Wiggins",
            //     'description' => "Warren Wiggins is washing Waldo Woo."
            // ],
            // [
            //     'id' => 16,
            //     'name' => "Waldo Woo",
            //     'description' => "Waldo Woo is being washed by Warren Wiggins."
            // ],
            // [
            //     'id' => 17,
            //     'name' => "Yolanda Yorgenson",
            //     'description' => "\"Young Yolanda Yorgenson is yelling on his back.\""
            // ],
            // [
            //     'id' => 18,
            //     'name' => "Zizzer-Zazzer-Zuzz",
            //     'description' => "\"I am a Zizzer-Zazzer-Zuzz as you can plainly see\""
            // ],


            // [
            //     'id' => 22,
            //     'name' => "King Derwin's Royal Bell Ringer",
            //     'description' => "King Derwin's Royal Bell Ringer rings the great bell to for all the citizens of the Kingdom of Didd to hear."
            // ],
            // [
            //     'id' => 23,
            //     'name' => "King Derwin's Royal Trumpeter",
            //     'description' => "King Derwin's Royal Trumpeter lives in a high tower of King Derwin's castle and blows his trumpet to warn the citizens of the Kingdom of Didd of danger. During the day the Oobleck fell, he attempted to blow the alarm. \"But all the royal trumpeter blew was a 'GLUGG!'\". A piece of Oobleck had flown inside his horn. After trying to blow and shake it out, he attempted to pull it out and became stuck to his horn."
            // ],

            // [
            //     'id' => 25,
            //     'name' => "King Derwin's Royal Cook",
            //     'description' => "King Derwin's Royal Cook works in the royal kitchen to prepare food for the King. During the day the Oobleck fell, he became trapped in the kitchen and \"stuck to three stew pots, a tea cup and a cat!\""
            // ],
            // [
            //     'id' => 26,
            //     'name' => "King Derwin's Royal Laundress",
            //     'description' => "King Derwin's Royal Laundress cleans the clothes for all who live in the castle. During the day the Oobleck fell, \"[she] rushed outside to save her laundry\" and became \" stuck tight to the clothesline, between two woolen stockings and the King's best Sunday blouse!\""
            // ],
            // [
            //     'id' => 27,
            //     'name' => "King Derwin's Royal Fiddlers",
            //     'description' => "King Derwin's Royal Fiddlers play relaxing music for the King. During the day the Oobleck fell, \"they [became] stuck to their royal fiddles!\""
            // ],


            // [
            //     'id' => 3,
            //     'name' => NULL,
            //     'description' => ""
            // ],
        ];
    }

    public function run(): void
    {
        DB::table('characters')->insert(static::rows());
    }
}
