<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StorySeeder extends Seeder
{
    /**
     * Every story, linked to the published book that contains it.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function rows(): array
    {
        return [
            [
                'id' => 1,
                'title' => "And to Think That I Saw It on Mulberry Street",
                'description' => "Marco watches the sight and sounds of people and vehicles traveling along Mulberry Street and dreams up an elaborate story to tell to his father at the end of his walk.",
                'book_id' => 1
            ],
            [
                'id' => 2,
                'title' => "The 500 Hats of Bartholomew Cubbins",
                'description' => "In the kingdom of Didd, King Derwin is riding through a street past Bartholomew Cubbins, a poor boy in the market. Bartholomew removes his hat, according to the laws, but another hat mysteriously appears; when he attempts to remove this one too, another one appears again, and this continues, even as he removes more and more hats, each growing in extravagance and beauty.",
                'book_id' => 2
            ],
            [
                'id' => 3,
                'title' => "The King's Stilts",
                'description' => "The story of King Bertram of Binn, who dedicates himself to safeguarding his kingdom, which has a precarious existence. It is surrounded by water, which is held back from flooding the land by a ring of dike trees, which are in turn subject to attack from flocks of nizzards. To protect the kingdom, a legion of Patrol Cats is organized to keep the nizzards at bay, and King Bertram sees to their care personally.",
                'book_id' => 3
            ],
            [
                'id' => 4,
                'title' => "Horton Hatches the Egg",
                'description' => "An elephant named Horton is convinced by an irresponsible bird named Mayzie to sit on her egg while she takes a short break, which proves to last for months.",
                'book_id' => 4
            ],
            [
                'id' => 5,
                'title' => "McElligot's Pool",
                'description' => "A Caldecott Honor Book. A boy named Marco is ridiculed for fishing in a small, polluted pool, and tries to justify himself by imagining the fish he might catch.",
                'book_id' => 5
            ],
            [
                'id' => 6,
                'title' => "Thidwick the Big-Hearted Moose",
                'description' => "Thidwick, a moose who lives in a herd \"about sixty or more\", accepts a bug living on his antlers for free, who tells a spider of the free housing, and both accept a \"Zinn-a-zu\" bird, and this leads to a whole host of freeloaders taking up residence.",
                'book_id' => 6
            ],
            [
                'id' => 7,
                'title' => "Bartholomew and the Oobleck",
                'description' => "A Caldecott Honor Book. Bartholomew must rescue his kingdom from a sticky substance called oobleck. ",
                'book_id' => 7
            ],
            [
                'id' => 8,
                'title' => "If I Ran the Zoo",
                'description' => "Gerald McGrew visits a zoo and finds that the animals are \"not good enough\" and describes how he would run the zoo. He would let all of the current animals free and find new, more bizarre and exotic ones.",
                'book_id' => 8
            ],
            [
                'id' => 9,
                'title' => "The Big Brag",
                'description' => "A rabbit and a bear, both boast that they are the \"best of the beasts\", because of the range of their hearing and smelling abilities, respectively.",
                'book_id' => 15
            ],
            [
                'id' => 10,
                'title' => "Gertrude McFuzz",
                'description' => "The \"girl-bird\" Gertrude McFuzz, has a small, plain tail and envies Lolla-Lee-Lou, who has two tail feathers.",
                'book_id' => 15
            ],
            [
                'id' => 11,
                'title' => "Yertle the Turtle",
                'description' => "Unsatisfied with the stone that serves as his throne, the king turtle commands the other turtles to stack themselves beneath him so that he can see further and expand his kingdom.",
                'book_id' => 15
            ],
            [
                'id' => 12,
                'title' => "Scrambled Eggs Super!",
                'description' => "A young boy named Peter T. Hooper spins a tale of an incredible meal he created by harvesting the eggs of fantastically exotic birds.",
                'book_id' => 9
            ],
            [
                'id' => 13,
                'title' => "Horton Hears a Who!",
                'description' => "Horton the Elephant of the Jungle of Nool hears a small speck of dust talking to him. The speck of dust is actually a tiny planet, home to a city called Who-ville, inhabited by microscopic-sized inhabitants known as Whos and led by a character known as the Mayor.",
                'book_id' => 10
            ],
            [
                'id' => 14,
                'title' => "On Beyond Zebra!",
                'description' => "The young narrator, not content with the confines of the ordinary alphabet, invents additional letters beyond Z, with a fantastic creature corresponding to each new letter.",
                'book_id' => 11
            ],
            [
                'id' => 15,
                'title' => "If I Ran the Circus",
                'description' => "Behind Mr. Sneelock's ramshackle store, there's an empty lot. Little Morris McGurk is convinced that if he could just clear out the rusty cans, the dead tree, and the old cars, nothing would prevent him from using the lot for the amazing, world-beating, Circus McGurkus.",
                'book_id' => 12
            ],
            [
                'id' => 16,
                'title' => "The Cat in the Hat",
                'description' => "The Cat in the Hat brings his companions, Thing One and Thing Two, to a household of two young children one rainy day. Chaos ensues while the children wonder how they are going to explain what happens to their mother.",
                'book_id' => 13
            ],
            [
                'id' => 17,
                'title' => "How the Grinch Stole Christmas!",
                'description' => "The Grinch, a bitter, cave-dwelling creature tries to steal everything related to Christmas by impersonating Santa Claus.",
                'book_id' => 14
            ],
            [
                'id' => 18,
                'title' => "The Cat in the Hat Comes Back",
                'description' => "The Cat in the Hat returns and while he leaves Thing One and Thing Two at home, he does bring along Little Cat A nested inside his hat. Little Cat A doffs his hat to reveal Little Cat B, who in turn reveals C, and so on down to the microscopic Little Cat Z. Together they try to get rid of a pink ring that has spread from the bathtub to the dress, to the wall, into some shoes, and finally out onto the snow where they work to get rid of it.",
                'book_id' => 16
            ],
            [
                'id' => 19,
                'title' => "Happy Birthday to You!",
                'description' => "Deals with a fantastic land, called Katroo, where the Birthday Bird throws everyone an amazing party on their special day.",
                'book_id' => 17
            ],
            [
                'id' => 20,
                'title' => "One Fish Two Fish Red Fish Blue Fish",
                'description' => "A simple rhyming book for learner readers, that has a freewheeling plot about a boy and a girl, and the many amazing creatures they have for friends and pets.",
                'book_id' => 18
            ],
            [
                'id' => 21,
                'title' => "Green Eggs and Ham",
                'description' => "Sam-I-am consistently pesters an unnamed character (who is also the narrator) to try green eggs and ham. ",
                'book_id' => 19
            ],
            [
                'id' => 22,
                'title' => "The Sneetches",
                'description' => "Because the star-bellied sneetches are being prejudicial to the plain-bellied Sneetches, a \"fix-it-up chappie\" named Sylvester McMonkey McBean appears and offers the Sneetches without stars a chance to have them by going through his Star-On Machine.",
                'book_id' => 20
            ],
            [
                'id' => 23,
                'title' => "The Zax",
                'description' => "A North-going Zax and a South-going Zax meet face to face in the Prairie of Prax. They refuse to move out of the way for one another and end up staying there.",
                'book_id' => 20
            ],
            [
                'id' => 24,
                'title' => "Too Many Daves",
                'description' => "A mother, Mrs. McCave, who named all 23 of her sons Dave and has trouble telling them apart.",
                'book_id' => 20
            ],
            [
                'id' => 25,
                'title' => "What Was I Scared Of?",
                'description' => "The tale of a character who repeatedly meets up with an empty pair of pale-green pants and has to learn to accept them.",
                'book_id' => 20
            ],
            [
                'id' => 26,
                'title' => "Dr. Seuss's Sleep Book",
                'description' => "A small bug yawn spreads contagiously and though various creatures, including the Foona Lagoona Baboona, the Collapsable Frink, the Chippendale Mupp, The Offt, and the Krandles.",
                'book_id' => 21
            ],
            [
                'id' => 27,
                'title' => "Dr. Seuss's ABC",
                'description' => "An alphabet book which features many strange creatures from the Aunt Annie's Alligator to the Zizzer-Zazzer-Zuzz.",
                'book_id' => 22
            ],
            [
                'id' => 28,
                'title' => "Hop on Pop",
                'description' => "Hop on Pop provides simple rhymes to help beginner reading, such as a character named Pat who sits on a hat, a cat, a bat and must not sit on that (which is a cactus).",
                'book_id' => 23
            ],
            [
                'id' => 29,
                'title' => "Fox in Socks",
                'description' => "Mr. Fox challenges Mr. Knox with rhyming tongue-twisters, which begins to get on Knox's nerves.",
                'book_id' => 24
            ],
            [
                'id' => 30,
                'title' => "I Had Trouble in Getting to Solla Sollew",
                'description' => "A tale of a young person who discovers the \"troubles\" of life and wishes to escape them.",
                'book_id' => 25
            ],
            [
                'id' => 31,
                'title' => "The Foot Book",
                'description' => "Introduces many different creatures with different feet.",
                'book_id' => 26
            ],
            [
                'id' => 32,
                'title' => "I Can Lick 30 Tigers Today!",
                'description' => "The title story concerns a boy who brags that he can fight 30 tigers and win.",
                'book_id' => 27
            ],
            [
                'id' => 33,
                'title' => "King Looie Katz",
                'description' => "King Looie boasts about his royal tail and insists it be carried around. Soon, all cats in the kingdom are carrying tails!",
                'book_id' => 27
            ],
            [
                'id' => 34,
                'title' => "The Glunk That Got Thunk",
                'description' => "An imaginative young cat thinks up a huge creature called a Glunk. She tries to 'un-thunk' the Glunk, but learns it will take teamwork to rid themselves of him!",
                'book_id' => 27
            ],
            [
                'id' => 35,
                'title' => "Mr. Brown Can Moo! Can You?: Dr. Seuss's Book of Wonderful Noises!",
                'description' => "The book shows the sounds \"Mr. Brown\" can make, such as a cow's \"moo\", a frying pan's \"sizzle\", and a hippo's \"grum\".",
                'book_id' => 28
            ],
            [
                'id' => 36,
                'title' => "The Lorax",
                'description' => "The Lorax chronicles the plight of the environment and the Lorax (a mossy, bossy man-like creature resembling an emperor tamarin), who speaks for the trees against the greedy Once-ler.",
                'book_id' => 29
            ],
            [
                'id' => 37,
                'title' => "Marvin K. Mooney Will You Please Go Now!",
                'description' => "Marvin K. Mooney is asked to leave in many ways.",
                'book_id' => 30
            ],
            [
                'id' => 38,
                'title' => "Did I Ever Tell You How Lucky You Are?",
                'description' => "Discusses an amusing litany of terrible predicaments which could befall a person, with the repeated admonishment that \"you're really quite lucky\".",
                'book_id' => 31
            ],
            [
                'id' => 39,
                'title' => "The Shape of Me and Other Stuff",
                'description' => "Explores the adventures of two kids and their journey to learn about all the shapes and sizes that make up our world.",
                'book_id' => 32
            ],
            [
                'id' => 40,
                'title' => "There's a Wocket in My Pocket!",
                'description' => "A little boy talks about what strange creatures live in his house, such as the Yeps on the steps, the Nooth Grush on his toothbrush, the Yottle in the bottle and the Jertain in the curtain.",
                'book_id' => 33
            ],
            [
                'id' => 41,
                'title' => "Oh, the Thinks You Can Think!",
                'description' => "About the many amazing 'thinks' one can think and the endless possibilities and dreams that imagination can create.",
                'book_id' => 34
            ],
            [
                'id' => 42,
                'title' => "I Can Read with My Eyes Shut!",
                'description' => "The Cat in the Hat shows a Young Cat the fun he can get out of reading.",
                'book_id' => 35
            ],
            [
                'id' => 43,
                'title' => "Oh Say Can You Say?",
                'description' => "A collection of 25 tongue-twisters such as \"Oh my brothers! Oh my sisters! These are Terrible Tongue Twisters!\"",
                'book_id' => 36
            ],
            [
                'id' => 44,
                'title' => "Hunches in Bunches",
                'description' => "A boy is approached by numerous strange creatures with enormous gloved hats on their heads. Each \"hunch\" points out a different possible course of action with some even contradicting themselves.",
                'book_id' => 37
            ],
            [
                'id' => 45,
                'title' => "The Butter Battle Book",
                'description' => "The conflict between the Yooks and the Zooks over which side of bread to spread butter on leads to an arms race, each competing to make bigger and nastier weapons to outdo the other, which results in the threat of mutual assured destruction.",
                'book_id' => 38
            ],
            [
                'id' => 46,
                'title' => "You're Only Old Once!",
                'description' => "An old man journeys through a clinic and sees its inefficiency.",
                'book_id' => 39
            ],
            [
                'id' => 47,
                'title' => "Oh, the Places You'll Go!",
                'description' => "The book concerns the journey of life and its challenges.",
                'book_id' => 40
            ],
            [
                'id' => 48,
                'title' => "Daisy-Head Mayzie",
                'description' => "The book is about a schoolgirl named Mayzie who one day suddenly sprouts a bright yellow daisy from her head. This makes her famous and she starts to miss her normal life.",
                'book_id' => 41
            ],
            [
                'id' => 49,
                'title' => "The Bippolo Seed",
                'description' => "A duck finds a rare seed that can grant wishes, but a cat tells him to wish for more than he needs.",
                'book_id' => 42
            ],
            [
                'id' => 50,
                'title' => "The Rabbit, the Bear, and the Zinniga-Zanniga",
                'description' => "A rabbit escapes being eaten by convincing the bear that he has a rare but serious disorder.",
                'book_id' => 42
            ],
            [
                'id' => 51,
                'title' => "Gustav, the Goldfish",
                'description' => "A boy overfeeds a goldfish, causing it to grow until it fills a cellar.",
                'book_id' => 42
            ],
            [
                'id' => 52,
                'title' => "Tadd and Todd",
                'description' => "Two identical twins don't like being the same, so they try to be different by enhancing their looks but fail.",
                'book_id' => 42
            ],
            [
                'id' => 53,
                'title' => "Steak for Supper",
                'description' => "A boy brags about his steak dinner, causing strange beasts to follow him home.",
                'book_id' => 42
            ],
            [
                'id' => 54,
                'title' => "The Strange Shirt Spot",
                'description' => "A boy gets dirt on himself, to his mother's dismay, so he tries to get it off but fails.",
                'book_id' => 42
            ],
            [
                'id' => 55,
                'title' => "The Great Henry McBride",
                'description' => "A boy dreams of having five jobs, all at once.",
                'book_id' => 42
            ],
            [
                'id' => 56,
                'title' => "Horton and the Kwuggerbug",
                'description' => "A tiny Kwuggerbug promises Horton half of the Beezlenuts if he carries him to the tree, then tries to keep them all for himself.",
                'book_id' => 43
            ],
            [
                'id' => 57,
                'title' => "Marco Comes Late",
                'description' => "Marco arrives late for school and tells his teacher, Miss Block, a wild excuse about a bird that laid an egg on his books.",
                'book_id' => 43
            ],
            [
                'id' => 58,
                'title' => "How Officer Pat Saved the Whole Town",
                'description' => "Officer Pat imagines how one small mishap could grow into a disaster for the whole town, and stops it before it starts.",
                'book_id' => 43
            ],
            [
                'id' => 59,
                'title' => "The Hoobub and the Grinch",
                'description' => "A Grinch talks a Hoobub into paying for a piece of green string, convincing him it is better than the sun.",
                'book_id' => 43
            ]
        ];
    }

    public function run(): void
    {
        DB::table('stories')->insert(static::rows());
    }
}
