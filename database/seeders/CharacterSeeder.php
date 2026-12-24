<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CharacterSeeder extends Seeder
{
    /**
     * Characters, in order of their first appearance in a published book. Each
     * character is listed once; CharacterStorySeeder links it to every story it
     * appears in. Commented-out entries are incomplete and pending review.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function rows(): array
    {
        return [
            /* And to Think That I Saw It on Mulberry Street */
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
            /* The 500 Hats of Bartholomew Cubbins */
            [
                'id' => 5,
                'name' => "Bartholomew Cubbins",
                'description' => "Bartholomew Cubbins lived in the Kingdom of Didd and owned perhaps the oldest and plainest hat in the whole kingdom. He served as King Derwin's page boy and \"if it hadn't been for Bartholomew Cubbins, that King and that Sky would have wrecked that little Kingdom.\""
            ],
            [
                'id' => 6,
                'name' => "King Derwin",
                'description' => "King Derwin was the King of the Kingdom of Didd. He was easy to anger and often made rash and dangerous decisions."
            ],
            [
                'id' => 7,
                'name' => "Captain of the King's Own Guards",
                'description' => "The Captain of the King's Own Guards had a sworn duty to protect King Derwin and shouted to the people when the king approached. During the day the Oobleck fell, he ignored Bartholomew's warnings and attempted to eat some. \"[H]is mouth was glued tight shut with Oobleck. He tried to speak, but no words came out.\""
            ],
            [
                'id' => 8,
                'name' => "Sir Alaric",
                'description' => "Sir Alaric was the Keeper of the King's Records for the Kingdom of Didd. \"He wore in his belt, instead of a sword, a long silver ruler.\""
            ],
            [
                'id' => 9,
                'name' => "Sir Snipps",
                'description' => "Sir Snipps was the \"maker of hats\" for the Kingdom of Didd. He was a very small man who wore very tall hats. \"Instead of a sword, he wore at his side a large pair of scissors.\""
            ],
            [
                'id' => 10,
                'name' => "Nadd",
                'description' => "Nadd was an old, old man who knew about everything in the Kingdom of Didd."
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
                'description' => "The Grand Duke Wilfred, the nephew of King Derwin, was a very proud and spoiled little boy."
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
            /* The King's Stilts */
            [
                'id' => 17,
                'name' => "King Birtram",
                'description' => "King Birtram was the king of the Kingdom of Binn. \"When he worked, he really worked... but when he played, he really PLAYED.\""
            ],
            [
                'id' => 18,
                'name' => "Eric",
                'description' => "Eric lived in the Kingdom of Binn and served as the page boy for King Birtram."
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
                'description' => "Patrol Cats were \"the largest and the smartest cats in all the world\". They were trained by King Birtram to chase the Nizzards away."
            ],
            [
                'id' => 22,
                'name' => "Chief-in-charge-of-Fish",
                'description' => "The Chief-in-charge-of-Fish was responsible for feeding the Patrol Cats in the Kingdom of Binn."
            ],
            /* Horton Hatches the Egg */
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
                'name' => "The Elephant-Bird",
                'description' => "The Elephant-Bird hatches from Mayzie's egg after Horton has sat on it through storms, hunters and a trip to the circus. It has an elephant's ears, trunk and tail, and a bird's wings."
            ],
            /* McElligot's Pool */
            [
                'id' => 26,
                'name' => "Farmer",
                'description' => "The skeptic, who informs Marco of the futility of his act and \"wishes,\" believing he \"might as well know it.\" He stays, however, to listen to Marco's long-winded rationale with some degree of awe."
            ],
            [
                'id' => 27,
                'name' => "A THING-A-MA-JIGGER",
                'description' => "\"A fish that's so big, if you know what I mean, that he makes a whale look like a tiny sardine!\""
            ],
            /* Thidwick the Big-Hearted Moose */
            [
                'id' => 28,
                'name' => "Thidwick",
                'description' => "Thidwick is a big-hearted moose who lives at Lake Winna-Bango and enjoys eating moose-moss. He also believes that a \"host, above all, must be nice to his guest.\""
            ],
            [
                'id' => 29,
                'name' => "Bingle Bug",
                'description' => "The Bingle Bug is the first guest to ride in Thidwick's antlers. He invites others to move in, until Thidwick's antlers are crowded with unwelcome guests."
            ],
            /* Bartholomew and the Oobleck */
            [
                'id' => 30,
                'name' => "King Derwin's Royal Bell Ringer",
                'description' => "King Derwin's Royal Bell Ringer lives in the high bell tower and awaits orders from the king to ring the bell, often for holidays."
            ],
            [
                'id' => 31,
                'name' => "King Derwin's Royal Trumpeter",
                'description' => "King Derwin's Royal Trumpeter lives in a high tower of King Derwin's castle and blows his trumpet to warn the citizens of the Kingdom of Didd of danger. During the day the Oobleck fell, he attempted to blow the alarm. \"But all the royal trumpeter blew was a 'GLUGG!'\" A piece of oobleck had flown inside his horn. After trying to blow and shake it out, he attempted to pull it out and became stuck to his horn."
            ],
            [
                'id' => 32,
                'name' => "King Derwin's Royal Cook",
                'description' => "King Derwin's Royal Cook works in the royal kitchen to prepare food for the King. During the day the oobleck fell; he became trapped in the kitchen and \"stuck to three stew pots, a teacup and a cat!\""
            ],
            [
                'id' => 33,
                'name' => "King Derwin's Royal Laundress",
                'description' => "King Derwin's Royal Laundress cleans the clothes for all who live in the castle. During the day the oobleck fell, \"[she] rushed outside to save her laundry\" and became \" stuck tight to the clothesline, between two woolen stockings and the King's best Sunday blouse!\""
            ],
            [
                'id' => 34,
                'name' => "King Derwin's Royal Fiddlers",
                'description' => "King Derwin's Royal Fiddlers play relaxing music for the King. During the day the oobleck fell, \"they [became] stuck to their royal fiddles!\""
            ],
            /* If I Ran the Zoo */
            [
                'id' => 35,
                'name' => "Gerald McGrew",
                'description' => "Gerald McGrew is a boy who finds the animals at the zoo too ordinary. He imagines setting them all free and filling the zoo with strange beasts he would catch on expeditions around the world."
            ],
            /* Scrambled Eggs Super! */
            [
                'id' => 36,
                'name' => "Peter T. Hooper",
                'description' => "Peter T. Hooper is a boy who decides that ordinary hens' eggs aren't good enough. He travels far and wide collecting the eggs of rare birds to make a dish of scrambled eggs as no one has ever made."
            ],
            /* Horton Hears a Who! */
            [
                'id' => 37,
                'name' => "The Whos",
                'description' => "The Whos are tiny people who live in Who-ville. In Horton Hears a Who!, their town sits on a speck of dust that only Horton can hear. In How the Grinch Stole Christmas! they celebrate Christmas together even after the Grinch takes their presents."
            ],
            [
                'id' => 38,
                'name' => "The Mayor of Who-ville",
                'description' => "The Mayor of Who-ville calls out to Horton from the speck of dust and leads the Whos in making enough noise to prove they exist."
            ],
            [
                'id' => 39,
                'name' => "Jo-Jo",
                'description' => "Jo-Jo is a very small Who and the only one not making any noise. When he finally adds his voice, the Whos are heard and saved."
            ],
            [
                'id' => 40,
                'name' => "The Sour Kangaroo",
                'description' => "The Sour Kangaroo, with a young kangaroo in her pouch, refuses to believe in the Whos and turns the jungle against Horton."
            ],
            [
                'id' => 41,
                'name' => "The Wickersham Brothers",
                'description' => "The Wickersham Brothers are a band of monkeys who take the clover holding the Whos away from Horton and help tie him up."
            ],
            [
                'id' => 42,
                'name' => "Vlad Vladikoff",
                'description' => "Vlad Vladikoff is a black-bottomed eagle who flies off with the clover and drops it into a huge field of clover, leaving Horton to search for it."
            ],
            /* On Beyond Zebra! */
            [
                'id' => 43,
                'name' => "Conrad Cornelius o'Donald o'Dell",
                'description' => "Conrad Cornelius o'Donald o'Dell is a boy who thinks he has learned the whole alphabet from A to Z, until the narrator shows him the letters that come after Z."
            ],
            /* If I Ran the Circus */
            [
                'id' => 44,
                'name' => "Morris McGurk",
                'description' => "Morris McGurk is a boy who imagines turning the empty lot behind Sneelock's store into the Circus McGurkus."
            ],
            [
                'id' => 45,
                'name' => "Mr. Sneelock",
                'description' => "Mr. Sneelock runs the little store beside the empty lot. In Morris McGurk's imagination, he performs nearly every dangerous act in the Circus McGurkus."
            ],
            /* The Cat in the Hat */
            [
                'id' => 46,
                'name' => "The Cat in the Hat",
                'description' => "The Cat in the Hat is tall in a red-and-white striped hat and a bow tie. He turns up on a rainy day when Sally and her brother are home alone, turns the house upside down with his tricks, and cleans it all up before their mother comes home. He returns with Little Cats A to Z, teaches a young cat to read in I Can Read with My Eyes Shut!, and tells the story of Daisy-Head Mayzie."
            ],
            [
                'id' => 47,
                'name' => "Sally",
                'description' => "Sally and her brother are stuck inside on a rainy day when the Cat in the Hat arrives. She is there again when the Cat comes back on a snowy day."
            ],
            [
                'id' => 48,
                'name' => "Sally's Brother",
                'description' => "Sally's brother, Johnny, tells the story of the Cat's visits. In The Cat in the Hat Comes Back, he tries to get the Cat out of the house while he and Sally are meant to be shoveling snow."
            ],
            [
                'id' => 49,
                'name' => "The Fish",
                'description' => "The family's pet fish warns the children that the Cat should not be in the house while their mother is out, and objects to every one of his tricks."
            ],
            [
                'id' => 50,
                'name' => "Thing One",
                'description' => "Thing One is one of two small, blue-haired creatures the Cat in the Hat lets out of a big red box. He and Thing Two fly kites in the house until Sally's brother catches them in a net."
            ],
            [
                'id' => 51,
                'name' => "Thing Two",
                'description' => "Thing Two is the other creature in the Cat in the Hat's big red box. He runs wild through the house with Thing One until they are caught."
            ],
            [
                'id' => 52,
                'name' => "Sally's Mother",
                'description' => "Sally and her brother's mother is out for the day while the Cat visits. She comes home just after the Cat has cleaned up and asks the children what they did."
            ],
            /* How the Grinch Stole Christmas! */
            [
                'id' => 53,
                'name' => "The Grinch",
                'description' => "The Grinch lives in a cave on Mount Crumpit, above Who-ville, and hates Christmas. Dressed as Santa Claus, he steals the Whos' presents and decorations, but when he hears them singing on Christmas morning anyway, his small heart grows three sizes."
            ],
            [
                'id' => 54,
                'name' => "Max",
                'description' => "Max is the Grinch's dog. With an antler tied to his head, he pulls the Grinch's sleigh down to Who-ville and back up Mount Crumpit."
            ],
            [
                'id' => 55,
                'name' => "Cindy-Lou Who",
                'description' => "Cindy-Lou Who is a very young Who who wakes up and finds the Grinch taking her family's Christmas tree. He tells her he is taking it home to fix a light."
            ],
            /* Yertle the Turtle */
            [
                'id' => 56,
                'name' => "Yertle the Turtle",
                'description' => "Yertle is king of the pond on the island of Sala-ma-Sond. Wanting to rule over everything he can see, he orders the other turtles to stack themselves into a tower for his throne, until he is toppled into the mud."
            ],
            [
                'id' => 57,
                'name' => "Mack",
                'description' => "Mack is the turtle at the very bottom of Yertle's stack. When his complaints are ignored, a simple burp shakes the stack and sends Yertle tumbling, freeing all the turtles."
            ],
            /* Gertrude McFuzz */
            [
                'id' => 58,
                'name' => "Gertrude McFuzz",
                'description' => "Gertrude McFuzz is a bird with a tail of just one small feather. Jealous of Lolla-Lee-Lou's tail, she eats pill-berries until she grows so many feathers she can't fly, and once they are pulled out she is happy with one feather again."
            ],
            [
                'id' => 59,
                'name' => "Lolla-Lee-Lou",
                'description' => "Lolla-Lee-Lou is the bird whose two-feather tail Gertrude McFuzz envies."
            ],
            [
                'id' => 60,
                'name' => "Doctor Dake",
                'description' => "Doctor Dake, uncle to Gertrude McFuzz, tells Gertrude of the pill-berries that will help her tail grow. Doctor Dake helps Gertrude again when she grows so many feathers she can't fly."
            ],
            /* The Big Brag */
            [
                'id' => 61,
                'name' => "The Boastful Rabbit",
                'description' => "The rabbit in The Big Brag boasts that he can hear better than any other animal and argues with the Bear over which of them is best."
            ],
            [
                'id' => 62,
                'name' => "The Boastful Bear",
                'description' => "The bear in The Big Brag claims he can smell better than any other animal and tries to outdo the Rabbit."
            ],
            [
                'id' => 63,
                'name' => "The Worm",
                'description' => "A small worm who settles the Rabbit and Bear's argument by claiming he can see all the way around the world, and that all he can see are two fools."
            ],
            /* The Cat in the Hat Comes Back */
            [
                'id' => 64,
                'name' => "Little Cats A to Z",
                'description' => "Little Cats A to Z are twenty-six little cats who live under the Cat in the Hat's hat, each one under the hat of the one before. The smallest, Little Cat Z, has the Voom that cleans up the pink snow."
            ],
            /* Happy Birthday to You! */
            [
                'id' => 65,
                'name' => "The Birthday Bird",
                'description' => "The Birthday Bird of Katroo greets each child on their birthday and takes them to a grand celebration."
            ],
            [
                'id' => 66,
                'name' => "Gitz and Getz",
                'description' => "Gitz and Getz are divers who get the Time-Telling Fish."
            ],
            /* One Fish Two Fish Red Fish Blue Fish */
            [
                'id' => 67,
                'name' => "Ned",
                'description' => "Ned does not like his little bed: when he lies in it, his feet stick out."
            ],
            [
                'id' => 68,
                'name' => "Mr. Gump",
                'description' => "Mr. Gump owns a Wump with seven humps that the children ride."
            ],
            [
                'id' => 69,
                'name' => "The Wump",
                'description' => "Mr. Gump's Wump has seven humps, with room for riders on each one."
            ],
            [
                'id' => 70,
                'name' => "Clark",
                'description' => "Clark is the creature the children find in the park and decide to name Clark."
            ],
            [
                'id' => 71,
                'name' => "Yink",
                'description' => "Yink likes to drink pink ink."
            ],
            [
                'id' => 72,
                'name' => "Ish",
                'description' => "Ish has a dish on his hand that he uses to make wishes."
            ],
            /* Green Eggs and Ham */
            [
                'id' => 73,
                'name' => "Sam-I-Am",
                'description' => "Sam-I-Am follows a grumpy friend everywhere, offering him green eggs and ham in a house, with a mouse, in a box, with a fox, on a train and in the rain, until he finally tries them."
            ],
            [
                'id' => 74,
                'name' => "Sam-I-Am's Friend",
                'description' => "The unnamed narrator of Green Eggs and Ham (named Guy am I in the Green Eggs and Ham TV show) refuses again and again to eat green eggs and ham. When he finally tries them, he likes them after all."
            ],
            /* The Sneetches */
            [
                'id' => 75,
                'name' => "Star-Belly Sneetches",
                'description' => "Star-Belly Sneetches have green stars on their bellies and think they are better than the Sneetches without them."
            ],
            [
                'id' => 76,
                'name' => "Plain-Belly Sneetches",
                'description' => "Plain-Belly Sneetches have no stars on their bellies and are left out of the Star-Belly Sneetches' games, until Sylvester McMonkey McBean offers to give them stars."
            ],
            [
                'id' => 77,
                'name' => "Sylvester McMonkey McBean",
                'description' => "Sylvester McMonkey McBean, the Fix-it-Up Chappie, arrives with a Star-On machine and a Star-Off machine, and charges the Sneetches to go through them again and again until all their money is gone."
            ],
            /* The Zax */
            [
                'id' => 78,
                'name' => "North-Going Zax",
                'description' => "The North-Going Zax refuses to take a single step east or west to let the South-Going Zax pass. The two stand face to face while the world builds a highway around them."
            ],
            [
                'id' => 79,
                'name' => "South-Going Zax",
                'description' => "The South-Going Zax is just as stubborn as the North-Going Zax and refuses to step aside."
            ],
            /* Too Many Daves */
            [
                'id' => 80,
                'name' => "Mrs. McCave",
                'description' => "Mrs. McCave had twenty-three sons and named them all Dave, which causes no end of confusion. She wishes she had given them all different names."
            ],
            /* What Was I Scared Of?*/
            [
                'id' => 81,
                'name' => "The Pale Green Pants",
                'description' => "An empty pair of pale green pants, with nobody inside them, that the narrator keeps meeting and is terrified of. In the end, the pants turn out to be just as scared of the narrator."
            ],

            /* Dr. Seuss's Sleep Book */
            [
                'id' => 82,
                'name' => "Van Vleck",
                'description' => "Van Vleck is a small bug whose yawn starts the yawning that spreads sleepiness across the land."
            ],

            /* Dr. Seuss's ABC */
            [
                'id' => 83,
                'name' => "Aunt Annie",
                'description' => "Aunt Annie has a pet alligator, whom she likes to ride."
            ],
            [
                'id' => 84,
                'name' => "David Donald Doo",
                'description' => "\"David Donald Doo dreamed a dozen doughnuts and a duck-dog, too.\""
            ],
            [
                'id' => 85,
                'name' => "Icabod",
                'description' => "\"Icabod is itchy.\""
            ],
            [
                'id' => 86,
                'name' => "Jerry Jordan",
                'description' => "Jerry Jordan has a jelly jar."
            ],
            [
                'id' => 87,
                'name' => "Lola Lopp",
                'description' => "Lola Lopp is little."
            ],
            [
                'id' => 88,
                'name' => "Peter Pepper",
                'description' => "Peter Pepper has a puppy."
            ],
            [
                'id' => 89,
                'name' => "Queen of Quincy",
                'description' => "Queen of Quincy has a quacking quacker-oo"
            ],
            [
                'id' => 90,
                'name' => "Rosy Robin Ross",
                'description' => "Rosy Robin Ross has a red rhinoceros, which she likes riding."
            ],
            [
                'id' => 91,
                'name' => "Sammy Slick",
                'description' => "\"Silly Sammy Slick sipped six sodas and got sick sick sick.\""
            ],
            [
                'id' => 92,
                'name' => "Uncle Ubb",
                'description' => "Uncle Ubb has an umbrella and underwear, too."
            ],
            [
                'id' => 93,
                'name' => "Vera Violet Vinn",
                'description' => "\"Vera Violet Vinn is very very very awful on her violin\""
            ],
            [
                'id' => 94,
                'name' => "Willy Waterloo",
                'description' => "Willy Waterloo washes Warren Wiggins."
            ],
            [
                'id' => 95,
                'name' => "Warren Wiggins",
                'description' => "Warren Wiggins is washing Waldo Woo."
            ],
            [
                'id' => 96,
                'name' => "Waldo Woo",
                'description' => "Waldo Woo is being washed by Warren Wiggins."
            ],
            [
                'id' => 97,
                'name' => "Yolanda Yorgenson",
                'description' => "Young Yolanda Yorgenson has a yellow yak, which she likes to stand on while yelling."
            ],


            /* Hop on Pop */
            [
                'id' => 98,
                'name' => "Pat",
                'description' => "Pat likes to sit on things, like hats, cats, and bats."
            ],
            [
                'id' => 99,
                'name' => "Will",
                'description' => "Will went up a hill and got stuck."
            ],


            /* Fox in Socks */
            [
                'id' => 100,
                'name' => "Fox in Socks",
                'description' => "Fox in Socks challenges Mr. Knox with ever harder tongue twisters."
            ],
            [
                'id' => 101,
                'name' => "Mr. Knox",
                'description' => "Mr. Knox gets more and more tongue-tied, and more and more annoyed, as Fox in Socks gives him tongue twisters to say."
            ],

            /* I Had Trouble in Getting to Solla Sollew */
            [
                'id' => 102,
                'name' => "The Traveler from the Valley of Vung",
                'description' => "The narrator lives happily in the Valley of Vung until troubles start to find him, so he sets off for Solla Sollew, where they say there are no troubles. After a long, hard journey, he finds he can't get in, and goes home ready to face his troubles."
            ],
            [
                'id' => 103,
                'name' => "One-Wheeler Wubble Chap",
                'description' => "A chap who convinces the traveler to go to the City of Solla Sollew with him in his camel-pulled one-wheeler wubble."
            ],
            [
                'id' => 104,
                'name' => "Butch Meyers",
                'description' => "Butch Meyers is a Bus Line driver who \"ran over four nails and has punctured all tires\"."
            ],
            [
                'id' => 105,
                'name' => "Horace P. Sweet",
                'description' => "Horace P. Sweet is the Bus Line President who issued a notice that the 4:42 bus could not go to Solla Sollew."
            ],
            [
                'id' => 106,
                'name' => "General Genghis Kahn Schmitz",
                'description' => "General Genghis Kahn Schmitz is the leader of the army who is about to \"destroy The Perilous Poozer of Pompelmoose Pass.\""
            ],

            /* The Foot Book */
            [
                'id' => 107,
                'name' => "The Foot Guy",
                'description' => "The Foot Guy helps us explore all different kinds of feet, from fast to slow, front to back, big and small, and even opposites!"
            ],

            /* I CAN LICK 30 TIGERS TODAY! */
            [
                'id' => 108,
                'name' => "Young Cat",
                'description' => "The young cat that boasts he can lick 30 tigers and is taught the joys of reading by the Cat in the Hat."
            ],

            /* King Looie Katz */
            [
                'id' => 109,
                'name' => "King Looie Katz",
                'description' => "King Looie Katz is a cat king who orders another cat to carry his tail so it won't get dirty. Soon every cat in the kingdom is carrying the tail of the cat in front of him."
            ],
            [
                'id' => 110,
                'name' => "Zooie Katz",
                'description' => "Zooie Katz is the last cat in King Looie Katz's line, with nobody to carry his tail. He drops the tail he is carrying, and every cat goes back to carrying its own."
            ],

            /* The Glunk That Got Thunk */
            [
                'id' => 111,
                'name' => "The Glunk",
                'description' => "The Glunk is a creature thought up by a girl who lets her thinker run wild. He runs up her family's phone bill calling his mother until he is finally unthunk."
            ],

            /* Mr. Brown Can Moo! Can You?: Dr. Seuss's Book of Wonderful Noises! */
            [
                'id' => 112,
                'name' => "Mr. Brown",
                'description' => "Mr. Brown can make all kinds of wonderful noises, from a cow's moo and a bee's buzz to the sound of falling rain."
            ],

            /* The Lorax */
            [
                'id' => 113,
                'name' => "The Lorax",
                'description' => "The Lorax speaks for the trees. He pops out of the stump of a Truffula Tree to warn the Once-ler about cutting the trees down, and leaves when the last one is gone."
            ],
            [
                'id' => 114,
                'name' => "The Once-ler",
                'description' => "The Once-ler cuts down Truffula Trees to knit Thneeds, building a business that pollutes the land until the last tree is gone. Years later, he tells his story to a boy and gives him the last Truffula seed."
            ],
            [
                'id' => 115,
                'name' => "Brown Bar-ba-loots",
                'description' => "Brown Bar-ba-loots are small, bear-like creatures that play in the shade of the Truffula Trees and eat Truffula Fruits. The Lorax sends them away when the trees run out."
            ],
            [
                'id' => 116,
                'name' => "Swomee-Swans",
                'description' => "Swomee-Swans sing until the Once-ler's smog makes it impossible, and the Lorax sends them away."
            ],
            [
                'id' => 117,
                'name' => "Humming-Fish",
                'description' => "Humming-Fish hum in the pond until the Once-ler's factory fills it with waste, and the Lorax sends them away."
            ],
            [
                'id' => 118,
                'name' => "The Boy",
                'description' => "The boy visits the Once-ler to hear what happened to the Lorax. At the end, the Once-ler gives him the last Truffula seed and asks him to grow a forest."
            ],

            /* Marvin K. Mooney Will You Please Go Now! */
            [
                'id' => 119,
                'name' => "Marvin K. Mooney",
                'description' => "Marvin K. Mooney is asked again and again to please go now, by any means he likes. In the end, he goes."
            ],

            /* Did I Ever Tell You How Lucky You Are? */
            [
                'id' => 120,
                'name' => "The Old Man in the Desert of Drize",
                'description' => "The old man in the Desert of Drize tells a young listener how lucky they are by describing everyone who has it worse."
            ],
            [
                'id' => 121,
                'name' => "Mr. Bix",
                'description' => "Mr. Bix has to fix his Borfin every morning, one of the people the old man in the Desert of Drize describes as less lucky than you."
            ],
            [
                'id' => 122,
                'name' => "Ali Sard",
                'description' => "Ali Sard has to mow the fast-growing grass in his uncle's backyard, one of the people less lucky than you."
            ],
            /* The Shape of Me and Other Stuff */


            /* There is a wocket in my pocket */
            [
                'id' => 123,
                'name' => "The Wocket",
                'description' => "The Wocket lives in the narrator's pocket. It is the first of many odd creatures with rhyming names hiding around his house."
            ],


            /* Oh the thinks You can Think */

            /* I can Read with my Eyes Shut */

            /* Oh Say can you Say? */

            [
                'id' => 124,
                'name' => "Hooey",
                'description' => "Hooey is a book-loving parrot who introduces the book \"Oh Say Can You Say?\"."
            ],
            [
                'id' => 125,
                'name' => "Finney",
                'description' => "Finney is the owner of Finney's Diner, where he sells fresh, fresher, and freshest fish."
            ],
            [
                'id' => 126,
                'name' => "Pinner Blinn",
                'description' => "Pinner Blinn works pinning shins before coming home to his musical twins."
            ],
            [
                'id' => 127,
                'name' => "Skipper Zip",
                'description' => "Skipper Zip owns a clipper ship chip chop shop for when you want to eat potato chips and pork chops."
            ],
            [
                'id' => 128,
                'name' => "The Fuddnuddlers",
                'description' => "Twenty-one brothers \"who like to pile each on the heads of the others.\""
            ],
            [
                'id' => 129,
                'name' => "Pete Briggs",
                'description' => "Pete Briggs likes to pat pink pigs."
            ],
            [
                'id' => 130,
                'name' => "Fred",
                'description' => "Fred feeds his dog, Fritz, ritzy Fred food."
            ],
            [
                'id' => 131,
                'name' => "Mr. Blinn's Twins",
                'description' => "Mr. Blinn's twins play twin violins to help Mr. Blinn fall asleep."
            ],
            [
                'id' => 132,
                'name' => "Gretchen von Schwinn",
                'description' => "\"Gretchen von Schwinn has a blue-footed, true-footed, trick-fingered, slick-fingered, six-fingered, six-stringed, tin Schwinn mandolin\""
            ],



            /* Hunches in Bunches */
            [
                'id' => 133,
                'name' => "The Hunches",
                'description' => "The Hunches are a crowd of hunches that appear when the narrator can't decide what to do, each one pulling him a different way."
            ],

            /* The butter battle book */
            [
                'id' => 134,
                'name' => "Yooks",
                'description' => "The Yooks eat their bread with the butter side up and build ever bigger weapons to use against the Zooks."
            ],
            [
                'id' => 135,
                'name' => "Zooks",
                'description' => "The Zooks eat their bread with the butter side down and live on the other side of the Wall from the Yooks."
            ],
            [
                'id' => 136,
                'name' => "Grandpa",
                'description' => "The narrator's grandfather is a Yook who once patrolled the Wall with a Tough-Tufted Prickly Snick-Berry Switch. He carries each new and bigger weapon to the Wall."
            ],
            [
                'id' => 137,
                'name' => "The Young Yook",
                'description' => "The Yook boy who tells the story, watching as his grandfather and the Zooks build bigger and bigger weapons."
            ],
            [
                'id' => 138,
                'name' => "VanItch",
                'description' => "VanItch is a Zook who breaks Grandpa's Snick-Berry Switch with a slingshot, starting the race to build bigger weapons."
            ],
            [
                'id' => 139,
                'name' => "Chief Yookeroo",
                'description' => "Chief Yookeroo is the leader of the Yooks. He sends Grandpa to the Wall with each new weapon from the Boys in the Back Room."
            ],
            /* You're only old once! */
            [
                'id' => 140,
                'name' => "The Patient",
                'description' => "An old man who visits the Golden Years Clinic for a checkup and is sent from one doctor and machine to the next."
            ],
            [
                'id' => 141,
                'name' => "Norval",
                'description' => "Norval is a fish who keeps the patient company in the clinic's waiting room."
            ],

            /* Oh, the Places You'll Go! */
            [
                'id' => 142,
                'name' => "Kid",
                'description' => "From soaring to high heights and seeing great sights to being left in a Lurch on a prickly perch, this Kid takes us through life's ups and downs with humor and beauty. His inspiring and timeless message encourages us to find the success that lies within, no matter what challenges we face."
            ],

            /*Daisy-Head Mayzie */
            [
                'id' => 143,
                'name' => "Daisy-Head Mayzie McGrew",
                'description' => "Mayzie McGrew is a schoolgirl who finds a daisy growing out of the top of her head in class, which turns her town upside down and makes her famous."
            ],
            [
                'id' => 144,
                'name' => "Finagle the Agent",
                'description' => "Finagle the Agent signs Mayzie McGrew up and makes her a star, until she misses her home."
            ],
            /* The Bippolo Seed */
            [
                'id' => 145,
                'name' => "McKluck",
                'description' => "McKluck is a duck who finds a Bippolo Seed that will grant any wish. A sly cat talks him into wishing for more and more, until the seed is lost."
            ],
            [
                'id' => 146,
                'name' => "The Sly Cat",
                'description' => "The cat who talks McKluck into wishing for more and more with the Bippolo Seed."
            ],
            /* The Rabbit, the bear ... */
            [
                'id' => 147,
                'name' => "The Rabbit",
                'description' => "A rabbit who outwits a bear using the Zinniga-Zanniga."
            ],
            [
                'id' => 148,
                'name' => "The Bear",
                'description' => "A bear who threatens the Rabbit and is outwitted by him."
            ],
            /* Gustav the Goldfish */
            [
                'id' => 149,
                'name' => "Gustav",
                'description' => "Gustav is a goldfish whose owner ignores the warning not to feed him too much. Gustav grows bigger and bigger, until he no longer fits anywhere in the house."
            ],
            [
                'id' => 150,
                'name' => "Mr. VanBuss",
                'description' => "Mr. VanBuss sold Gustav the Goldfish and then returned him to normal size after the owner fed him too much."
            ],

            /* Tadd and Todd */
            [
                'id' => 151,
                'name' => "Tadd",
                'description' => "Tadd is a twin who wants to be different from his brother Todd."
            ],
            [
                'id' => 152,
                'name' => "Todd",
                'description' => "Todd is a twin who copies everything his brother Tadd does."
            ],

            /* Steak for Supper */

            /* The strange Shirt Spot */

            /* The Great Henry McBride */
            [
                'id' => 153,
                'name' => "Henry McBride",
                'description' => "Henry McBride is a boy who imagines all the jobs he might have when he grows up."
            ],

            /* Horton and the Kwuggerbug */
            [
                'id' => 154,
                'name' => "The Kwuggerbug",
                'description' => "The Kwuggerbug is a tiny bug who promises Horton half of the Beezlenuts on his tree if Horton carries him there, then tries to keep every nut for himself."
            ],

            /* Marco Comes Late */
            [
                'id' => 155,
                'name' => "Miss Block",
                'description' => "Miss Block is Marco's teacher, who hears his long excuse for coming late to school: a bird laid an egg on his books."
            ],

            /* How Officer Pat Saved the Whole Town */
            [
                'id' => 156,
                'name' => "Officer Pat",
                'description' => "Officer Pat is a policeman who thinks nothing ever happens on his beat, until he imagines how one small mishap could grow into a disaster for the whole town, and stops it before it starts."
            ],

            /* The Hoobub and the Grinch */
            [
                'id' => 157,
                'name' => "The Hoobub",
                'description' => "The Hoobub is happily lying in the sun when a Grinch talks him into paying for a piece of green string."
            ],
            [
                'id' => 158,
                'name' => "A Grinch",
                'description' => "A Grinch who convinces the Hoobub that a piece of green string is better than the sun, and sells it to him. He is not the Grinch of Who-ville."
            ],
        ];
    }

    public function run(): void
    {
        DB::table('characters')->insert(static::rows());
    }
}
