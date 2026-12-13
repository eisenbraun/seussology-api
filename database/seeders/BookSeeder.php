<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    /**
     * Books. Stories are derived from these rows in StorySeeder.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function rows(): array
    {
        return [
            [
                'id' => 1,
                'title' => "And to Think That I Saw It on Mulberry Street",
                'title_sort' => "And to Think That I Saw It on Mulberry Street",
                'year_published' => 1937,
                'description' => "Marco watches the sight and sounds of people and vehicles traveling along Mulberry Street and dreams up an elaborate story to tell to his father at the end of his walk.",
                'book_cover' => "https://seussology.info/images/book-covers/1.jpg"
            ],
            [
                'id' => 2,
                'title' => "The 500 Hats of Bartholomew Cubbins",
                'title_sort' => "Five Hundred Hats of Bartholomew Cubbins",
                'year_published' => 1938,
                'description' => "In the kingdom of Didd, King Derwin is riding through a street past Bartholomew Cubbins, a poor boy in the market. Bartholomew removes his hat, according to the laws, but another hat mysteriously appears; when he attempts to remove this one too, another one appears again, and this continues, even as he removes more and more hats, each growing in extravagance and beauty.",
                'book_cover' => "https://seussology.info/images/book-covers/29.jpg"
            ],
            [
                'id' => 3,
                'title' => "The King's Stilts",
                'title_sort' => "King's Stilts",
                'year_published' => 1939,
                'description' => "The story of King Bertram of Binn, who dedicates himself to safeguarding his kingdom, which has a precarious existence. It is surrounded by water, which is held back from flooding the land by a ring of dike trees, which are in turn subject to attack from flocks of nizzards. To protect the kingdom, a legion of Patrol Cats is organized to keep the nizzards at bay, and King Bertram sees to their care personally.",
                'book_cover' => "https://seussology.info/images/book-covers/36.jpg"
            ],
            [
                'id' => 4,
                'title' => "Horton Hatches the Egg",
                'title_sort' => "Horton Hatches the Egg",
                'year_published' => 1940,
                'description' => "An elephant named Horton is convinced by an irresponsible bird named Mayzie to sit on her egg while she takes a short break, which proves to last for months.",
                'book_cover' => "https://seussology.info/images/book-covers/10.jpg"
            ],
            [
                'id' => 5,
                'title' => "McElligot's Pool",
                'title_sort' => "McElligot's Pool",
                'year_published' => 1947,
                'description' => "A Caldecott Honor Book. A boy named Marco is ridiculed for fishing in a small, polluted pool, and tries to justify himself by imagining the fish he might catch.",
                'book_cover' => "https://seussology.info/images/book-covers/21.jpg"
            ],
            [
                'id' => 6,
                'title' => "Thidwick the Big-Hearted Moose",
                'title_sort' => "Thidwick the Big-Hearted Moose",
                'year_published' => 1948,
                'description' => "Thidwick, a moose who lives in a herd \"about sixty or more\", accepts a bug living on his antlers for free, who tells a spider of the free housing, and both accept a \"Zinn-a-zu\" bird, and this leads to a whole host of freeloaders taking up residence.",
                'book_cover' => "https://seussology.info/images/book-covers/42.jpg"
            ],
            [
                'id' => 7,
                'title' => "Bartholomew and the Oobleck",
                'title_sort' => "Bartholomew and the Oobleck",
                'year_published' => 1949,
                'description' => "A Caldecott Honor Book. Bartholomew must rescue his kingdom from a sticky substance called oobleck. ",
                'book_cover' => "https://seussology.info/images/book-covers/2.jpg"
            ],
            [
                'id' => 8,
                'title' => "If I Ran the Zoo",
                'title_sort' => "If I Ran the Zoo",
                'year_published' => 1950,
                'description' => "Gerald McGrew visits a zoo and finds that the animals are \"not good enough\" and describes how he would run the zoo. He would let all of the current animals free and find new, more bizarre and exotic ones.",
                'book_cover' => "https://seussology.info/images/book-covers/19.jpg"
            ],
            [
                'id' => 9,
                'title' => "The Big Brag",
                'title_sort' => "Big Brag",
                'year_published' => 1950,
                'description' => "A rabbit and a bear, both boast that they are the \"best of the beasts\", because of the range of their hearing and smelling abilities, respectively.",
                'book_cover' => "https://seussology.info/images/book-covers/45.jpg"
            ],
            [
                'id' => 10,
                'title' => "Gertrude McFuzz",
                'title_sort' => "Gertrude McFuzz",
                'year_published' => 1950,
                'description' => "The \"girl-bird\" Gertrude McFuzz, has a small, plain tail and envies Lolla-Lee-Lou, who has two tail feathers.",
                'book_cover' => NULL
            ],
            [
                'id' => 11,
                'title' => "Yertle the Turtle",
                'title_sort' => "Yertle the Turtle",
                'year_published' => 1950,
                'description' => "Unsatisfied with the stone that serves as his throne, the king turtle commands the other turtles to stack themselves beneath him so that he can see further and expand his kingdom.",
                'book_cover' => "https://seussology.info/images/book-covers/43.jpg"
            ],
            [
                'id' => 12,
                'title' => "Scrambled Eggs Super!",
                'title_sort' => "Scrambled Eggs Super!",
                'year_published' => 1953,
                'description' => "A young boy named Peter T. Hooper spins a tale of an incredible meal he created by harvesting the eggs of fantastically exotic birds.",
                'book_cover' => "https://seussology.info/images/book-covers/28.jpg"
            ],
            [
                'id' => 13,
                'title' => "Horton Hears a Who!",
                'title_sort' => "Horton Hears a Who!",
                'year_published' => 1954,
                'description' => "Horton the Elephant of the Jungle of Nool hears a small speck of dust talking to him. The speck of dust is actually a tiny planet, home to a city called Who-ville, inhabited by microscopic-sized inhabitants known as Whos and led by a character known as the Mayor.",
                'book_cover' => "https://seussology.info/images/book-covers/11.jpg"
            ],
            [
                'id' => 14,
                'title' => "On Beyond Zebra!",
                'title_sort' => "On Beyond Zebra!",
                'year_published' => 1955,
                'description' => "The young narrator, not content with the confines of the ordinary alphabet, invents additional letters beyond Z, with a fantastic creature corresponding to each new letter.",
                'book_cover' => "https://seussology.info/images/book-covers/26.jpg"
            ],
            [
                'id' => 15,
                'title' => "If I Ran the Circus",
                'title_sort' => "If I Ran the Circus",
                'year_published' => 1956,
                'description' => "Behind Mr. Sneelock's ramshackle store, there's an empty lot. Little Morris McGurk is convinced that if he could just clear out the rusty cans, the dead tree, and the old cars, nothing would prevent him from using the lot for the amazing, world-beating, Circus McGurkus.",
                'book_cover' => "https://seussology.info/images/book-covers/18.jpg"
            ],
            [
                'id' => 16,
                'title' => "The Cat in the Hat",
                'title_sort' => "Cat in the Hat",
                'year_published' => 1957,
                'description' => "The Cat in the Hat brings his companions, Thing One and Thing Two, to a household of two young children one rainy day. Chaos ensues while the children wonder how they are going to explain what happens to their mother.",
                'book_cover' => "https://seussology.info/images/book-covers/31.jpg"
            ],
            [
                'id' => 17,
                'title' => "How the Grinch Stole Christmas!",
                'title_sort' => "How the Grinch Stole Christmas!",
                'year_published' => 1957,
                'description' => "The Grinch, a bitter, cave-dwelling creature tries to steal everything related to Christmas by impersonating Santa Claus.",
                'book_cover' => "https://seussology.info/images/book-covers/12.jpg"
            ],
            [
                'id' => 18,
                'title' => "The Cat in the Hat Comes Back",
                'title_sort' => "Cat in the Hat Comes Back",
                'year_published' => 1958,
                'description' => "The Cat in the Hat returns and while he leaves Thing One and Thing Two at home, he does bring along Little Cat A nested inside his hat. Little Cat A doffs his hat to reveal Little Cat B, who in turn reveals C, and so on down to the microscopic Little Cat Z. Together they try to get rid of a pink ring that has spread from the bathtub to the dress, to the wall, into some shoes, and finally out onto the snow where they work to get rid of it.",
                'book_cover' => "https://seussology.info/images/book-covers/32.jpg"
            ],
            [
                'id' => 19,
                'title' => "Happy Birthday to You!",
                'title_sort' => "Happy Birthday to You!",
                'year_published' => 1959,
                'description' => "Deals with a fantastic land, called Katroo, where the Birthday Bird throws everyone an amazing party on their special day.",
                'book_cover' => "https://seussology.info/images/book-covers/8.jpg"
            ],
            [
                'id' => 20,
                'title' => "One Fish Two Fish Red Fish Blue Fish",
                'title_sort' => "One Fish Two Fish Red Fish Blue Fish",
                'year_published' => 1960,
                'description' => "A simple rhyming book for learner readers, that has a freewheeling plot about a boy and a girl, and the many amazing creatures they have for friends and pets.",
                'book_cover' => "https://seussology.info/images/book-covers/27.jpg"
            ],
            [
                'id' => 21,
                'title' => "Green Eggs and Ham",
                'title_sort' => "Green Eggs and Ham",
                'year_published' => 1960,
                'description' => "Sam-I-am consistently pesters an unnamed character (who is also the narrator) to try green eggs and ham. ",
                'book_cover' => "https://seussology.info/images/book-covers/7.jpg"
            ],
            [
                'id' => 22,
                'title' => "The Sneetches",
                'title_sort' => "Sneetches",
                'year_published' => 1961,
                'description' => "Because the star-bellied sneetches are being prejudicial to the plain-bellied Sneetches, a \"fix-it-up chappie\" named Sylvester McMonkey McBean appears and offers the Sneetches without stars a chance to have them by going through his Star-On Machine.",
                'book_cover' => "https://seussology.info/images/book-covers/40.jpg"
            ],
            [
                'id' => 23,
                'title' => "The Zax",
                'title_sort' => "Zax",
                'year_published' => 1961,
                'description' => "A North-going Zax and a South-going Zax meet face to face in the Prairie of Prax. They refuse to move out of the way for one another and end up staying there.",
                'book_cover' => NULL
            ],
            [
                'id' => 24,
                'title' => "Too Many Daves",
                'title_sort' => "Too Many Daves",
                'year_published' => 1961,
                'description' => "A mother, Mrs. McCave, who named all 23 of her sons Dave and has trouble telling them apart.",
                'book_cover' => NULL
            ],
            [
                'id' => 25,
                'title' => "What Was I Scared Of?",
                'title_sort' => "What Was I Scared Of?",
                'year_published' => 1961,
                'description' => "The tale of a character who repeatedly meets up with an empty pair of pale-green pants and has to learn to accept them.",
                'book_cover' => NULL
            ],
            [
                'id' => 26,
                'title' => "Dr. Seuss's Sleep Book",
                'title_sort' => "Sleep Book",
                'year_published' => 1962,
                'description' => "A small bug yawn spreads contagiously and though various creatures, including the Foona Lagoona Baboona, the Collapsable Frink, the Chippendale Mupp, The Offt, and the Krandles.",
                'book_cover' => "https://seussology.info/images/book-covers/5.jpg"
            ],
            [
                'id' => 27,
                'title' => "Dr. Seuss's ABC",
                'title_sort' => "ABC",
                'year_published' => 1963,
                'description' => "An alphabet book which features many strange creatures from the Aunt Annie's Alligator to the Zizzer-Zazzer-Zuzz.",
                'book_cover' => "https://seussology.info/images/book-covers/4.jpg"
            ],
            [
                'id' => 28,
                'title' => "Hop on Pop",
                'title_sort' => "Hop on Pop",
                'year_published' => 1963,
                'description' => "Hop on Pop provides simple rhymes to help beginner reading, such as a character named Pat who sits on a hat, a cat, a bat and must not sit on that (which is a cactus).",
                'book_cover' => "https://seussology.info/images/book-covers/9.jpg"
            ],
            [
                'id' => 29,
                'title' => "Fox in Socks",
                'title_sort' => "Fox in Socks",
                'year_published' => 1965,
                'description' => "Mr. Fox challenges Mr. Knox with rhyming tongue-twisters, which begins to get on Knox's nerves.",
                'book_cover' => "https://seussology.info/images/book-covers/6.jpg"
            ],
            [
                'id' => 30,
                'title' => "I Had Trouble in Getting to Solla Sollew",
                'title_sort' => "I Had Trouble in Getting to Solla Sollew",
                'year_published' => 1965,
                'description' => "A tale of a young person who discovers the \"troubles\" of life and wishes to escape them.",
                'book_cover' => "https://seussology.info/images/book-covers/17.jpg"
            ],
            [
                'id' => 31,
                'title' => "The Foot Book",
                'title_sort' => "Foot Book",
                'year_published' => 1968,
                'description' => "Introduces many different creatures with different feet.",
                'book_cover' => "https://seussology.info/images/book-covers/35.jpg"
            ],
            [
                'id' => 32,
                'title' => "I Can Lick 30 Tigers Today!",
                'title_sort' => "I Can Lick 30 Tigers Today!",
                'year_published' => 1969,
                'description' => "The title story concerns a boy who brags that he can fight 30 tigers and win.",
                'book_cover' => "https://seussology.info/images/book-covers/15.jpg"
            ],
            [
                'id' => 33,
                'title' => "King Looie Katz",
                'title_sort' => "King Looie Katz",
                'year_published' => 1969,
                'description' => "King Looie boasts about his royal tail and insists it be carried around. Soon, all cats in the kingdom are carrying tails!",
                'book_cover' => NULL
            ],
            [
                'id' => 34,
                'title' => "The Glunk That Got Thunk",
                'title_sort' => "Glunk That Got Thunk",
                'year_published' => 1969,
                'description' => "An imaginative young cat thinks up a huge creature called a Glunk. She tries to 'un-thunk' the Glunk, but learns it will take teamwork to rid themselves of him!",
                'book_cover' => NULL
            ],
            [
                'id' => 35,
                'title' => "Mr. Brown Can Moo! Can You?: Dr. Seuss's Book of Wonderful Noises!",
                'title_sort' => "Mr. Brown Can Moo! Can You?: Dr. Seuss's Book of Wonderful Noises!",
                'year_published' => 1970,
                'description' => "The book shows the sounds \"Mr. Brown\" can make, such as a cow's \"moo\", a frying pan's \"sizzle\", and a hippo's \"grum\".",
                'book_cover' => "https://seussology.info/images/book-covers/22.jpg"
            ],
            [
                'id' => 36,
                'title' => "The Lorax",
                'title_sort' => "Lorax",
                'year_published' => 1971,
                'description' => "The Lorax chronicles the plight of the environment and the Lorax (a mossy, bossy man-like creature resembling an emperor tamarin), who speaks for the trees against the greedy Once-ler.",
                'book_cover' => "https://seussology.info/images/book-covers/37.jpg"
            ],
            [
                'id' => 37,
                'title' => "Marvin K. Mooney Will You Please Go Now!",
                'title_sort' => "Marvin K. Mooney Will You Please Go Now!",
                'year_published' => 1972,
                'description' => "Marvin K. Mooney is asked to leave in many ways.",
                'book_cover' => "https://seussology.info/images/book-covers/20.jpg"
            ],
            [
                'id' => 38,
                'title' => "Did I Ever Tell You How Lucky You Are?",
                'title_sort' => "Did I Ever Tell You How Lucky You Are?",
                'year_published' => 1973,
                'description' => "Discusses an amusing litany of terrible predicaments which could befall a person, with the repeated admonishment that \"you're really quite lucky\".",
                'book_cover' => "https://seussology.info/images/book-covers/3.jpg"
            ],
            [
                'id' => 39,
                'title' => "The Shape of Me and Other Stuff",
                'title_sort' => "Shape of Me and Other Stuff",
                'year_published' => 1973,
                'description' => "Explores the adventures of two kids and their journey to learn about all the shapes and sizes that make up our world.",
                'book_cover' => "https://seussology.info/images/book-covers/39.jpg"
            ],
            [
                'id' => 40,
                'title' => "There's a Wocket in My Pocket!",
                'title_sort' => "There's a Wocket in My Pocket!",
                'year_published' => 1974,
                'description' => "A little boy talks about what strange creatures live in his house, such as the Yeps on the steps, the Nooth Grush on his toothbrush, the Yottle in the bottle and the Jertain in the curtain.",
                'book_cover' => "https://seussology.info/images/book-covers/41.jpg"
            ],
            [
                'id' => 41,
                'title' => "Oh, the Thinks You Can Think!",
                'title_sort' => "Oh, the Thinks You Can Think!",
                'year_published' => 1975,
                'description' => "About the many amazing 'thinks' one can think and the endless possibilities and dreams that imagination can create.",
                'book_cover' => "https://seussology.info/images/book-covers/25.jpg"
            ],
            [
                'id' => 42,
                'title' => "I Can Read with My Eyes Shut!",
                'title_sort' => "I Can Read with My Eyes Shut!",
                'year_published' => 1978,
                'description' => "The Cat in the Hat shows a Young Cat the fun he can get out of reading.",
                'book_cover' => "https://seussology.info/images/book-covers/16.jpg"
            ],
            [
                'id' => 43,
                'title' => "Oh Say Can You Say?",
                'title_sort' => "Oh Say Can You Say?",
                'year_published' => 1979,
                'description' => "A collection of 25 tongue-twisters such as \"Oh my brothers! Oh my sisters! These are Terrible Tongue Twisters!\"",
                'book_cover' => "https://seussology.info/images/book-covers/23.jpg"
            ],
            [
                'id' => 44,
                'title' => "Hunches in Bunches",
                'title_sort' => "Hunches in Bunches",
                'year_published' => 1982,
                'description' => "A boy is approached by numerous strange creatures with enormous gloved hats on their heads. Each \"hunch\" points out a different possible course of action with some even contradicting themselves.",
                'book_cover' => "https://seussology.info/images/book-covers/13.jpg"
            ],
            [
                'id' => 45,
                'title' => "The Butter Battle Book",
                'title_sort' => "Butter Battle Book",
                'year_published' => 1984,
                'description' => "The conflict between the Yooks and the Zooks over which side of bread to spread butter on leads to an arms race, each competing to make bigger and nastier weapons to outdo the other, which results in the threat of mutual assured destruction.",
                'book_cover' => "https://seussology.info/images/book-covers/30.jpg"
            ],
            [
                'id' => 46,
                'title' => "You're Only Old Once!",
                'title_sort' => "You're Only Old Once!",
                'year_published' => 1986,
                'description' => "An old man journeys through a clinic and sees its inefficiency.",
                'book_cover' => "https://seussology.info/images/book-covers/44.jpg"
            ],
            [
                'id' => 47,
                'title' => "Oh, the Places You'll Go!",
                'title_sort' => "Oh, the Places You'll Go!",
                'year_published' => 1990,
                'description' => "The book concerns the journey of life and its challenges.",
                'book_cover' => "https://seussology.info/images/book-covers/24.jpg"
            ],
            [
                'id' => 48,
                'title' => "Daisy-Head Mayzie",
                'title_sort' => "Daisy-Head Mayzie",
                'year_published' => 1995,
                'description' => "The book is about a schoolgirl named Mayzie who one day suddenly sprouts a bright yellow daisy from her head. This makes her famous and she starts to miss her normal life.",
                'book_cover' => NULL
            ],
            [
                'id' => 49,
                'title' => "The Bippolo Seed",
                'title_sort' => "Bippolo Seed",
                'year_published' => 2011,
                'description' => "A duck finds a rare seed that can grant wishes, but a cat tells him to wish for more than he needs.",
                'book_cover' => NULL
            ],
            [
                'id' => 50,
                'title' => "The Rabbit, the Bear, and the Zinniga-Zanniga",
                'title_sort' => "Rabbit, the Bear, and the Zinniga-Zanniga",
                'year_published' => 2011,
                'description' => "A rabbit escapes being eaten by convincing the bear that he has a rare but serious disorder.",
                'book_cover' => NULL
            ],
            [
                'id' => 51,
                'title' => "Gustav, the Goldfish",
                'title_sort' => "Gustav, the Goldfish",
                'year_published' => 2011,
                'description' => "A boy overfeeds a goldfish, causing it to grow until it fills a cellar.",
                'book_cover' => NULL
            ],
            [
                'id' => 52,
                'title' => "Tadd and Todd",
                'title_sort' => "Tadd and Todd",
                'year_published' => 2011,
                'description' => "Two identical twins don't like being the same, so they try to be different by enhancing their looks but fail.",
                'book_cover' => NULL
            ],
            [
                'id' => 53,
                'title' => "Steak for Supper",
                'title_sort' => "Steak for Supper",
                'year_published' => 2011,
                'description' => "A boy brags about his steak dinner, causing strange beasts to follow him home.",
                'book_cover' => NULL
            ],
            [
                'id' => 54,
                'title' => "The Strange Shirt Spot",
                'title_sort' => "Strange Shirt Spot",
                'year_published' => 2011,
                'description' => "A boy gets dirt on himself, to his mother's dismay, so he tries to get it off but fails.",
                'book_cover' => NULL
            ],
            [
                'id' => 55,
                'title' => "The Great Henry McBride",
                'title_sort' => "Great Henry McBride",
                'year_published' => 2011,
                'description' => "A boy dreams of having five jobs, all at once.",
                'book_cover' => NULL
            ]
        ];
    }

    public function run(): void
    {
        DB::table('books')->insert(static::rows());
    }
}
