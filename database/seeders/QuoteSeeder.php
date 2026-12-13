<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuoteSeeder extends Seeder
{
    /**
     * Quotes, each linked to the story it comes from and that story's book.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function rows(): array
    {
        return [
            [
                'text' => "Stop telling such outlandish tales. Stop turning minnows into whales.",
                'book_id' => 1,
                'story_id' => 1
            ],
            [
                'text' => "For I had a story that no one could beat! And to think that I saw it on Mulberry Street!",
                'book_id' => 1,
                'story_id' => 1
            ],
            [
                'text' => "Dig a hole five furlongs deep, Down to where the night snakes creep, Mix and mold the mystic mud, Malber, Balber, Tidder, Tudd.",
                'book_id' => 2,
                'story_id' => 2
            ],
            [
                'text' => "They only say it just \"happened to happen\" and was not very likely to happen again.",
                'book_id' => 2,
                'story_id' => 2
            ],
            [
                'text' => "If he wants to have a bit of fun... sure!... let him have it!",
                'book_id' => 3,
                'story_id' => 3
            ],
            [
                'text' => "I meant what I said And I said what I meant... An elephant's faithful One hundred percent!",
                'book_id' => 4,
                'story_id' => 4
            ],
            [
                'text' => "If a fellow is patient, he might get his wish!",
                'book_id' => 5,
                'story_id' => 5
            ],
            [
                'text' => "There's room there to spare, and I'm happy to share!",
                'book_id' => 6,
                'story_id' => 6
            ],
            [
                'text' => "I think I could find some beasts of a much more un-usual kind",
                'book_id' => 8,
                'story_id' => 8
            ],
            [
                'text' => "Why, this boy never sleeps! No keeper before ever kept what he keeps!",
                'book_id' => 8,
                'story_id' => 8
            ],
            [
                'text' => "No animal lives who is better than I",
                'book_id' => 15,
                'story_id' => 9
            ],
            [
                'text' => "I MUST have a tail just like Lolla-Lee-Lou",
                'book_id' => 15,
                'story_id' => 10
            ],
            [
                'text' => "That one little feather she had as a starter. But now that's enough because now she is smarter.",
                'book_id' => 15,
                'story_id' => 10
            ],
            [
                'text' => "But down at the bottom we, too, should have rights.",
                'book_id' => 15,
                'story_id' => 11
            ],
            [
                'text' => "And so I decided that, just for a change, I'd scramble a new kind of egg on the range.",
                'book_id' => 9,
                'story_id' => 12
            ],
            [
                'text' => "So, open your mouth, lad! For every voice counts!",
                'book_id' => 10,
                'story_id' => 13
            ],
            [
                'text' => "A person's a person no matter how small.",
                'book_id' => 10,
                'story_id' => 13
            ],
            [
                'text' => "It's high time you were shown that you really don't know all there is to be known.",
                'book_id' => 11,
                'story_id' => 14
            ],
            [
                'text' => "The World's Greatest Show on the face of the earth",
                'book_id' => 12,
                'story_id' => 15
            ],
            [
                'text' => "Without a good wink-hood a Hoodwink can't wink good",
                'book_id' => 12,
                'story_id' => 15
            ],
            [
                'text' => "We looked! Then we saw him step in on the mat!",
                'book_id' => 13,
                'story_id' => 16
            ],
            [
                'text' => "It is fun to have fun but you have to know how",
                'book_id' => 13,
                'story_id' => 16
            ],
            [
                'text' => "Your mother will not mind at all if I do",
                'book_id' => 13,
                'story_id' => 16
            ],
            [
                'text' => "I know it is wet and the sun is not sunny. But we can have a lot of good fun that is funny. ",
                'book_id' => 13,
                'story_id' => 16
            ],
            [
                'text' => "Maybe Christmas, he thought, doesn't come from a store",
                'book_id' => 14,
                'story_id' => 17
            ],
            [
                'text' => "I MUST find some way to stop Christmas from coming!",
                'book_id' => 14,
                'story_id' => 17
            ],
            [
                'text' => "Now, don't ask me what Voom is. I never will know.",
                'book_id' => 16,
                'story_id' => 18
            ],
            [
                'text' => "This was no time for games. There was work to be done.",
                'book_id' => 16,
                'story_id' => 18
            ],
            [
                'text' => "The thing that takes spots off a dress is a wall.",
                'book_id' => 16,
                'story_id' => 18
            ],
            [
                'text' => "If you ever have spots, now and then, I will be very happy to come here again.",
                'book_id' => 16,
                'story_id' => 18
            ],
            [
                'text' => "From here to there, funny things are everywhere.",
                'book_id' => 18,
                'story_id' => 20
            ],
            [
                'text' => "If you never did, you should. These things are fun and fun is good.",
                'book_id' => 18,
                'story_id' => 20
            ],
            [
                'text' => "Today is gone. Today was fun. Tomorrow is another one.",
                'book_id' => 18,
                'story_id' => 20
            ],
            [
                'text' => "Oh me! Oh my! What a lot of funny things go by.",
                'book_id' => 18,
                'story_id' => 20
            ],
            [
                'text' => "I would not like them here or there. I would not like them anywhere.",
                'book_id' => 19,
                'story_id' => 21
            ],
            [
                'text' => "Try them! Try them! And you may. Try them and you may, I say.",
                'book_id' => 19,
                'story_id' => 21
            ],
            [
                'text' => "You might think such a thing wouldn't matter at all.",
                'book_id' => 20,
                'story_id' => 22
            ],
            [
                'text' => "I never, he said, take a step to one side.",
                'book_id' => 20,
                'story_id' => 23
            ],
            [
                'text' => "Never budge! That's my rule. Never budge in the least!",
                'book_id' => 20,
                'story_id' => 23
            ],
            [
                'text' => "But she didn't do it. And now it's too late.",
                'book_id' => 20,
                'story_id' => 24
            ],
            [
                'text' => "I have never been afraid of anything. Not very.",
                'book_id' => 20,
                'story_id' => 25
            ],
            [
                'text' => "I said, and said, and said those words. I said them. But I lied them.",
                'book_id' => 20,
                'story_id' => 25
            ],
            [
                'text' => "And I began to see That I was just as strange to them As they were strange to me!",
                'book_id' => 20,
                'story_id' => 25
            ],
            [
                'text' => "It just take one yawn to start other yawns off.",
                'book_id' => 21,
                'story_id' => 26
            ],
            [
                'text' => "Jerry Jordan's jelly jar and jam begin that way.",
                'book_id' => 22,
                'story_id' => 27
            ],
            [
                'text' => "I am a Zizzer-Zazzer-Zuzz as you can plainly see.",
                'book_id' => 22,
                'story_id' => 27
            ],
            [
                'text' => "Dad is sad. Very, Very sad. He had a bad day. What a day Dad had!",
                'book_id' => 23,
                'story_id' => 28
            ],
            [
                'text' => "FATHER MOTHER SISTER BROTHER That one is my other brother.",
                'book_id' => 23,
                'story_id' => 28
            ],
            [
                'text' => "Who sews whose socks? Sue sews Sue's socks.",
                'book_id' => 24,
                'story_id' => 29
            ],
            [
                'text' => "They call it a tweetle beetle puddle paddle battle.",
                'book_id' => 24,
                'story_id' => 29
            ],
            [
                'text' => "Now my troubles are going to have troubles with me!",
                'book_id' => 25,
                'story_id' => 30
            ],
            [
                'text' => "I learned there are troubles of more than one kind.",
                'book_id' => 25,
                'story_id' => 30
            ],
            [
                'text' => "Where they never have troubles! At least, very few.",
                'book_id' => 25,
                'story_id' => 30
            ],
            [
                'text' => "Now I really don't see Why troubles like this have to happen to me!",
                'book_id' => 25,
                'story_id' => 30
            ],
            [
                'text' => "Oh, how many feet you meet!",
                'book_id' => 26,
                'story_id' => 31
            ],
            [
                'text' => "Feet in the morning feet at night",
                'book_id' => 26,
                'story_id' => 31
            ],
            [
                'text' => "I'll beat you up right after lunch.",
                'book_id' => 27,
                'story_id' => 32
            ],
            [
                'text' => "All cats have been more grown-up. They're all more demo-catic.",
                'book_id' => 27,
                'story_id' => 33
            ],
            [
                'text' => "I've got to think up bigger things",
                'book_id' => 27,
                'story_id' => 34
            ],
            [
                'text' => "And it's very, very hard to make a noise like that.",
                'book_id' => 28,
                'story_id' => 35
            ],
            [
                'text' => "I speak for the trees, for the trees have no tongues",
                'book_id' => 29,
                'story_id' => 36
            ],
            [
                'text' => "Grow a forest. Protect it from axes that hack.",
                'book_id' => 29,
                'story_id' => 36
            ],
            [
                'text' => "Unless someone like you cares a whole awful lot, nothing is going to get better. It's not.",
                'book_id' => 29,
                'story_id' => 36
            ],
            [
                'text' => "I am the Lorax. I speak for the trees.",
                'book_id' => 29,
                'story_id' => 36
            ],
            [
                'text' => "You can go by foot. You can go by cow.",
                'book_id' => 30,
                'story_id' => 37
            ],
            [
                'text' => "Just go. Go. GO! I don't care how.",
                'book_id' => 30,
                'story_id' => 37
            ],
            [
                'text' => "You ought to be thankful, a whole heaping lot",
                'book_id' => 31,
                'story_id' => 38
            ],
            [
                'text' => "Some people are much more… oh, ever so much more… oh, muchly much-much more unlucky than you!",
                'book_id' => 31,
                'story_id' => 38
            ],
            [
                'text' => "Just tell yourself, Duckie, you're really quite lucky!",
                'book_id' => 31,
                'story_id' => 38
            ],
            [
                'text' => "I say, 'HOORAY for the shapes we're in!'",
                'book_id' => 32,
                'story_id' => 39
            ],
            [
                'text' => "The shape of you the shape of me the shape of everything I see",
                'book_id' => 32,
                'story_id' => 39
            ],
            [
                'text' => "There's a NINK in the SINK",
                'book_id' => 33,
                'story_id' => 40
            ],
            [
                'text' => "Sometimes I feel quite certain there's a Jertain in the curtain.",
                'book_id' => 33,
                'story_id' => 40
            ],
            [
                'text' => "I don't care if you believe it. That's the kind of house I live in. And I hope we never leave it.",
                'book_id' => 33,
                'story_id' => 40
            ],
            [
                'text' => "Oh, the things you can think up if only you try!",
                'book_id' => 34,
                'story_id' => 41
            ],
            [
                'text' => "Think left and think right and think low and think high. ",
                'book_id' => 34,
                'story_id' => 41
            ],
            [
                'text' => "Think and wonder. Wonder and think.",
                'book_id' => 34,
                'story_id' => 41
            ],
            [
                'text' => "That's why I tell you to keep your eyes wide. Keep them wide open… at least on one side.",
                'book_id' => 35,
                'story_id' => 42
            ],
            [
                'text' => "If you keep your eyes open enough, oh, the stuff you will learn! The most wonderful stuff!",
                'book_id' => 35,
                'story_id' => 42
            ],
            [
                'text' => "You'll miss the best things if you keep your eyes shut.",
                'book_id' => 35,
                'story_id' => 42
            ],
            [
                'text' => "The more that you learn, the more places you'll go.",
                'book_id' => 35,
                'story_id' => 42
            ],
            [
                'text' => "When the drops stop dropping then the storm starts stopping.",
                'book_id' => 36,
                'story_id' => 43
            ],
            [
                'text' => "The words in this book ar all phooey.",
                'book_id' => 36,
                'story_id' => 43
            ],
            [
                'text' => "We argued and we barg-barged! We decided what to do.",
                'book_id' => 37,
                'story_id' => 44
            ],
            [
                'text' => "My trouble was I had a mind. But I couldn't make it up.",
                'book_id' => 37,
                'story_id' => 44
            ],
            [
                'text' => "I'll butter-side-up you to small smithereens!",
                'book_id' => 38,
                'story_id' => 45
            ],
            [
                'text' => "Every Book eats his bread with the butter side down!",
                'book_id' => 38,
                'story_id' => 45
            ],
            [
                'text' => "Just why are you here? You're not feeling your best",
                'book_id' => 39,
                'story_id' => 46
            ],
            [
                'text' => "You're in pretty good shape for the shape you are in!",
                'book_id' => 39,
                'story_id' => 46
            ],
            [
                'text' => "And will you succeed? Yes! You will indeed!",
                'book_id' => 40,
                'story_id' => 47
            ],
            [
                'text' => "Today is your day!You're off to great places! You're off and away!",
                'book_id' => 40,
                'story_id' => 47
            ],
            [
                'text' => "You have brains in your head. You have feet in your shoes. You can steer yourself any direction you choose.",
                'book_id' => 40,
                'story_id' => 47
            ],
            [
                'text' => "And when things start to happen, don't worry. Don't stew. Just go right along. You'll start happening too.",
                'book_id' => 40,
                'story_id' => 47
            ],
            [
                'text' => "I'm sorry to say so, but, sadly, it's true that Bang-ups and Hang-ups can happen to you.",
                'book_id' => 40,
                'story_id' => 47
            ],
            [
                'text' => "Waiting for a train to go or a bus to come, or a plane to go or the mail to come, or the rain to go or the phone to ring, or the snow to snow or waiting around for a Yes or No or waiting for their hair to grow.",
                'book_id' => 40,
                'story_id' => 47
            ],
            [
                'text' => "And YOU are the guy who'll decide where to go.",
                'book_id' => 40,
                'story_id' => 47
            ],
            [
                'text' => "Your mountain is waiting. So… get on your way!",
                'book_id' => 40,
                'story_id' => 47
            ],
            [
                'text' => "A dream had led her far astray. That was the price she had to pay.",
                'book_id' => 41,
                'story_id' => 48
            ],
            [
                'text' => "What is money without friends?",
                'book_id' => 41,
                'story_id' => 48
            ],
            [
                'text' => "I just have to wish, and my wishes will grow.",
                'book_id' => 42,
                'story_id' => 49
            ],
            [
                'text' => "This greedy pair never will find such a wonderful seed again, ever.",
                'book_id' => 42,
                'story_id' => 49
            ],
            [
                'text' => "A bit of Quick-Thinking counts much more than size!",
                'book_id' => 42,
                'story_id' => 50
            ],
            [
                'text' => "If you feed him a lot, Then something might happen!",
                'book_id' => 42,
                'story_id' => 51
            ],
            [
                'text' => "Cause something might happen. And now I know what!",
                'book_id' => 42,
                'story_id' => 51
            ],
            [
                'text' => "They were alike As two peas in a pod.",
                'book_id' => 42,
                'story_id' => 52
            ],
            [
                'text' => "If this one is that one, or that one is this one, Or which one is what one, or what one is who!",
                'book_id' => 42,
                'story_id' => 52
            ],
            [
                'text' => "I guess that I sometimes get thinking-out-load.",
                'book_id' => 42,
                'story_id' => 53
            ],
            [
                'text' => "I don't talk when I walk, 'cause I've buttoned my lips",
                'book_id' => 42,
                'story_id' => 53
            ],
            [
                'text' => "But please, in the future, STAY OUT OF THE DIRT!",
                'book_id' => 42,
                'story_id' => 54
            ],
            [
                'text' => "A fellow should pick the best job that he can.",
                'book_id' => 42,
                'story_id' => 55
            ],
            [
                'text' => "The best job is dreaming, with no work at all.",
                'book_id' => 42,
                'story_id' => 55
            ]
        ];
    }

    public function run(): void
    {
        DB::table('quotes')->insert(static::rows());
    }
}
