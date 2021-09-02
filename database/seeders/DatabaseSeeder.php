<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {

        // Populate books table
        DB::table('books')->insert([
            [
                'id' => 1, 
                'title' => "And to Think That I Saw It on Mulberry Street", 
                'title_sort' => "And to Think That I Saw It on Mulberry Street", 
                'year_published' => 1937, 
                'description' => "Marco watches the sight and sounds of people and vehicles traveling along Mulberry Street and dreams up an elaborate story to tell to his father at the end of his walk.", 
                'image' => "https://seussology.info/images/book-covers/1.jpg" 
            ],
            [
                'id' => 2, 
                'title' => "The 500 Hats of Bartholomew Cubbins", 
                'title_sort' => "Five Hundred Hats of Bartholomew Cubbins", 
                'year_published' => 1938, 
                'description' => "In the kingdom of Didd, King Derwin is riding through a street past Bartholomew Cubbins, a poor boy in the market. Bartholomew removes his hat, according to the laws, but another hat mysteriously appears; when he attempts to remove this one too, another one appears again, and this continues, even as he removes more and more hats, each growing in extravagance and beauty.", 
                'image' => "https://seussology.info/images/book-covers/29.jpg" 
            ],
            [
                'id' => 3, 
                'title' => "The King's Stilts", 
                'title_sort' => "King's Stilts", 
                'year_published' => 1939, 
                'description' => "The story of King Bertram of Binn, who dedicates himself to safeguarding his kingdom, which has a precarious existence. It is surrounded by water, which is held back from flooding the land by a ring of dike trees, which are in turn subject to attack from flocks of nizzards. To protect the kingdom, a legion of Patrol Cats is organized to keep the nizzards at bay, and King Bertram sees to their care personally.", 
                'image' => "https://seussology.info/images/book-covers/36.jpg" 
            ],
            [
                'id' => 4, 
                'title' => "Horton Hatches the Egg", 
                'title_sort' => "Horton Hatches the Egg", 
                'year_published' => 1940, 
                'description' => "An elephant named Horton is convinced by an irresponsible bird named Mayzie to sit on her egg while she takes a short break, which proves to last for months.", 
                'image' => "https://seussology.info/images/book-covers/10.jpg" 
            ],
            [
                'id' => 5, 
                'title' => "McElligot's Pool", 
                'title_sort' => "McElligot's Pool", 
                'year_published' => 1947, 
                'description' => "A Caldecott Honor Book. A boy named Marco is ridiculed for fishing in a small, polluted pool, and tries to justify himself by imagining the fish he might catch.", 
                'image' => "https://seussology.info/images/book-covers/21.jpg" 
            ],
            [
                'id' => 6, 
                'title' => "Thidwick the Big-Hearted Moose", 
                'title_sort' => "Thidwick the Big-Hearted Moose", 
                'year_published' => 1948, 
                'description' => "Thidwick, a moose who lives in a herd \"about sixty or more\", accepts a bug living on his antlers for free, who tells a spider of the free housing, and both accept a \"Zinn-a-zu\" bird, and this leads to a whole host of freeloaders taking up residence.", 
                'image' => "https://seussology.info/images/book-covers/42.jpg" 
            ],
            [
                'id' => 7, 
                'title' => "Bartholomew and the Oobleck", 
                'title_sort' => "Bartholomew and the Oobleck", 
                'year_published' => 1949, 
                'description' => "A Caldecott Honor Book. Bartholomew must rescue his kingdom from a sticky substance called oobleck. ", 
                'image' => "https://seussology.info/images/book-covers/2.jpg" 
            ],
            [
                'id' => 8, 
                'title' => "If I Ran the Zoo", 
                'title_sort' => "If I Ran the Zoo", 
                'year_published' => 1950, 
                'description' => "Gerald McGrew visits a zoo and finds that the animals are \"not good enough\" and describes how he would run the zoo. He would let all of the current animals free and find new, more bizarre and exotic ones.", 
                'image' => "https://seussology.info/images/book-covers/19.jpg" 
            ],
            [
                'id' => 9, 
                'title' => "The Big Brag", 
                'title_sort' => "Big Brag", 
                'year_published' => 1950, 
                'description' => "A rabbit and a bear, both boast that they are the \"best of the beasts\", because of the range of their hearing and smelling abilities, respectively.", 
                'image' => "https://seussology.info/images/book-covers/45.jpg" 
            ],
            [
                'id' => 10, 
                'title' => "Gertrude McFuzz", 
                'title_sort' => "Gertrude McFuzz", 
                'year_published' => 1950, 
                'description' => "The \"girl-bird\" Gertrude McFuzz, has a small, plain tail and envies Lolla-Lee-Lou, who has two tail feathers.", 
                'image' => NULL 
            ],
            [
                'id' => 11, 
                'title' => "Yertle the Turtle", 
                'title_sort' => "Yertle the Turtle", 
                'year_published' => 1950, 
                'description' => "Unsatisfied with the stone that serves as his throne, the king turtle commands the other turtles to stack themselves beneath him so that he can see further and expand his kingdom.", 
                'image' => "https://seussology.info/images/book-covers/43.jpg" 
            ],
            [
                'id' => 12, 
                'title' => "Scrambled Eggs Super!", 
                'title_sort' => "Scrambled Eggs Super!", 
                'year_published' => 1953, 
                'description' => "A young boy named Peter T. Hooper spins a tale of an incredible meal he created by harvesting the eggs of fantastically exotic birds.", 
                'image' => "https://seussology.info/images/book-covers/28.jpg" 
            ],
            [
                'id' => 13, 
                'title' => "Horton Hears a Who!", 
                'title_sort' => "Horton Hears a Who!", 
                'year_published' => 1954, 
                'description' => "Horton the Elephant of the Jungle of Nool hears a small speck of dust talking to him. The speck of dust is actually a tiny planet, home to a city called Who-ville, inhabited by microscopic-sized inhabitants known as Whos and led by a character known as the Mayor.", 
                'image' => "https://seussology.info/images/book-covers/11.jpg" 
            ],
            [
                'id' => 14, 
                'title' => "On Beyond Zebra!", 
                'title_sort' => "On Beyond Zebra!", 
                'year_published' => 1955, 
                'description' => "The young narrator, not content with the confines of the ordinary alphabet, invents additional letters beyond Z, with a fantastic creature corresponding to each new letter.", 
                'image' => "https://seussology.info/images/book-covers/26.jpg" 
            ],
            [
                'id' => 15, 
                'title' => "If I Ran the Circus", 
                'title_sort' => "If I Ran the Circus", 
                'year_published' => 1956, 
                'description' => "Behind Mr. Sneelock's ramshackle store, there's an empty lot. Little Morris McGurk is convinced that if he could just clear out the rusty cans, the dead tree, and the old cars, nothing would prevent him from using the lot for the amazing, world-beating, Circus McGurkus.", 
                'image' => "https://seussology.info/images/book-covers/18.jpg" 
            ],
            [
                'id' => 16, 
                'title' => "The Cat in the Hat", 
                'title_sort' => "Cat in the Hat", 
                'year_published' => 1957, 
                'description' => "The Cat in the Hat brings his companions, Thing One and Thing Two, to a household of two young children one rainy day. Chaos ensues while the children wonder how they are going to explain what happens to their mother.", 
                'image' => "https://seussology.info/images/book-covers/31.jpg" 
            ],
            [
                'id' => 17, 
                'title' => "How the Grinch Stole Christmas!", 
                'title_sort' => "How the Grinch Stole Christmas!", 
                'year_published' => 1957, 
                'description' => "The Grinch, a bitter, cave-dwelling creature tries to steal everything related to Christmas by impersonating Santa Claus.", 
                'image' => "https://seussology.info/images/book-covers/12.jpg" 
            ],
            [
                'id' => 18, 
                'title' => "The Cat in the Hat Comes Back", 
                'title_sort' => "Cat in the Hat Comes Back", 
                'year_published' => 1958, 
                'description' => "The Cat in the Hat returns and while he leaves Thing One and Thing Two at home, he does bring along Little Cat A nested inside his hat. Little Cat A doffs his hat to reveal Little Cat B, who in turn reveals C, and so on down to the microscopic Little Cat Z. Together they try to get rid of a pink ring that has spread from the bathtub to the dress, to the wall, into some shoes, and finally out onto the snow where they work to get rid of it.", 
                'image' => "https://seussology.info/images/book-covers/32.jpg" 
            ],
            [
                'id' => 19, 
                'title' => "Happy Birthday to You!", 
                'title_sort' => "Happy Birthday to You!", 
                'year_published' => 1959, 
                'description' => "Deals with a fantastic land, called Katroo, where the Birthday Bird throws everyone an amazing party on their special day.", 
                'image' => "https://seussology.info/images/book-covers/8.jpg" 
            ],
            [
                'id' => 20, 
                'title' => "One Fish Two Fish Red Fish Blue Fish", 
                'title_sort' => "One Fish Two Fish Red Fish Blue Fish", 
                'year_published' => 1960, 
                'description' => "A simple rhyming book for learner readers, that has a freewheeling plot about a boy and a girl, and the many amazing creatures they have for friends and pets.", 
                'image' => "https://seussology.info/images/book-covers/27.jpg" 
            ],
            [
                'id' => 21, 
                'title' => "Green Eggs and Ham", 
                'title_sort' => "Green Eggs and Ham", 
                'year_published' => 1960, 
                'description' => "Sam-I-am consistently pesters an unnamed character (who is also the narrator) to try green eggs and ham. ", 
                'image' => "https://seussology.info/images/book-covers/7.jpg" 
            ],
            [
                'id' => 22, 
                'title' => "The Sneetches", 
                'title_sort' => "Sneetches", 
                'year_published' => 1961, 
                'description' => "Because the star-bellied sneetches are being prejudicial to the plain-bellied Sneetches, a \"fix-it-up chappie\" named Sylvester McMonkey McBean appears and offers the Sneetches without stars a chance to have them by going through his Star-On Machine.", 
                'image' => "https://seussology.info/images/book-covers/40.jpg" 
            ],
            [
                'id' => 23, 
                'title' => "The Zax", 
                'title_sort' => "Zax", 
                'year_published' => 1961, 
                'description' => "A North-going Zax and a South-going Zax meet face to face in the Prairie of Prax. They refuse to move out of the way for one another and end up staying there.", 
                'image' => NULL 
            ],
            [
                'id' => 24, 
                'title' => "Too Many Daves", 
                'title_sort' => "Too Many Daves", 
                'year_published' => 1961, 
                'description' => "A mother, Mrs. McCave, who named all 23 of her sons Dave and has trouble telling them apart.", 
                'image' => NULL 
            ],
            [
                'id' => 25, 
                'title' => "What Was I Scared Of?", 
                'title_sort' => "What Was I Scared Of?", 
                'year_published' => 1961, 
                'description' => "The tale of a character who repeatedly meets up with an empty pair of pale-green pants and has to learn to accept them.", 
                'image' => NULL 
            ],
            [
                'id' => 26, 
                'title' => "Dr. Seuss's Sleep Book", 
                'title_sort' => "Sleep Book", 
                'year_published' => 1962, 
                'description' => "A small bug yawn spreads contagiously and though various creatures, including the Foona Lagoona Baboona, the Collapsable Frink, the Chippendale Mupp, The Offt, and the Krandles.", 
                'image' => "https://seussology.info/images/book-covers/5.jpg" 
            ],
            [
                'id' => 27, 
                'title' => "Dr. Seuss's ABC", 
                'title_sort' => "ABC", 
                'year_published' => 1963, 
                'description' => "An alphabet book which features many strange creatures from the Aunt Annie's Alligator to the Zizzer-Zazzer-Zuzz.", 
                'image' => "https://seussology.info/images/book-covers/4.jpg" 
            ],
            [
                'id' => 28, 
                'title' => "Hop on Pop", 
                'title_sort' => "Hop on Pop", 
                'year_published' => 1963, 
                'description' => "Hop on Pop provides simple rhymes to help beginner reading, such as a character named Pat who sits on a hat, a cat, a bat and must not sit on that (which is a cactus).", 
                'image' => "https://seussology.info/images/book-covers/9.jpg" 
            ],
            [
                'id' => 29, 
                'title' => "Fox in Socks", 
                'title_sort' => "Fox in Socks", 
                'year_published' => 1965, 
                'description' => "Mr. Fox challenges Mr. Knox with rhyming tongue-twisters, which begins to get on Knox's nerves.", 
                'image' => "https://seussology.info/images/book-covers/6.jpg" 
            ],
            [
                'id' => 30, 
                'title' => "I Had Trouble in Getting to Solla Sollew", 
                'title_sort' => "I Had Trouble in Getting to Solla Sollew", 
                'year_published' => 1965, 
                'description' => "A tale of a young person who discovers the \"troubles\" of life and wishes to escape them.", 
                'image' => "https://seussology.info/images/book-covers/17.jpg" 
            ],
            [
                'id' => 31, 
                'title' => "The Foot Book", 
                'title_sort' => "Foot Book", 
                'year_published' => 1968, 
                'description' => "Introduces many different creatures with different feet.", 
                'image' => "https://seussology.info/images/book-covers/35.jpg" 
            ],
            [
                'id' => 32, 
                'title' => "I Can Lick 30 Tigers Today!", 
                'title_sort' => "I Can Lick 30 Tigers Today!", 
                'year_published' => 1969, 
                'description' => "The title story concerns a boy who brags that he can fight 30 tigers and win.", 
                'image' => "https://seussology.info/images/book-covers/15.jpg" 
            ],
            [
                'id' => 33, 
                'title' => "King Looie Katz", 
                'title_sort' => "King Looie Katz", 
                'year_published' => 1969, 
                'description' => "King Looie boasts about his royal tail and insists it be carried around. Soon, all cats in the kingdom are carrying tails!", 
                'image' => NULL 
            ],
            [
                'id' => 34, 
                'title' => "The Glunk That Got Thunk", 
                'title_sort' => "Glunk That Got Thunk", 
                'year_published' => 1969, 
                'description' => "An imaginative young cat thinks up a huge creature called a Glunk. She tries to 'un-thunk' the Glunk, but learns it will take teamwork to rid themselves of him!", 
                'image' => NULL 
            ],
            [
                'id' => 35, 
                'title' => "Mr. Brown Can Moo! Can You?: Dr. Seuss's Book of Wonderful Noises!", 
                'title_sort' => "Mr. Brown Can Moo! Can You?: Dr. Seuss's Book of Wonderful Noises!", 
                'year_published' => 1970, 
                'description' => "The book shows the sounds \"Mr. Brown\" can make, such as a cow's \"moo\", a frying pan's \"sizzle\", and a hippo's \"grum\".", 
                'image' => "https://seussology.info/images/book-covers/22.jpg" 
            ],
            [
                'id' => 36, 
                'title' => "The Lorax", 
                'title_sort' => "Lorax", 
                'year_published' => 1971, 
                'description' => "The Lorax chronicles the plight of the environment and the Lorax (a mossy, bossy man-like creature resembling an emperor tamarin), who speaks for the trees against the greedy Once-ler.", 
                'image' => "https://seussology.info/images/book-covers/37.jpg" 
            ],
            [
                'id' => 37, 
                'title' => "Marvin K. Mooney Will You Please Go Now!", 
                'title_sort' => "Marvin K. Mooney Will You Please Go Now!", 
                'year_published' => 1972, 
                'description' => "Marvin K. Mooney is asked to leave in many ways.", 
                'image' => "https://seussology.info/images/book-covers/20.jpg" 
            ],
            [
                'id' => 38, 
                'title' => "Did I Ever Tell You How Lucky You Are?", 
                'title_sort' => "Did I Ever Tell You How Lucky You Are?", 
                'year_published' => 1973, 
                'description' => "Discusses an amusing litany of terrible predicaments which could befall a person, with the repeated admonishment that \"you're really quite lucky\".", 
                'image' => "https://seussology.info/images/book-covers/3.jpg" 
            ],
            [
                'id' => 39, 
                'title' => "The Shape of Me and Other Stuff", 
                'title_sort' => "Shape of Me and Other Stuff", 
                'year_published' => 1973, 
                'description' => "Explores the adventures of two kids and their journey to learn about all the shapes and sizes that make up our world.", 
                'image' => "https://seussology.info/images/book-covers/39.jpg" 
            ],
            [
                'id' => 40, 
                'title' => "There's a Wocket in My Pocket!", 
                'title_sort' => "There's a Wocket in My Pocket!", 
                'year_published' => 1974, 
                'description' => "A little boy talks about what strange creatures live in his house, such as the Yeps on the steps, the Nooth Grush on his toothbrush, the Yottle in the bottle and the Jertain in the curtain.", 
                'image' => "https://seussology.info/images/book-covers/41.jpg" 
            ],
            [
                'id' => 41, 
                'title' => "Oh, the Thinks You Can Think!", 
                'title_sort' => "Oh, the Thinks You Can Think!", 
                'year_published' => 1975, 
                'description' => "About the many amazing 'thinks' one can think and the endless possibilities and dreams that imagination can create.", 
                'image' => "https://seussology.info/images/book-covers/25.jpg" 
            ],
            [
                'id' => 42, 
                'title' => "I Can Read with My Eyes Shut!", 
                'title_sort' => "I Can Read with My Eyes Shut!", 
                'year_published' => 1978, 
                'description' => "The Cat in the Hat shows a Young Cat the fun he can get out of reading.", 
                'image' => "https://seussology.info/images/book-covers/16.jpg" 
            ],
            [
                'id' => 43, 
                'title' => "Oh Say Can You Say?", 
                'title_sort' => "Oh Say Can You Say?", 
                'year_published' => 1979, 
                'description' => "A collection of 25 tongue-twisters such as \"Oh my brothers! Oh my sisters! These are Terrible Tongue Twisters!\"", 
                'image' => "https://seussology.info/images/book-covers/23.jpg" 
            ],
            [
                'id' => 44, 
                'title' => "Hunches in Bunches", 
                'title_sort' => "Hunches in Bunches", 
                'year_published' => 1982, 
                'description' => "A boy is approached by numerous strange creatures with enormous gloved hats on their heads. Each \"hunch\" points out a different possible course of action with some even contradicting themselves.", 
                'image' => "https://seussology.info/images/book-covers/13.jpg" 
            ],
            [
                'id' => 45, 
                'title' => "The Butter Battle Book", 
                'title_sort' => "Butter Battle Book", 
                'year_published' => 1984, 
                'description' => "The conflict between the Yooks and the Zooks over which side of bread to spread butter on leads to an arms race, each competing to make bigger and nastier weapons to outdo the other, which results in the threat of mutual assured destruction.", 
                'image' => "https://seussology.info/images/book-covers/30.jpg" 
            ],
            [
                'id' => 46, 
                'title' => "You're Only Old Once!", 
                'title_sort' => "You're Only Old Once!", 
                'year_published' => 1986, 
                'description' => "An old man journeys through a clinic and sees its inefficiency.", 
                'image' => "https://seussology.info/images/book-covers/44.jpg" 
            ],
            [
                'id' => 47, 
                'title' => "Oh, the Places You'll Go!", 
                'title_sort' => "Oh, the Places You'll Go!", 
                'year_published' => 1990, 
                'description' => "The book concerns the journey of life and its challenges.", 
                'image' => "https://seussology.info/images/book-covers/24.jpg" 
            ],
            [
                'id' => 48, 
                'title' => "Daisy-Head Mayzie", 
                'title_sort' => "Daisy-Head Mayzie", 
                'year_published' => 1995, 
                'description' => "The book is about a schoolgirl named Mayzie who one day suddenly sprouts a bright yellow daisy from her head. This makes her famous and she starts to miss her normal life.", 
                'image' => NULL 
            ],
            [
                'id' => 49, 
                'title' => "The Bippolo Seed", 
                'title_sort' => "Bippolo Seed", 
                'year_published' => 2011, 
                'description' => "A duck finds a rare seed that can grant wishes, but a cat tells him to wish for more than he needs.", 
                'image' => NULL 
            ],
            [
                'id' => 50, 
                'title' => "The Rabbit, the Bear, and the Zinniga-Zanniga", 
                'title_sort' => "Rabbit, the Bear, and the Zinniga-Zanniga", 
                'year_published' => 2011, 
                'description' => "A rabbit escapes being eaten by convincing the bear that he has a rare but serious disorder.", 
                'image' => NULL 
            ],
            [
                'id' => 51, 
                'title' => "Gustav, the Goldfish", 
                'title_sort' => "Gustav, the Goldfish", 
                'year_published' => 2011, 
                'description' => "A boy overfeeds a goldfish, causing it to grow until it fills a cellar.", 
                'image' => NULL 
            ],
            [
                'id' => 52, 
                'title' => "Tadd and Todd", 
                'title_sort' => "Tadd and Todd", 
                'year_published' => 2011, 
                'description' => "Two identical twins don't like being the same, so they try to be different by enhancing their looks but fail.", 
                'image' => NULL 
            ],
            [
                'id' => 53, 
                'title' => "Steak for Supper", 
                'title_sort' => "Steak for Supper", 
                'year_published' => 2011, 
                'description' => "A boy brags about his steak dinner, causing strange beasts to follow him home.", 
                'image' => NULL 
            ],
            [
                'id' => 54, 
                'title' => "The Strange Shirt Spot", 
                'title_sort' => "Strange Shirt Spot", 
                'year_published' => 2011, 
                'description' => "A boy gets dirt on himself, to his mother's dismay, so he tries to get it off but fails.", 
                'image' => NULL 
            ],
            [
                'id' => 55, 
                'title' => "The Great Henry McBride", 
                'title_sort' => "Great Henry McBride", 
                'year_published' => 2011, 
                'description' => "A boy dreams of having five jobs, all at once.", 
                'image' => NULL 
            ]
        ]);

        // Populate characters table
        DB::table('characters')->insert([
            [
                'id' => 1,
                'name' => "Marco", 
                'description' => "Marco encounters a plain horse and wagon on the way home from school, but his wild imagination dreams up \"a story that no one can beat.\" Marco uses his imagination once again to explain the type of fish he could catch a McElligot's Pool."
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
                'name' => "The Mayor and Alderman",
                'description' => "Two important town leaders and spectators of the parade Marco dreams up, said to be waving red, white, and blue patriotic flags."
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

            
        ]);

        // Populate book_character table
        DB::table('book_character')->insert([
            ['book_id' => 1, 'character_id' => 1],
            ['book_id' => 1, 'character_id' => 2],
            ['book_id' => 1, 'character_id' => 3],
            ['book_id' => 1, 'character_id' => 4],

            ['book_id' => 2, 'character_id' => 5],
            ['book_id' => 2, 'character_id' => 6],
            ['book_id' => 2, 'character_id' => 7],
            ['book_id' => 2, 'character_id' => 8],
            ['book_id' => 2, 'character_id' => 9],
            ['book_id' => 2, 'character_id' => 10],
            ['book_id' => 2, 'character_id' => 11],
            ['book_id' => 2, 'character_id' => 12],
            ['book_id' => 2, 'character_id' => 13],
            ['book_id' => 2, 'character_id' => 14],
            ['book_id' => 2, 'character_id' => 15],
            ['book_id' => 2, 'character_id' => 16],

            ['book_id' => 3, 'character_id' => 17],
            ['book_id' => 3, 'character_id' => 18],
            ['book_id' => 3, 'character_id' => 19],
            ['book_id' => 3, 'character_id' => 20],
            ['book_id' => 3, 'character_id' => 21],
            ['book_id' => 3, 'character_id' => 22],

            ['book_id' => 4, 'character_id' => 23],            
            ['book_id' => 4, 'character_id' => 24],
              
            ['book_id' => 5, 'character_id' => 25],
            ['book_id' => 5, 'character_id' => 1],
            
            
            
            // ['book_id' => 27, 'character_id' => 3],
            // ['book_id' => 27, 'character_id' => 4],
            // ['book_id' => 27, 'character_id' => 5],
            // ['book_id' => 27, 'character_id' => 6],
            // ['book_id' => 27, 'character_id' => 7],
            // ['book_id' => 27, 'character_id' => 8],
            // ['book_id' => 27, 'character_id' => 9],
            // ['book_id' => 27, 'character_id' => 10],
            // ['book_id' => 27, 'character_id' => 11],
            // ['book_id' => 27, 'character_id' => 12],
            // ['book_id' => 27, 'character_id' => 13],
            // ['book_id' => 27, 'character_id' => 14],
            // ['book_id' => 27, 'character_id' => 15],
            // ['book_id' => 27, 'character_id' => 16],
            // ['book_id' => 27, 'character_id' => 17],
            // ['book_id' => 27, 'character_id' => 18],
            // ['book_id' => 2, 'character_id' => 19],
            // ['book_id' => 7, 'character_id' => 19],
            // ['book_id' => 7, 'character_id' => 20],
            // ['book_id' => 7, 'character_id' => 21],
            // ['book_id' => 7, 'character_id' => 22],
            // ['book_id' => 7, 'character_id' => 23],
            // ['book_id' => 7, 'character_id' => 24],
            // ['book_id' => 7, 'character_id' => 25],
            // ['book_id' => 7, 'character_id' => 26],
            // ['book_id' => 7, 'character_id' => 27],
        ]);

        // Populate quotes table
        DB::table('quotes')->insert([
            [
                'text' => "Stop telling such outlandish tales. Stop turning minnows into whales.", 
                'book_id' => 1 
            ],
            [
                'text' => "For I had a story that no one could beat! And to think that I saw it on Mulberry Street!", 
                'book_id' => 1 
            ],
            [
                'text' => "Dig a hole five furlongs deep, Down to where the night snakes creep, Mix and mold the mystic mud, Malber, Balber, Tidder, Tudd.", 
                'book_id' => 2 
            ],
            [
                'text' => "They only say it just \"happened to happen\" and was not very likely to happen again.", 
                'book_id' => 2 
            ],
            [
                'text' => "If he wants to have a bit of fun... sure!... let him have it!", 
                'book_id' => 3 
            ],
            [
                'text' => "I meant what I said And I said what I meant... An elephant's faithful One hundred percent!", 
                'book_id' => 4 
            ],
            [
                'text' => "If a fellow is patient, he might get his wish!", 
                'book_id' => 5 
            ],
            [
                'text' => "There's room there to spare, and I'm happy to share!", 
                'book_id' => 6 
            ],
            [
                'text' => "I think I could find some beasts of a much more un-usual kind", 
                'book_id' => 8 
            ],
            [
                'text' => "Why, this boy never sleeps! No keeper before ever kept what he keeps!", 
                'book_id' => 8 
            ],
            [
                'text' => "No animal lives who is better than I", 
                'book_id' => 9 
            ],
            [
                'text' => "I MUST have a tail just like Lolla-Lee-Lou", 
                'book_id' => 10 
            ],
            [
                'text' => "That one little feather she had as a starter. But now that's enough because now she is smarter.", 
                'book_id' => 10 
            ],
            [
                'text' => "But down at the bottom we, too, should have rights.", 
                'book_id' => 11 
            ],
            [
                'text' => "And so I decided that, just for a change, I'd scramble a new kind of egg on the range.", 
                'book_id' => 12 
            ],
            [
                'text' => "So, open your mouth, lad! For every voice counts!", 
                'book_id' => 13 
            ],
            [
                'text' => "A person's a person no matter how small.", 
                'book_id' => 13 
            ],
            [
                'text' => "It's high time you were shown that you really don't know all there is to be known.", 
                'book_id' => 14 
            ],
            [
                'text' => "The World's Greatest Show on the face of the earth", 
                'book_id' => 15 
            ],
            [
                'text' => "Without a good wink-hood a Hoodwink can't wink good", 
                'book_id' => 15 
            ],
            [
                'text' => "We looked! Then we saw him step in on the mat!", 
                'book_id' => 16 
            ],
            [
                'text' => "It is fun to have fun but you have to know how", 
                'book_id' => 16 
            ],
            [
                'text' => "Your mother will not mind at all if I do", 
                'book_id' => 16 
            ],
            [
                'text' => "I know it is wet and the sun is not sunny. But we can have a lot of good fun that is funny. ", 
                'book_id' => 16 
            ],
            [
                'text' => "Maybe Christmas, he thought, doesn't come from a store", 
                'book_id' => 17 
            ],
            [
                'text' => "I MUST find some way to stop Christmas from coming!", 
                'book_id' => 17 
            ],
            [
                'text' => "Now, don't ask me what Voom is. I never will know.", 
                'book_id' => 18 
            ],
            [
                'text' => "This was no time for games. There was work to be done.", 
                'book_id' => 18 
            ],
            [
                'text' => "The thing that takes spots off a dress is a wall.", 
                'book_id' => 18 
            ],
            [
                'text' => "If you ever have spots, now and then, I will be very happy to come here again.", 
                'book_id' => 18 
            ],
            [
                'text' => "From here to there, funny things are everywhere.", 
                'book_id' => 20 
            ],
            [
                'text' => "If you never did, you should. These things are fun and fun is good.", 
                'book_id' => 20 
            ],
            [
                'text' => "Today is gone. Today was fun. Tomorrow is another one.", 
                'book_id' => 20 
            ],
            [
                'text' => "Oh me! Oh my! What a lot of funny things go by.", 
                'book_id' => 20 
            ],
            [
                'text' => "I would not like them here or there. I would not like them anywhere.", 
                'book_id' => 21 
            ],
            [
                'text' => "Try them! Try them! And you may. Try them and you may, I say.", 
                'book_id' => 21 
            ],
            [
                'text' => "You might think such a thing wouldn't matter at all.", 
                'book_id' => 22 
            ],
            [
                'text' => "I never, he said, take a step to one side.", 
                'book_id' => 23 
            ],
            [
                'text' => "Never budge! That's my rule. Never budge in the least!", 
                'book_id' => 23 
            ],
            [
                'text' => "But she didn't do it. And now it's too late.", 
                'book_id' => 24 
            ],
            [
                'text' => "I have never been afraid of anything. Not very.", 
                'book_id' => 25 
            ],
            [
                'text' => "I said, and said, and said those words. I said them. But I lied them.", 
                'book_id' => 25 
            ],
            [
                'text' => "And I began to see That I was just as strange to them As they were strange to me!", 
                'book_id' => 25 
            ],
            [
                'text' => "It just take one yawn to start other yawns off.", 
                'book_id' => 26 
            ],
            [
                'text' => "Jerry Jordan's jelly jar and jam begin that way.", 
                'book_id' => 27 
            ],
            [
                'text' => "I am a Zizzer-Zazzer-Zuzz as you can plainly see.", 
                'book_id' => 27 
            ],
            [
                'text' => "Dad is sad. Very, Very sad. He had a bad day. What a day Dad had!", 
                'book_id' => 28 
            ],
            [
                'text' => "FATHER MOTHER SISTER BROTHER That one is my other brother.", 
                'book_id' => 28 
            ],
            [
                'text' => "Who sews whose socks? Sue sews Sue's socks.", 
                'book_id' => 29 
            ],
            [
                'text' => "They call it a tweetle beetle puddle paddle battle.", 
                'book_id' => 29 
            ],
            [
                'text' => "Now my troubles are going to have troubles with me!", 
                'book_id' => 30 
            ],
            [
                'text' => "I learned there are troubles of more than one kind.", 
                'book_id' => 30 
            ],
            [
                'text' => "Where they never have troubles! At least, very few.", 
                'book_id' => 30 
            ],
            [
                'text' => "Now I really don't see Why troubles like this have to happen to me!", 
                'book_id' => 30 
            ],
            [
                'text' => "Oh, how many feet you meet!", 
                'book_id' => 31 
            ],
            [
                'text' => "Feet in the morning feet at night", 
                'book_id' => 31 
            ],
            [
                'text' => "I'll beat you up right after lunch.", 
                'book_id' => 32 
            ],
            [
                'text' => "All cats have been more grown-up. They're all more demo-catic.", 
                'book_id' => 33 
            ],
            [
                'text' => "I've got to think up bigger things", 
                'book_id' => 34 
            ],
            [
                'text' => "And it's very, very hard to make a noise like that.", 
                'book_id' => 35 
            ],
            [
                'text' => "I speak for the trees, for the trees have no tongues", 
                'book_id' => 36 
            ],
            [
                'text' => "Grow a forest. Protect it from axes that hack.", 
                'book_id' => 36 
            ],
            [
                'text' => "Unless someone like you cares a whole awful lot, nothing is going to get better. It's not.", 
                'book_id' => 36 
            ],
            [
                'text' => "I am the Lorax. I speak for the trees.", 
                'book_id' => 36 
            ],
            [
                'text' => "You can go by foot. You can go by cow.", 
                'book_id' => 37 
            ],
            [
                'text' => "Just go. Go. GO! I don't care how.", 
                'book_id' => 37 
            ],
            [
                'text' => "You ought to be thankful, a whole heaping lot", 
                'book_id' => 38 
            ],
            [
                'text' => "Some people are much more… oh, ever so much more… oh, muchly much-much more unlucky than you!", 
                'book_id' => 38 
            ],
            [
                'text' => "Just tell yourself, Duckie, you're really quite lucky!", 
                'book_id' => 38 
            ],
            [
                'text' => "I say, 'HOORAY for the shapes we're in!'", 
                'book_id' => 39 
            ],
            [
                'text' => "The shape of you the shape of me the shape of everything I see", 
                'book_id' => 39 
            ],
            [
                'text' => "There's a NINK in the SINK", 
                'book_id' => 40 
            ],
            [
                'text' => "Sometimes I feel quite certain there's a Jertain in the curtain.", 
                'book_id' => 40 
            ],
            [
                'text' => "I don't care if you believe it. That's the kind of house I live in. And I hope we never leave it.", 
                'book_id' => 40 
            ],
            [
                'text' => "Oh, the things you can think up if only you try!", 
                'book_id' => 41 
            ],
            [
                'text' => "Think left and think right and think low and think high. ", 
                'book_id' => 41 
            ],
            [
                'text' => "Think and wonder. Wonder and think.", 
                'book_id' => 41 
            ],
            [
                'text' => "That's why I tell you to keep your eyes wide. Keep them wide open… at least on one side.", 
                'book_id' => 42 
            ],
            [
                'text' => "If you keep your eyes open enough, oh, the stuff you will learn! The most wonderful stuff!", 
                'book_id' => 42 
            ],
            [
                'text' => "You'll miss the best things if you keep your eyes shut.", 
                'book_id' => 42 
            ],
            [
                'text' => "The more that you learn, the more places you'll go.", 
                'book_id' => 42 
            ],
            [
                'text' => "When the drops stop dropping then the storm starts stopping.", 
                'book_id' => 43 
            ],
            [
                'text' => "The words in this book ar all phooey.", 
                'book_id' => 43 
            ],
            [
                'text' => "We argued and we barg-barged! We decided what to do.", 
                'book_id' => 44 
            ],
            [
                'text' => "My trouble was I had a mind. But I couldn't make it up.", 
                'book_id' => 44 
            ],
            [
                'text' => "I'll butter-side-up you to small smithereens!", 
                'book_id' => 45 
            ],
            [
                'text' => "Every Book eats his bread with the butter side down!", 
                'book_id' => 45 
            ],
            [
                'text' => "Just why are you here? You're not feeling your best", 
                'book_id' => 46 
            ],
            [
                'text' => "You're in pretty good shape for the shape you are in!", 
                'book_id' => 46 
            ],
            [
                'text' => "And will you succeed? Yes! You will indeed!", 
                'book_id' => 47 
            ],
            [
                'text' => "Today is your day!You're off to great places! You're off and away!", 
                'book_id' => 47 
            ],
            [
                'text' => "You have brains in your head. You have feet in your shoes. You can steer yourself any direction you choose.", 
                'book_id' => 47 
            ],
            [
                'text' => "And when things start to happen, don't worry. Don't stew. Just go right along. You'll start happening too.", 
                'book_id' => 47 
            ],
            [
                'text' => "I'm sorry to say so, but, sadly, it's true that Bang-ups and Hang-ups can happen to you.", 
                'book_id' => 47 
            ],
            [
                'text' => "Waiting for a train to go or a bus to come, or a plane to go or the mail to come, or the rain to go or the phone to ring, or the snow to snow or waiting around for a Yes or No or waiting for their hair to grow.", 
                'book_id' => 47 
            ],
            [
                'text' => "And YOU are the guy who'll decide where to go.", 
                'book_id' => 47 
            ],
            [
                'text' => "Your mountain is waiting. So… get on your way!", 
                'book_id' => 47 
            ],
            [
                'text' => "A dream had led her far astray. That was the price she had to pay.", 
                'book_id' => 48 
            ],
            [
                'text' => "What is money without friends?", 
                'book_id' => 48 
            ],
            [
                'text' => "I just have to wish, and my wishes will grow.", 
                'book_id' => 49 
            ],
            [
                'text' => "This greedy pair never will find such a wonderful seed again, ever.", 
                'book_id' => 49 
            ],
            [
                'text' => "A bit of Quick-Thinking counts much more than size!", 
                'book_id' => 50 
            ],
            [
                'text' => "If you feed him a lot, Then something might happen!", 
                'book_id' => 51 
            ],
            [
                'text' => "Cause something might happen. And now I know what!", 
                'book_id' => 51 
            ],
            [
                'text' => "They were alike As two peas in a pod.", 
                'book_id' => 52 
            ],
            [
                'text' => "If this one is that one, or that one is this one, Or which one is what one, or what one is who!", 
                'book_id' => 52 
            ],
            [
                'text' => "I guess that I sometimes get thinking-out-load.", 
                'book_id' => 53 
            ],
            [
                'text' => "I don't talk when I walk, 'cause I've buttoned my lips", 
                'book_id' => 53 
            ],
            [
                'text' => "But please, in the future, STAY OUT OF THE DIRT!", 
                'book_id' => 54 
            ],
            [
                'text' => "A fellow should pick the best job that he can.", 
                'book_id' => 55 
            ],
            [
                'text' => "The best job is dreaming, with no work at all.", 
                'book_id' => 55 
            ]
        ]);
    }
}
