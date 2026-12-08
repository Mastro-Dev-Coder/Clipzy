<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Video;
use App\Models\Sound;
use App\Models\Tag;
use App\Models\Comment;
use App\Models\VideoLike;
use App\Models\AppSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Process;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🎭 Creazione dati demo...');

        $this->createAvatars();
        $this->createUsers();
        $this->generateDemoVideos();
        $this->createSounds();
        $this->createReels();
        $this->createTagsAndAssign();
        $this->createFollows();
        $this->createLikes();
        $this->createComments();

        $this->command->info('✅ Demo data creati con successo!');
        $this->command->info('   Utenti: ' . User::count());
        $this->command->info('   Video: ' . Video::count());
        $this->command->info('   Sounds: ' . Sound::count());
        $this->command->info('   Tags: ' . Tag::count());
        $this->command->info('   Commenti: ' . Comment::count());
    }

    private function createAvatars(): void
    {
        $this->command->info('📸 Creazione avatar...');
        $avatarsDir = storage_path('app/public/avatars');
        $font = 'C\\\\:/Windows/Fonts/arial.ttf';

        $users = [
            ['name' => 'Sofia Romano',    'color' => '#f43f5e'],
            ['name' => 'Marco Bianchi',   'color' => '#3b82f6'],
            ['name' => 'Giulia Ferrari',  'color' => '#a855f7'],
            ['name' => 'Luca Ricci',      'color' => '#22c55e'],
            ['name' => 'Alessia Marino',  'color' => '#f59e0b'],
            ['name' => 'Davide Conti',    'color' => '#06b6d4'],
            ['name' => 'Chiara Greco',    'color' => '#ec4899'],
            ['name' => 'Matteo Costa',    'color' => '#8b5cf6'],
        ];

        foreach ($users as $i => $u) {
            $parts = explode(' ', $u['name']);
            $initials = strtoupper(mb_substr($parts[0], 0, 1) . mb_substr(end($parts), 0, 1));
            $filename = 'demo-' . Str::slug($u['name']) . '.png';
            $path = $avatarsDir . '/' . $filename;

            if (!file_exists($path)) {
                $color = ltrim($u['color'], '#');
                $cmd = sprintf(
                    'ffmpeg -y -f lavfi -i "color=c=0x%s:s=200x200:d=1" -vf "drawtext=text=\'%s\':fontsize=72:fontcolor=white:x=(w-text_w)/2:y=(h-text_h)/2:fontfile=%s" -frames:v 1 "%s" 2>&1',
                    $color,
                    $initials,
                    $font,
                    addslashes($path)
                );
                exec($cmd, $output, $ret);
                if ($ret !== 0 || !file_exists($path)) {
                    $this->command->warn('   ⚠ ffmpeg fallito per ' . $u['name'] . ', provo metodo alternativo');
                    $this->createFallbackAvatar($path, $color, $initials);
                }
            }
        }
    }

    private function createFallbackAvatar(string $path, string $color, string $initials): void
    {
        $img = imagecreatetruecolor(200, 200);
        $r = hexdec(substr($color, 0, 2));
        $g = hexdec(substr($color, 2, 2));
        $b = hexdec(substr($color, 4, 2));
        $bg = imagecolorallocate($img, $r, $g, $b);
        $white = imagecolorallocate($img, 255, 255, 255);
        imagefill($img, 0, 0, $bg);
        imagestring($img, 5, 60, 85, $initials, $white);
        imagepng($img, $path);
        imagedestroy($img);
    }

    private function createUsers(): void
    {
        $this->command->info('👥 Creazione utenti...');
        $avatarsDir = storage_path('app/public/avatars');

        $usersData = [
            [
                'name' => 'Sofia Romano',
                'username' => 'sofia.creates',
                'email' => 'sofia@demo.it',
                'bio' => 'Creator di lifestyle e viaggi 🌍 | Milano 📍 | New videos every week!',
                'avatar' => 'demo-sofia-romano.png',
            ],
            [
                'name' => 'Marco Bianchi',
                'username' => 'marco.beats',
                'email' => 'marco@demo.it',
                'bio' => 'Music producer 🎵 | Beat maker | Collab? DM!',
                'avatar' => 'demo-marco-bianchi.png',
            ],
            [
                'name' => 'Giulia Ferrari',
                'username' => 'giulia.style',
                'email' => 'giulia@demo.it',
                'bio' => 'Fashion & beauty tips ✨ | Roma | Brand ambassador',
                'avatar' => 'demo-giulia-ferrari.png',
            ],
            [
                'name' => 'Luca Ricci',
                'username' => 'luca.fit',
                'email' => 'luca@demo.it',
                'bio' => 'Personal trainer 💪 | Fitness coach | Seguimi per consigli!',
                'avatar' => 'demo-luca-ricci.png',
            ],
            [
                'name' => 'Alessia Marino',
                'username' => 'alessia.food',
                'email' => 'alessia@demo.it',
                'bio' => 'Food blogger 🍝 | Ricette facili e veloci | Napoli',
                'avatar' => 'demo-alessia-marino.png',
            ],
            [
                'name' => 'Davide Conti',
                'username' => 'davide.tech',
                'email' => 'davide@demo.it',
                'bio' => 'Tech reviews 📱 | Gadget lover | ITA tech community',
                'avatar' => 'demo-davide-conti.png',
            ],
            [
                'name' => 'Chiara Greco',
                'username' => 'chiara.art',
                'email' => 'chiara@demo.it',
                'bio' => 'Digital artist 🎨 | Commissioni aperte | Firenze',
                'avatar' => 'demo-chiara-greco.png',
            ],
            [
                'name' => 'Matteo Costa',
                'username' => 'matteo.travel',
                'email' => 'matteo@demo.it',
                'bio' => 'Backpacker 🎒 | 40+ paesi visitati | Travel tips daily',
                'avatar' => 'demo-matteo-costa.png',
            ],
        ];

        $admin = User::updateOrCreate(
            ['email' => 'admin@demo.it'],
            [
                'name' => 'Admin Clipzy',
                'username' => 'admin',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'is_admin' => true,
                'email_verified_at' => now(),
                'bio' => 'Amministratore di Clipzy',
            ]
        );

        foreach ($usersData as $ud) {
            $avatarRel = null;
            $avatarFile = $avatarsDir . '/' . $ud['avatar'];
            if (file_exists($avatarFile)) {
                $avatarRel = 'avatars/' . $ud['avatar'];
            }

            User::updateOrCreate(
                ['email' => $ud['email']],
                [
                    'name' => $ud['name'],
                    'username' => $ud['username'],
                    'password' => bcrypt('password'),
                    'role' => 'creator',
                    'email_verified_at' => now(),
                    'bio' => $ud['bio'],
                    'avatar_path' => $avatarRel,
                ]
            );
        }
    }

    private function generateDemoVideos(): void
    {
        $this->command->info('🎬 Generazione video demo...');
        $videosDir = storage_path('app/public/videos');
        $thumbsDir = storage_path('app/public/thumbnails');
        $font = 'C\\\\:/Windows/Fonts/arial.ttf';

        foreach (glob($videosDir . '/demo-reel-*.mp4') ?: [] as $old) {
            @unlink($old);
        }
        foreach (glob($thumbsDir . '/demo-reel-*.jpg') ?: [] as $old) {
            @unlink($old);
        }

        $oldVideos = Video::where('slug', 'like', 'demo-reel-%')->get();
        foreach ($oldVideos as $oldVideo) {
            $oldVideo->tags()->detach();
            $oldVideo->likes()->delete();
            $oldVideo->comments()->delete();
            $oldVideo->saves()->delete();
            $oldVideo->reposts()->delete();
            $oldVideo->delete();
        }

        $scenes = [
            ['bg' => '#0f172a', 'text' => 'CLIPZY',              'sub' => 'Benvenuto!',            'dur' => 8],
            ['bg' => '#1e1b4b', 'text' => 'MILANO',              'sub' => 'City vibes',            'dur' => 12],
            ['bg' => '#4c1d95', 'text' => 'MUSIC',               'sub' => 'Beat drop',             'dur' => 10],
            ['bg' => '#831843', 'text' => 'FASHION',             'sub' => 'Outfit of the day',      'dur' => 11],
            ['bg' => '#14532d', 'text' => 'FITNESS',             'sub' => 'Workout routine',        'dur' => 9],
            ['bg' => '#78350f', 'text' => 'COOKING',             'sub' => 'Ricetta del giorno',     'dur' => 14],
            ['bg' => '#164e63', 'text' => 'TECH',                'sub' => 'Unboxing gadget',        'dur' => 10],
            ['bg' => '#581c87', 'text' => 'ART',                 'sub' => 'Drawing process',        'dur' => 13],
            ['bg' => '#1e3a5f', 'text' => 'TRAVEL',              'sub' => 'Santorini vibes',        'dur' => 12, 'orient' => 'horizontal'],
            ['bg' => '#3f1d41', 'text' => 'ROMA',                'sub' => 'La dolce vita',          'dur' => 11],
            ['bg' => '#0c4a6e', 'text' => 'NAPOLI',              'sub' => 'Pizza time!',            'dur' => 9],
            ['bg' => '#365314', 'text' => 'NATURE',              'sub' => 'Amalfi Coast',           'dur' => 15, 'orient' => 'horizontal'],
            ['bg' => '#7c2d12', 'text' => 'SUNSET',              'sub' => 'Golden hour',            'dur' => 10, 'orient' => 'horizontal'],
            ['bg' => '#1e1b4b', 'text' => 'NIGHT',               'sub' => 'Aperitivo time',         'dur' => 8],
            ['bg' => '#064e3b', 'text' => 'MOTIVAZIONE',         'sub' => 'Never give up',          'dur' => 12],
            ['bg' => '#701a75', 'text' => 'DANCE',               'sub' => 'New choreo',             'dur' => 10],
            ['bg' => '#1e3a5f', 'text' => 'SPORT',               'sub' => 'Serie A highlights',     'dur' => 11, 'orient' => 'horizontal'],
            ['bg' => '#18181b', 'text' => 'CULTURE',             'sub' => 'Street art',             'dur' => 9],
            ['bg' => '#172554', 'text' => 'TUTORIAL',            'sub' => 'Step by step',           'dur' => 14],
            ['bg' => '#3b0764', 'text' => 'COMEDY',              'sub' => 'Making you laugh',       'dur' => 8],
            ['bg' => '#065f46', 'text' => 'RELAX',               'sub' => 'ASMR vibes',             'dur' => 16],
            ['bg' => '#991b1b', 'text' => 'PASSION',             'sub' => 'Segui i tuoi sogni',     'dur' => 10],
            ['bg' => '#172554', 'text' => 'FRIENDSHIP',          'sub' => 'Squad goals',            'dur' => 9,  'orient' => 'horizontal'],
            ['bg' => '#92400e', 'text' => 'ADVENTURE',           'sub' => 'Road trip',              'dur' => 12, 'orient' => 'horizontal'],
            ['bg' => '#4c1d95', 'text' => 'DREAMS',              'sub' => 'Big things coming',      'dur' => 11],
            ['bg' => '#0f766e', 'text' => 'SUMMER',              'sub' => 'Beach day',              'dur' => 10, 'orient' => 'horizontal'],
            ['bg' => '#be185d', 'text' => 'LOVE',                'sub' => 'Feeling blessed',        'dur' => 8],
            ['bg' => '#1d4ed8', 'text' => 'ENERGY',              'sub' => 'Feel the beat',          'dur' => 9],
            ['bg' => '#b45309', 'text' => 'WORK',                'sub' => 'Hustle mode',            'dur' => 11],
            ['bg' => '#6d28d9', 'text' => 'MAGIC',               'sub' => 'Special moments',        'dur' => 12],
        ];

        foreach ($scenes as $i => $scene) {
            $isHorizontal = ($scene['orient'] ?? 'vertical') === 'horizontal';
            $w = $isHorizontal ? 1024 : 576;
            $h = $isHorizontal ? 576 : 1024;
            $filename = 'demo-reel-' . str_pad($i + 1, 2, '0', STR_PAD_LEFT) . '-' . Str::random(6) . '.mp4';
            $thumbFilename = Str::replaceLast('.mp4', '.jpg', $filename);
            $videoPath = 'videos/' . $filename;
            $thumbPath = 'thumbnails/' . $thumbFilename;
            $fullVideo = $videosDir . '/' . $filename;
            $fullThumb = $thumbsDir . '/' . $thumbFilename;

            if (!file_exists($fullVideo)) {
                $bg = ltrim($scene['bg'], '#');
                $cmd = sprintf(
                    'ffmpeg -y -f lavfi -i "color=c=0x%s:s=%dx%d:d=%d" -vf "drawtext=text=\'%s\':fontsize=64:fontcolor=white:x=(w-text_w)/2:y=(h-text_h)/2-40:fontfile=%s,drawtext=text=\'%s\':fontsize=32:fontcolor=0xBBBBBB:x=(w-text_w)/2:y=(h-text_h)/2+40:fontfile=%s" -c:v libx264 -preset ultrafast -crf 28 -pix_fmt yuv420p -an "%s" 2>&1',
                    $bg, $w, $h, $scene['dur'],
                    $scene['text'], $font,
                    $scene['sub'], $font,
                    addslashes($fullVideo)
                );
                exec($cmd, $output, $ret);
            }

            if (!file_exists($fullThumb) && file_exists($fullVideo)) {
                $thumbCmd = sprintf(
                    'ffmpeg -y -ss 1 -i "%s" -frames:v 1 -q:v 5 "%s" 2>&1',
                    addslashes($fullVideo), addslashes($fullThumb)
                );
                exec($thumbCmd, $thumbOut, $thumbRet);
                if ($thumbRet !== 0 || !file_exists($fullThumb)) {
                    $this->createFallbackThumb($fullThumb, ltrim($scene['bg'], '#'), $w, $h);
                }
            } else if (!file_exists($fullThumb)) {
                $this->createFallbackThumb($fullThumb, ltrim($scene['bg'], '#'), $w, $h);
            }
        }
    }

    private function createFallbackThumb(string $path, string $color, int $w = 576, int $h = 1024): void
    {
        $img = imagecreatetruecolor($w, $h);
        $r = hexdec(substr($color, 0, 2));
        $g = hexdec(substr($color, 2, 2));
        $b = hexdec(substr($color, 4, 2));
        $bg = imagecolorallocate($img, min($r, 255), min($g, 255), min($b, 255));
        imagefill($img, 0, 0, $bg);
        imagepng($img, $path);
        imagedestroy($img);
    }

    private function createSounds(): void
    {
        $this->command->info('🎵 Creazione sounds...');
        $soundsDir = storage_path('app/public/sounds');
        $existingSounds = glob($soundsDir . '/*.mp3');

        $trendingSounds = [
            ['title' => 'Vibes Italiane',           'creator' => 'Sofia Romano',    'slug' => 'vibes-italiane-sofia'],
            ['title' => 'Beat Napoli',              'creator' => 'Marco Bianchi',   'slug' => 'beat-napoli-marco'],
            ['title' => 'Summer Mix',               'creator' => 'Luca Ricci',      'slug' => 'summer-mix-luca'],
            ['title' => 'Roma Night',               'creator' => 'Giulia Ferrari',  'slug' => 'roma-night-giulia'],
            ['title' => 'Cooking Beats',            'creator' => 'Alessia Marino',  'slug' => 'cooking-beats-alessia'],
            ['title' => 'Tech Review Intro',        'creator' => 'Davide Conti',    'slug' => 'tech-review-davide'],
            ['title' => 'Art Session',              'creator' => 'Chiara Greco',    'slug' => 'art-session-chiara'],
            ['title' => 'Travel Diary',             'creator' => 'Matteo Costa',    'slug' => 'travel-diary-matteo'],
            ['title' => 'Amalfi Sunset',            'creator' => 'Matteo Costa',    'slug' => 'amalfi-sunset-matteo'],
            ['title' => 'Fashion Week',             'creator' => 'Giulia Ferrari',  'slug' => 'fashion-week-giulia'],
        ];

        foreach ($trendingSounds as $ts) {
            $audioPath = null;
            if (!empty($existingSounds)) {
                $audioFile = $existingSounds[array_rand($existingSounds)];
                $audioPath = 'sounds/' . basename($audioFile);
            }

            Sound::updateOrCreate(
                ['slug' => $ts['slug']],
                [
                    'title' => $ts['title'],
                    'creator_name' => $ts['creator'],
                    'audio_path' => $audioPath,
                    'duration' => rand(15, 60),
                    'uses_count' => rand(5, 500),
                    'is_trending' => true,
                ]
            );
        }

        $moreSounds = [
            ['title' => 'Pulse',          'creator' => 'DJ Clipzy',     'slug' => 'pulse-dj-clipzy'],
            ['title' => 'Dreamy',         'creator' => 'Night Owl',     'slug' => 'dreamy-night-owl'],
            ['title' => 'Groove',         'creator' => 'Bass King',     'slug' => 'groove-bass-king'],
            ['title' => 'Chill Hop',      'creator' => 'Lo-Fi Italia',  'slug' => 'chill-hop-lofi'],
            ['title' => 'Energia',        'creator' => 'Power Up',      'slug' => 'energia-power'],
            ['title' => 'Sunrise',        'creator' => 'Morning Dew',   'slug' => 'sunrise-morning'],
        ];

        foreach ($moreSounds as $ms) {
            $audioPath = null;
            if (!empty($existingSounds)) {
                $audioFile = $existingSounds[array_rand($existingSounds)];
                $audioPath = 'sounds/' . basename($audioFile);
            }

            Sound::updateOrCreate(
                ['slug' => $ms['slug']],
                [
                    'title' => $ms['title'],
                    'creator_name' => $ms['creator'],
                    'audio_path' => $audioPath,
                    'duration' => rand(10, 45),
                    'uses_count' => rand(10, 200),
                    'is_trending' => false,
                ]
            );
        }
    }

    private function createReels(): void
    {
        $this->command->info('🎞️ Creazione reels...');
        $allUsers = User::where('role', 'creator')->get();
        $sounds = Sound::all();
        $videosDir = storage_path('app/public/videos');
        $thumbsDir = storage_path('app/public/thumbnails');
        $demoVideos = glob($videosDir . '/demo-reel-*.mp4');

        if ($allUsers->isEmpty() || empty($demoVideos)) {
            $this->command->warn('   ⚠ Nessun utente o video demo trovato, skip reels');
            return;
        }

        $reelData = [
            ['title' => 'Benvenuti su Clipzy!',          'desc' => 'Il nuovo social per video brevi. Seguici per contenuti esclusivi! #clipzy #nuovosocial'],
            ['title' => 'Vista su Milano di notte',      'desc' => 'La città che non dorme mai 🌃 #milano #notte #cityvibes'],
            ['title' => 'Beat del giorno',               'desc' => 'Nuova beat appena uscita 🔥 Commenta cosa ne pensi! #music #beat #studio'],
            ['title' => 'Outfit del giorno',             'desc' => 'Look completo Zara + vintage. Cosa ne pensate? #fashion #ootd #style'],
            ['title' => 'Allenamento mattutino',         'desc' => '30 minuti di HIIT per iniziare la giornata 💪 #fitness #workout #morning'],
            ['title' => 'Ricetta: Pasta alla carbonara', 'desc' => 'La vera carbonara romana, senza panna! 🍝 #ricetta #carbonara #cucina'],
            ['title' => 'Unboxing iPhone 16',            'desc' => 'Il nuovo iPhone appena uscito! Vale il prezzo? #tech #apple #unboxing'],
            ['title' => 'Time-lapse di un dipinto',      'desc' => '10 ore di lavoro in 30 secondi 🎨 #art #painting #timelapse'],
            ['title' => 'Sunset a Santorini',            'desc' => 'Il tramonto più bello del mondo 🌅 #travel #santorini #greece'],
            ['title' => 'Passeggiata a Trastevere',      'desc' => 'I vicoli più belli di Roma ❤️ #roma #trastevere #italia'],
            ['title' => 'La melhor pizza di Napoli',     'desc' => 'Da Michele, la leggenda vivente 🍕 #napoli #pizza #food'],
            ['title' => 'Costa Amalfitana drone',        'desc' => 'Vista aerea della Costiera Amalfitana 🏖️ #amalfi #drone #italia'],
            ['title' => 'Golden hour in Toscana',        'desc' => 'La luce più bella del giorno in campagna 🌾 #toscana #sunset'],
            ['title' => 'Aperitivo in piazza',           'desc' => 'Aperol Spritz e friends 🍹 #aperitivo #friends #vita'],
            ['title' => 'Morning motivation',            'desc' => 'Inizia la giornata con energia! 🔥 #motivazione #morning #hustle'],
            ['title' => 'Nuova coreografia',             'desc' => 'Challenge di danza! Prova a seguirmi 💃 #dance #challenge #viral'],
            ['title' => 'Goal della settimana',          'desc' => 'Il miglior gol della Serie A ⚽ #calcio #seriea #goal'],
            ['title' => 'Street art a Milano',           'desc' => 'Arte urbana nei quartieri di Milano 🏙️ #streetart #milano #urban'],
            ['title' => 'Tutorial: editing video',       'desc' => 'Come creo i miei reels in 5 minuti 📖 #tutorial #editing #tips'],
            ['title' => 'Sketch comico',                 'desc' => 'Quando il Wi-Fi cade durante la chiamata 😂 #comedy #relatable'],
            ['title' => 'ASMR: suoni della natura',      'desc' => 'Rilassati con questi suoni della foresta 🌿 #asmr #nature #relax'],
            ['title' => 'Segui i tuoi sogni',            'desc' => 'Non mollare mai, il successo viene! ⭐ #passione #dreams #inspiration'],
            ['title' => 'Squadra vincente',              'desc' => 'I momenti più belli con la mia squadra 🤝 #friends #squad #life'],
            ['title' => 'Road trip in Puglia',           'desc' => 'Trulli, mare e ottimo cibo 🚗 #puglia #roadtrip #italia'],
            ['title' => 'Grandi progetti',               'desc' => 'Sta per succedere qualcosa di grosso 🚀 #dreams #future #staytuned'],
            ['title' => 'Giornata al mare',              'desc' => 'Mare cristallino e relax totale 🏖️ #mare #summer #beach'],
            ['title' => 'Momenti speciali',              'desc' => 'La vita è fatta di piccole felicità 💕 #love #life #blessed'],
            ['title' => 'Energy mix',                    'desc' => 'Il mix perfetto per la palestra 🎶 #energy #workout #music'],
            ['title' => 'Lavoro e passioni',             'desc' => 'Fai ciò che ami e non lavorerai un giorno 💼 #work #passion #hustle'],
            ['title' => 'Momenti magici',                'desc' => 'UnvideoChanged my perspective ✨ #magic #inspiration #life'],
        ];

        $slugCounter = 0;
        foreach ($reelData as $i => $rd) {
            $user = $allUsers->random();
            $sound = $sounds->random();
            $slugCounter++;
            $slug = 'demo-reel-' . Str::slug($rd['title']) . '-' . Str::random(4);

            $videoFile = $demoVideos[$i % count($demoVideos)];
            $videoRel = 'videos/' . basename($videoFile);
            $thumbRel = 'thumbnails/' . Str::replaceLast('.mp4', '.jpg', basename($videoFile));

            $thumbsDir2 = storage_path('app/public/' . $thumbRel);
            if (!file_exists($thumbsDir2)) {
                $thumbRel = null;
            }

            $width = 576;
            $height = 1024;
            if ($thumbRel && file_exists(storage_path('app/public/' . $thumbRel))) {
                $imgInfo = @getimagesize(storage_path('app/public/' . $thumbRel));
                if ($imgInfo) {
                    $width = $imgInfo[0];
                    $height = $imgInfo[1];
                }
            }
            $isHorizontal = $width > $height;

            $views = rand(100, 75000);
            $likes = (int) ($views * (rand(2, 15) / 100));
            $comments = (int) ($likes * (rand(1, 10) / 100));

            Video::updateOrCreate(
                ['slug' => $slug],
                [
                    'user_id' => $user->id,
                    'title' => $rd['title'],
                    'description' => $rd['desc'],
                    'video_path' => $videoRel,
                    'thumbnail_path' => $thumbRel,
                    'sound_id' => $sound->id,
                    'status' => 'published',
                    'is_approved' => true,
                    'is_reel' => true,
                    'visibility' => 'public',
                    'orientation' => $isHorizontal ? 'horizontal' : 'vertical',
                    'width' => $width,
                    'height' => $height,
                    'aspect_ratio' => round($width / $height, 4),
                    'duration' => rand(8, 30),
                    'file_size' => filesize($videoFile) ?: rand(500000, 5000000),
                    'views_count' => $views,
                    'likes_count' => $likes,
                    'comments_count' => $comments,
                    'shares_count' => rand(0, 200),
                    'saves_count' => rand(0, 100),
                    'published_at' => now()->subDays(rand(0, 30))->subHours(rand(0, 23)),
                ]
            );
        }
    }

    private function createTagsAndAssign(): void
    {
        $this->command->info('🏷️ Creazione tags...');
        $tags = [
            'clipzy', 'viral', 'trending', 'edit', 'fashion',
            'music', 'food', 'travel', 'fitness', 'tech',
            'art', 'comedy', 'dance', 'motivation', 'life',
            'roma', 'milano', 'napoli', 'italia', 'summer',
            'vibes', 'aesthetic', 'tutorial', 'asmr', 'style',
        ];

        $tagModels = collect();
        foreach ($tags as $tagName) {
            $tag = Tag::updateOrCreate(
                ['slug' => Str::slug($tagName)],
                ['name' => $tagName]
            );
            $tagModels->push($tag);
        }

        $videos = Video::where('is_reel', true)->get();
        foreach ($videos as $video) {
            $randomTags = $tagModels->random(rand(2, 5));
            $video->tags()->syncWithoutDetaching($randomTags->pluck('id')->toArray());
        }
    }

    private function createFollows(): void
    {
        $this->command->info('👥 Creazione follow...');
        $creators = User::where('role', 'creator')->get();
        $admin = User::where('role', 'admin')->first();

        if ($admin) {
            $admin->following()->syncWithoutDetaching($creators->random(min(5, $creators->count()))->pluck('id')->toArray());
        }

        foreach ($creators as $creator) {
            $followCount = rand(2, 6);
            $toFollow = $creators->where('id', '!=', $creator->id)->random($followCount);
            $creator->following()->syncWithoutDetaching($toFollow->pluck('id')->toArray());
        }
    }

    private function createLikes(): void
    {
        $this->command->info('❤️ Creazione likes...');
        $videos = Video::where('is_reel', true)->get();
        $users = User::all();

        foreach ($videos as $video) {
            $likeCount = min(rand(3, 12), $users->count());
            $likerIds = $users->random($likeCount)->pluck('id')->toArray();
            foreach ($likerIds as $userId) {
                VideoLike::updateOrCreate(
                    ['video_id' => $video->id, 'user_id' => $userId]
                );
            }
        }
    }

    private function createComments(): void
    {
        $this->command->info('💬 Creazione commenti...');
        $videos = Video::where('is_reel', true)->get();
        $users = User::all();

        $commentTexts = [
            'Complimenti, bellissimo! 🔥',
            'Adoro questo contenuto!',
            'Seguo da tempo, sempre Top 👏',
            'Ce l\'hai fatta! Grandissimo/a!',
            'Questo è il contenuto che cercavo',
            'Wow, non me l\'aspettavo!',
            'Ti seguo da subito ❤️',
            'Bellissimo, continua così!',
            'Ma quando esce il prossimo? 😍',
            'Professionale al 100%',
            'Sembra facile quando lo fai tu!',
            'Goals 🙌',
            'Mi hai appena fatto la giornata',
            'Il miglior contenuto della settimana',
            'Needs more views! 🚀',
            'Saving this for later 📌',
            'Who else is watching this on repeat? 🔁',
            'So talented! Keep going!',
            'This is everything! 💯',
            'Commento italiano random 🇮🇹',
        ];

        foreach ($videos->random(min(20, $videos->count())) as $video) {
            $commentCount = rand(1, 4);
            for ($i = 0; $i < $commentCount; $i++) {
                $user = $users->random();
                Comment::create([
                    'video_id' => $video->id,
                    'user_id' => $user->id,
                    'body' => $commentTexts[array_rand($commentTexts)],
                    'type' => 'text',
                    'likes_count' => rand(0, 50),
                ]);
            }
        }
    }
}
