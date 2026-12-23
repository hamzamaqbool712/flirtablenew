<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\ContactProfile;
use App\Models\Interest;
use App\Models\LegalPage;
use App\Models\Payment;
use App\Models\PremiumPackage;
use App\Models\SiteSetting;
use App\Models\Story;
use App\Models\StoryCategory;
use App\Models\Submission;
use App\Models\User;
use App\Models\UserPurchase;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Romance', 'Relationships', 'Dating', 'Meaningful conversations', 'Travel', 'Movies', 'Music', 'Books', 'Lifestyle', 'Friendship', 'Long-distance connection', 'Advice'] as $interest) {
            Interest::firstOrCreate(['slug' => Str::slug($interest)], ['name' => $interest]);
        }
        $author = User::firstOrCreate(['email' => 'editorial@example.invalid'], ['name' => 'Editorial Desk', 'password' => Str::random(64), 'is_admin' => true]);
        $author->forceFill(['is_admin' => true])->save();
        User::updateOrCreate(['email' => 'admin@vibestories.test'], ['name' => 'VibeStories Admin', 'password' => 'VibeAdmin!2026', 'is_admin' => true]);
        foreach ([
            ['Emily Carter', 'United States', 'Story lover, good conversations and new friends.', 'whatsapp', 'photos/contact-1.webp'],
            ['James Wilson', 'United Kingdom', 'Curious, open-minded and always up for a chat.', 'phone', 'photos/contact-2.webp'],
            ['Sophie Miller', 'Canada', 'Creative soul who enjoys meaningful chats.', 'whatsapp', 'photos/contact-3.webp'],
            ['Daniel Brooks', 'United States', 'Avid reader, traveler and great conversationalist.', 'phone', 'photos/contact-4.webp'],
            ['Olivia Reed', 'Canada', 'Friendly, positive and always up for new stories.', 'whatsapp', 'photos/contact-5.webp'],
            ['Liam Harris', 'United Kingdom', 'Here to meet like-minded people and share stories.', 'phone', 'photos/contact-6.webp'],
        ] as [$name, $country, $bio, $method, $image]) {
            $demo = User::firstOrCreate(['email' => Str::slug($name).'@directory.example.invalid'], ['name' => $name, 'password' => Str::random(64)]);
            ContactProfile::updateOrCreate(['user_id' => $demo->id], ['display_name' => $name, 'country' => $country, 'country_code' => $country === 'Canada' ? 'CA' : ($country === 'United Kingdom' ? 'GB' : 'US'), 'bio' => $bio, 'profile_image' => $image, 'availability_status' => 'online', 'show_in_directory' => true, 'consent_given_at' => now(), 'whatsapp_enabled' => true, 'phone_enabled' => true, 'whatsapp_number' => '+1555000'.str_pad((string) $demo->id, 4, '0', STR_PAD_LEFT), 'phone_number' => '+1555000'.str_pad((string) $demo->id, 4, '0', STR_PAD_LEFT)]);
        }
        foreach ([
            ['Romance', 'Heartfelt stories about love, attraction, and unforgettable moments.', 'c1'],
            ['Dating', 'Real experiences, first dates, and everything that comes with getting to know someone.', 'c2'],
            ['Confessions', 'Honest, personal confessions people rarely say out loud.', 'c3'],
            ['Relationships', 'The ups, downs, and real-life lessons from modern relationships.', 'c4'],
            ['Adult Advice', 'Open, judgment-free advice on love, dating, intimacy, and personal life.', 'c5'],
            ['Long-Distance Love', 'Stories of love, trust, and keeping the connection strong across the miles.', 'c6'],
            ['Marriage', 'Long-term love, intimacy, and rediscovery.', 'marriage'],
            ['Encounters', 'Memorable meetings that leave a lasting impression.', 'encounters'],
            ['Discovery', 'Exploring curiosity and self-awareness.', 'discovery'],
            ['Connection', 'Stories about chemistry, trust, and deepening bonds.', 'connection'],
        ] as [$name,$description,$photo]) {
            $categories[$name] = Category::firstOrCreate(['slug' => Str::slug($name)], compact('name', 'description', 'photo'));
        }
        foreach ([['Starter', 499, 7], ['Reader', 1299, 30], ['Lifetime', 9900, null]] as [$name,$cents,$days]) {
            PremiumPackage::firstOrCreate(compact('name'), compact('cents', 'days'));
        }
        SiteSetting::firstOrCreate(['name' => 'video_url'], ['value' => '']);
        foreach ([
            'guidelines' => ['Community Guidelines', ''],
            'terms' => ['Terms of Use', ''],
            'privacy' => ['Privacy Policy', ''],
            'age' => ['18+ Policy', ''],
            'safety' => ['Report a safety concern', ''],
            'video' => ['Join Video Calls', ''],
            'updates' => ['Community updates', ''],
            'news-guidelines' => ['New Story Submission Guidelines and Tips', ''],
            'news-writing' => ['How to Write Authentic, Engaging Relationship Stories', ''],
            'news-favorites' => ['Reader Favorites', ''],
            'news-writers' => ['Meet Our Writers', ''],
        ] as $slug => [$title,$body]) {
            LegalPage::firstOrCreate(compact('slug'), compact('title', 'body') + ['updated_at' => now()->subDays(2 + LegalPage::count() % 7)]);
        }
        $rows = [
            ['hero', 'The Weekend That Changed Everything', 'Romance', 'Elena Brooks', 12, 'Sometimes an unexpected conversation becomes the beginning of something real.', 'I didn’t think much of it at first — just a weekend away with someone I’d grown comfortable with. We’d been friends for years, the kind of friends who could talk about anything, laugh for hours, and always pick up right where we left off.|But something felt different this time. Maybe it was the change of scenery, the slower pace, or the way the conversations started to feel a little more honest, a little more open. By the end of the first night, I realized we were both feeling a shift — a quiet, unmistakable pull toward something more.|It wasn’t a grand gesture or a perfect moment — just two people finally saying out loud what they’d both been feeling for a long time.|The next day, we spent hours talking — really talking. Not just about the easy things, but about what we wanted, what made us happy, and what we’d both been too hesitant to say before. It felt vulnerable, a little scary, and incredibly freeing all at once.|That weekend didn’t just bring us closer. It changed the way we saw each other. What started as a simple getaway became the beginning of a deeper, more honest connection.|We drove home with a shared understanding that this wasn’t just a passing moment. It was a new chapter — one we were both excited to explore, together.'],
            [1, 'A Second Chance at More', 'Romance', 'Elena M.', 11, 'Years after drifting apart, a chance reunion reminds us that some connections never really fade.', 'He was in the same aisle, comparing two tins of tomatoes with the concentration he used to reserve for exams.|I asked whether he still burned the garlic. He handed me a tin and said there was only one way to find out.|This time I wrote my number on the receipt.'],
            [2, 'Building a Deeper Us', 'Relationships', 'Marcus T.', 14, 'A real look at how openness, trust, and curiosity brought new energy into our long-term relationship.', 'We knew each other’s coffee orders by heart. I had no idea she wanted to learn to sail.|On Sunday we took the early bus to the harbor and spent two hours watching the boats come in.|Every week since, we’ve asked each other what we’d learn if we had a free day.'],
            [3, 'The Dinner Conversation', 'Encounters', 'Sophia R.', 9, 'What started as a casual dinner turned into an unexpectedly intimate connection that stayed with me.', 'We were the last two guests at a wedding table and neither of us could dance.|We traded stories about the songs our parents played on long drives. He hummed one I had forgotten.|When the band packed up, we were still singing.'],
            [4, 'Rekindling the Spark', 'Marriage', 'Daniel K.', 13, 'An honest and uplifting story about finding new closeness, even after years together.', 'For our twentieth anniversary we took the bus back to our first flat.|The bakery below it was still there. We bought two buns and sat on the steps, laughing about the impossible rent.|She asked me to walk her home the long way.'],
            [5, 'Curiosity, At Last', 'Discovery', 'Natalie B.', 10, 'Sometimes it takes time, trust, and the right moment to explore a side of yourself you’ve always wondered about.', 'For years I walked past the pottery studio without going inside.|One morning I went in alone and made a cup so crooked that the teacher laughed with me.|It’s the only cup I use now.'],
            [6, 'More Than I Expected', 'Connection', 'James L.', 12, 'A simple getaway, a shift in perspective, and a connection that grew in the most natural way.', 'We missed the last ferry and found ourselves sharing a map on a windy bench.|She traced the coast with her finger and suggested we walk to the next village.|At the harbor there we let the first boat leave without us.'],
            [7, 'A Trip for Two', 'Romance', 'Mia S.', 10, 'A wrong turn brought us to a familiar shore.', 'My father had drawn the map years ago. Half of the roads were gone.|We found the beach at dusk and sent him a photo of our footprints.|His reply came at midnight. That was where he had proposed to Mum.'],
            [8, 'Unspoken Signals', 'Encounters', 'Ana C.', 8, 'A quiet table and an unexpected invitation.', 'I tapped out the rhythm of the piano on the table.|Across the room a stranger tapped the next bar. We both laughed.|At the next song I asked him to dance.'],
            [9, 'The Unexpected Guest', 'Discovery', 'Sam L.', 12, 'A visitor brought back a forgotten promise.', 'He carried a small cardboard box marked summer.|Inside were twenty postcards I had written to him abroad. He had replied to each one without knowing where to send them.|We spent the afternoon reading both sides of the conversation.'],
            [10, 'One More Night', 'Relationships', 'Ada V.', 9, 'Our last evening in Florence stretched into morning.', 'We packed our bags too early and suddenly had a whole night left.|We followed the sound of a violin over the river, stopping for lemon ice on the way.|I remember the music better than any museum.'],
            [11, 'How We Rebuilt Our Connection After a Rough Patch', 'Relationships', 'Lee P.', 6, 'A real story about communication, patience, and finding our way back.', 'We agreed to take one walk together each evening.|At first we talked about the neighbors’ gardens. By Friday we were ready to talk about us.|We still take the same route.'],
            [12, 'I Went on a Date Outside My Comfort Zone', 'Dating', 'Nora J.', 7, 'It wasn’t what I expected — it was better.', 'I usually choose quiet restaurants. This time I suggested a dance class.|We stumbled through every step and ended up facing the mirror instead of each other.|It was the easiest first date I’ve ever had.'],
            [13, 'The Little Things That Keep Us Close, Even Miles Apart', 'Long-Distance Love', 'Maya F.', 5, 'Simple habits that have made our long-distance relationship stronger.', 'I send him a picture of the sky every morning. He sends one back at night.|Some days that is all the conversation we have time for.|I printed the whole year in blue and gold for his birthday.'],
            [14, 'A Cabin, a Storm, and New Feelings', 'Romance', 'Rae G.', 7, 'When the lights went out, we stayed up talking.', 'The storm took the power out just before dinner.|We ate cold pie by candlelight and watched the trees bend toward the lake.|For once we forgot to check the forecast.'],
            [15, 'The Vacation Confession', 'Romance', 'Mira H.', 6, 'One secret finally came out at the lake.', 'I told her I had kept every ticket from our train rides.|She reached for her wallet and showed me the first one.|Neither of us had thought to call those trips dates.'],
            [16, 'More Than Friends', 'Relationships', 'Ari K.', 9, 'A familiar friendship takes a new turn.', 'I knew the minute he asked whether I was free on Friday.|We always met on Fridays. This time he had picked a restaurant and bought flowers.|I bought him flowers too.'],
            [17, 'The Trip That Brought Us Closer', 'Romance', 'Elise T.', 8, 'A spontaneous getaway, a few honest conversations, and a connection that felt impossible to ignore.', 'We drove until the road turned to sand.|I finally told him how scared I was of moving to the city. He admitted he felt the same.|We signed a shorter lease and kept our weekends free.'],
            [18, 'The Night We Finally Talked', 'Relationships', 'Tara W.', 7, 'What started as a casual catch-up turned into a late-night conversation that changed everything between us.', 'I called to ask about a book I had left behind.|We talked until my tea went cold and the streetlights went out.|In the morning we agreed to meet halfway.'],
            [19, 'A Second Chance Weekend', 'Romance', 'Eva D.', 10, 'Years after drifting apart, a chance reunion over a weekend leads to a surprising and unforgettable reconnection.', 'We arrived at the reunion through opposite doors.|In a room full of old friends I recognized his laugh first.|We left through the same door.'],
            ['editor', 'When Comfort Turns to Something More', 'Romance', 'Elena M.', 15, 'What happens when the easy friendship you’ve always counted on starts to feel like something deeper? A warm, honest story about risk, timing, and the kind of connection that can change everything.', 'Every Thursday he saved the seat beside him on the bus. Then his office moved across town.|On the first Thursday without him, I got off two stops early and walked past our old café. He was already there with two cups and a nervous smile.|We could keep the good part, he said. We could skip the bus.'],
            ['c3', 'The Letter I Never Sent', 'Confessions', 'Anonymous', 2, 'An unfinished letter found its reader.', 'I kept the envelope in a cookbook for seven years.|When we moved, I read the letter aloud to my partner for the first time.|We wrote the ending together.'],
            ['c5', 'Making Room for Quiet', 'Adult Advice', 'Jo W.', 3, 'How we learned to ask for time alone.', 'I once took a closed door personally. We talked about it one morning over toast.|We now ask each other how much quiet we need after work.|Giving ourselves that hour has made dinner our favorite time of day.'],
        ];
        foreach ($rows as $i => [$photo,$title,$name,$alias,$minutes,$excerpt,$copy]) {
            $body = '';
            foreach (explode('|', $copy) as $j => $line) {
                $body .= $j === 2 ? '<blockquote>“'.$line.'”</blockquote>' : '<p>'.$line.'</p>';
            }
            $slot = match (true) {
                $i === 0 => 'hero',$photo === 'editor' => 'editor',$i >= 7 && $i <= 10 => 'trend'.($i - 6),$i >= 14 && $i <= 19 => 'related'.$i,default => null
            };
            $category = $categories[$name];
            $story = Story::firstOrCreate(['slug' => Str::slug($title)], compact('title', 'alias', 'body', 'minutes', 'excerpt', 'slot') + ['anonymous' => $alias === 'Anonymous', 'photo' => $i === 0 ? 'lake' : $photo, 'premium' => $photo === 'editor', 'user_id' => $author->id, 'category_id' => $category->id, 'status' => 'published', 'published_at' => now()->subHours($i + 1), 'popularity' => $i >= 11 && $i <= 13 ? 500 - $i : 0]);
            StoryCategory::firstOrCreate(['story_id' => $story->id, 'category_id' => $category->id]);
            $story->seo()->firstOrCreate([], ['seo_title' => $title, 'description' => $excerpt, 'keyword' => $name, 'score' => 80]);
        }
        $demoStories = Story::query()->latest('id')->take(8)->get();
        foreach ($demoStories as $index => $story) {
            Submission::firstOrCreate(['story_id' => $story->id], ['status' => $index < 3 ? 'pending' : 'approved', 'revision' => 1]);
        }
        $readerPackage = PremiumPackage::where('name', 'Reader')->first();
        foreach (User::query()->where('id', '!=', $author->id)->latest('id')->take(6)->get() as $index => $member) {
            $payment = Payment::firstOrCreate(['reference' => 'seed-payment-'.$member->id], ['user_id' => $member->id, 'premium_package_id' => $readerPackage->id, 'cents' => 999, 'status' => $index === 2 ? 'pending' : 'paid']);
            UserPurchase::firstOrCreate(['payment_id' => $payment->id], ['user_id' => $member->id, 'premium_package_id' => $readerPackage->id, 'expires_at' => now()->addDays(30)]);
        }
    }
}
