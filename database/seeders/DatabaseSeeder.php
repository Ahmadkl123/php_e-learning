<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Certificate;
use App\Models\Chapter;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Progression;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ───── USERS ─────────────────────────────────────────────────────────
        $admin = User::create([
            'name' => 'Admin Principal',
            'email' => 'admin@elearning.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'bio' => 'Administrateur de la plateforme E-Learning UPF.',
        ]);

        $formateurs = [];
        $formateurs['marwane'] = User::create([
            'name' => 'Marwane Kzadri',
            'email' => 'marwane@elearning.test',
            'password' => Hash::make('password'),
            'role' => 'formateur',
            'bio' => 'Enseignant en technologies web à l\'UPF. Spécialiste Laravel et PHP.',
        ]);
        $formateurs['fatima'] = User::create([
            'name' => 'Fatima El Idrissi',
            'email' => 'fatima@elearning.test',
            'password' => Hash::make('password'),
            'role' => 'formateur',
            'bio' => 'Experte en bases de données relationnelles et NoSQL.',
        ]);
        $formateurs['ahmed'] = User::create([
            'name' => 'Ahmed Bennani',
            'email' => 'ahmed@elearning.test',
            'password' => Hash::make('password'),
            'role' => 'formateur',
            'bio' => 'Développeur frontend senior — JavaScript, TypeScript, React, Vue.',
        ]);
        $formateurs['leila'] = User::create([
            'name' => 'Leila Saidi',
            'email' => 'leila@elearning.test',
            'password' => Hash::make('password'),
            'role' => 'formateur',
            'bio' => 'Data scientist et formatrice Python / Django.',
        ]);
        $formateurs['karim'] = User::create([
            'name' => 'Karim Tahiri',
            'email' => 'karim.t@elearning.test',
            'password' => Hash::make('password'),
            'role' => 'formateur',
            'bio' => 'Ingénieur DevOps — Git, Docker, Linux, CI/CD.',
        ]);
        $formateurs['sophia'] = User::create([
            'name' => 'Sophia Amrani',
            'email' => 'sophia@elearning.test',
            'password' => Hash::make('password'),
            'role' => 'formateur',
            'bio' => 'Designer UI/UX et front-end. Spécialiste HTML/CSS et Tailwind.',
        ]);
        $formateurs['hassan'] = User::create([
            'name' => 'Hassan El Mahdi',
            'email' => 'hassan@elearning.test',
            'password' => Hash::make('password'),
            'role' => 'formateur',
            'bio' => 'Consultant en sécurité applicative et architecture logicielle.',
        ]);

        $apprenants = [];
        $apprenants['youssef'] = User::create([
            'name' => 'Youssef Benali',
            'email' => 'youssef@elearning.test',
            'password' => Hash::make('password'),
            'role' => 'apprenant',
        ]);
        $apprenants['salma'] = User::create([
            'name' => 'Salma Tazi',
            'email' => 'salma@elearning.test',
            'password' => Hash::make('password'),
            'role' => 'apprenant',
            'bio' => 'Apprenante en GINFO3 — étudie le développement web.',
        ]);
        $apprenants['karim'] = User::create([
            'name' => 'Karim Alaoui',
            'email' => 'karim@elearning.test',
            'password' => Hash::make('password'),
            'role' => 'apprenant',
        ]);
        $apprenants['nadia'] = User::create([
            'name' => 'Nadia Cherkaoui',
            'email' => 'nadia@elearning.test',
            'password' => Hash::make('password'),
            'role' => 'apprenant',
        ]);

        // ───── COURSE TEMPLATES ──────────────────────────────────────────────
        $templates = $this->courseTemplates();

        $this->command?->info('Seeding ' . count($templates) . ' courses (downloading cover photos)...');

        Storage::disk('public')->makeDirectory('courses');
        $createdCourses = [];

        foreach ($templates as $idx => $tpl) {
            $cover = $this->downloadCover($tpl['tags'], $idx + 1);

            $course = Course::create([
                'formateur_id' => $formateurs[$tpl['formateur']]->id,
                'title' => $tpl['title'],
                'description' => $tpl['description'],
                'category' => $tpl['category'],
                'level' => $tpl['level'],
                'cover_image' => $cover,
                'published' => $tpl['published'] ?? true,
            ]);

            foreach ($tpl['chapters'] as $cIdx => $chap) {
                $chapter = Chapter::create([
                    'course_id' => $course->id,
                    'title' => $chap['title'],
                    'content' => $chap['content'],
                    'position' => $cIdx + 1,
                ]);

                if (! empty($chap['quiz'])) {
                    $quiz = Quiz::create([
                        'chapter_id' => $chapter->id,
                        'title' => $chap['quiz']['title'],
                        'passing_score' => $chap['quiz']['passing_score'] ?? 60,
                    ]);
                    foreach ($chap['quiz']['questions'] as $qData) {
                        $question = Question::create(['quiz_id' => $quiz->id, 'text' => $qData['text']]);
                        foreach ($qData['answers'] as $aIdx => $aText) {
                            Answer::create([
                                'question_id' => $question->id,
                                'text' => $aText,
                                'is_correct' => $aIdx === $qData['correct'],
                            ]);
                        }
                    }
                }
            }

            $createdCourses[] = $course;
            $this->command?->info('  ✓ ' . $course->title);
        }

        // ───── ENROLLMENTS / PROGRESSIONS / CERTIFICATES ─────────────────────
        // Salma: completed first course + earned certificate
        $firstCourse = $createdCourses[0];
        Enrollment::create(['user_id' => $apprenants['salma']->id, 'course_id' => $firstCourse->id, 'enrolled_at' => now()->subDays(12)]);
        foreach ($firstCourse->chapters as $chap) {
            Progression::create([
                'user_id' => $apprenants['salma']->id,
                'chapter_id' => $chap->id,
                'quiz_id' => $chap->quiz?->id,
                'score' => $chap->quiz ? 100 : 0,
                'completed' => true,
                'completed_at' => now()->subDays(2),
            ]);
        }
        Certificate::create([
            'user_id' => $apprenants['salma']->id,
            'course_id' => $firstCourse->id,
            'issued_at' => now()->subDay(),
        ]);
        $apprenants['salma']->enrollments()->where('course_id', $firstCourse->id)->update(['completed_at' => now()->subDay()]);

        // Salma: enrolled in 3 other random published courses, partial progress on 1
        $otherCourses = collect($createdCourses)->where('published', true)->where('id', '!=', $firstCourse->id)->random(4);
        foreach ($otherCourses as $i => $course) {
            Enrollment::create([
                'user_id' => $apprenants['salma']->id,
                'course_id' => $course->id,
                'enrolled_at' => now()->subDays(rand(1, 8)),
            ]);
            if ($i === 0 && $course->chapters->count() > 0) {
                Progression::create([
                    'user_id' => $apprenants['salma']->id,
                    'chapter_id' => $course->chapters->first()->id,
                    'completed' => true,
                    'completed_at' => now()->subDays(1),
                ]);
            }
        }

        // Youssef: 5 enrollments, partial progress on the first
        $youssefCourses = collect($createdCourses)->where('published', true)->random(5);
        foreach ($youssefCourses as $i => $course) {
            Enrollment::create([
                'user_id' => $apprenants['youssef']->id,
                'course_id' => $course->id,
                'enrolled_at' => now()->subDays(rand(1, 10)),
            ]);
            if ($i === 0 && $course->chapters->count() > 0) {
                Progression::create([
                    'user_id' => $apprenants['youssef']->id,
                    'chapter_id' => $course->chapters->first()->id,
                    'completed' => true,
                    'completed_at' => now()->subDays(2),
                ]);
            }
        }

        // Karim (apprenant): 2 enrollments
        $karimCourses = collect($createdCourses)->where('published', true)->random(2);
        foreach ($karimCourses as $course) {
            Enrollment::create([
                'user_id' => $apprenants['karim']->id,
                'course_id' => $course->id,
                'enrolled_at' => now()->subDays(rand(1, 5)),
            ]);
        }

        // Nadia: 3 enrollments
        $nadiaCourses = collect($createdCourses)->where('published', true)->random(3);
        foreach ($nadiaCourses as $course) {
            Enrollment::create([
                'user_id' => $apprenants['nadia']->id,
                'course_id' => $course->id,
                'enrolled_at' => now()->subDays(rand(1, 7)),
            ]);
        }
    }

    private static array $seenHashes = [];

    private function downloadCover(string $tags, int $lock): ?string
    {
        $sources = [
            "https://loremflickr.com/800/500/{$tags}?lock={$lock}",
            "https://picsum.photos/seed/elearn{$lock}/800/500",
            "https://picsum.photos/seed/upf-tw2-{$lock}/800/500",
        ];

        foreach ($sources as $url) {
            try {
                $response = Http::timeout(15)->withOptions(['verify' => false])->get($url);
                if (! $response->successful() || strlen($response->body()) < 1000) {
                    continue;
                }
                $hash = md5($response->body());
                if (isset(self::$seenHashes[$hash])) {
                    continue; // duplicate image — try next source
                }
                self::$seenHashes[$hash] = true;

                $path = 'courses/' . Str::random(24) . '.jpg';
                Storage::disk('public')->put($path, $response->body());

                return $path;
            } catch (\Throwable $e) {
                // try next source
            }
        }

        return null;
    }

    private function courseTemplates(): array
    {
        return [
            // ── Marwane (Laravel / PHP) ────────────────────────────────────
            [
                'formateur' => 'marwane',
                'title' => 'Introduction à Laravel 12',
                'description' => "Apprenez à construire des applications web modernes avec Laravel.\n\nCe cours couvre les fondamentaux du framework PHP le plus populaire : routing, controllers, Blade, Eloquent ORM, migrations et bien plus.",
                'category' => 'Développement Web',
                'level' => 'Débutant',
                'tags' => 'code,programming,laptop',
                'chapters' => [
                    [
                        'title' => 'Présentation de Laravel et installation',
                        'content' => "Laravel est un framework PHP open-source créé par Taylor Otwell en 2011.\n\nDans ce chapitre, vous apprendrez :\n- Ce qu'est un framework et pourquoi en utiliser un\n- Installation via Composer\n- Structure des dossiers d'un projet Laravel\n\nCommande : composer create-project laravel/laravel mon-projet",
                    ],
                    [
                        'title' => 'Routing et Controllers',
                        'content' => "Le routing dans Laravel se définit dans routes/web.php.\n\nRoute::get('/hello', function() { return 'Bonjour !'; });\n\nLes controllers organisent la logique :\nphp artisan make:controller MonController\n\nRoute::get('/hello', [MonController::class, 'index']);",
                        'quiz' => [
                            'title' => 'Quiz : Routing & Controllers',
                            'passing_score' => 60,
                            'questions' => [
                                ['text' => 'Dans quel fichier définit-on les routes web ?', 'answers' => ['routes/web.php', 'routes/api.php', 'config/routes.php'], 'correct' => 0],
                                ['text' => 'Quelle commande Artisan crée un controller ?', 'answers' => ['php artisan create:controller', 'php artisan make:controller', 'composer make controller'], 'correct' => 1],
                                ['text' => 'Que retourne par défaut une closure de route ?', 'answers' => ['Une réponse HTTP', 'Une exception', 'Rien'], 'correct' => 0],
                            ],
                        ],
                    ],
                    [
                        'title' => 'Blade — le moteur de templates',
                        'content' => "Blade est le moteur de templates de Laravel. Syntaxe :\n\n- {{ \$variable }} : affiche\n- @if / @foreach : structures de contrôle\n- @extends('layouts.app') : héritage\n- @section / @yield : zones de contenu\n\nLes templates sont compilés en PHP pur et mis en cache.",
                    ],
                ],
            ],
            [
                'formateur' => 'marwane',
                'title' => 'PHP Orienté Objet — Les fondamentaux',
                'description' => "Découvrez la programmation orientée objet en PHP : classes, objets, héritage, interfaces et traits.\n\nIndispensable avant d'aborder un framework comme Laravel.",
                'category' => 'Développement Web',
                'level' => 'Intermédiaire',
                'tags' => 'php,code,programmer',
                'chapters' => [
                    [
                        'title' => 'Classes et objets',
                        'content' => "Une classe est un modèle pour créer des objets.\n\nclass Voiture {\n    public string \$marque;\n    public function rouler() { echo \"vroom\"; }\n}\n\n\$v = new Voiture();\n\$v->marque = 'Renault';",
                    ],
                    [
                        'title' => 'Héritage et polymorphisme',
                        'content' => "Une classe peut hériter d'une autre via extends.\n\nclass Voiture extends Vehicule { /* hérite des propriétés de Vehicule */ }\n\nLe polymorphisme permet d'appeler une même méthode sur différents types d'objets, et chacun répond selon son implémentation.",
                    ],
                    [
                        'title' => 'Interfaces, abstractions et traits',
                        'content' => "interface Roulable { public function rouler(); }\n\nabstract class Vehicule { abstract public function demarrer(); }\n\ntrait Loggable { public function log(\$msg) { ... } }\n\nUne classe peut implémenter plusieurs interfaces et utiliser plusieurs traits.",
                        'quiz' => [
                            'title' => 'Quiz : POO en PHP',
                            'passing_score' => 60,
                            'questions' => [
                                ['text' => 'Quel mot-clé déclare une classe abstraite en PHP ?', 'answers' => ['static', 'abstract', 'final'], 'correct' => 1],
                                ['text' => 'Combien d\'interfaces une classe peut-elle implémenter en PHP ?', 'answers' => ['Une seule', 'Plusieurs', 'Aucune'], 'correct' => 1],
                                ['text' => 'Quel mot-clé permet à une classe d\'hériter d\'une autre ?', 'answers' => ['inherits', 'extends', 'implements'], 'correct' => 1],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'formateur' => 'marwane',
                'title' => 'APIs REST avec Laravel & Sanctum',
                'description' => "Construisez des APIs RESTful sécurisées par token. Authentification Sanctum, ressources, validation, et bonnes pratiques REST.",
                'category' => 'Développement Web',
                'level' => 'Avancé',
                'tags' => 'api,server,network',
                'chapters' => [
                    [
                        'title' => 'Anatomie d\'une API REST',
                        'content' => "Une API REST expose des ressources via HTTP :\n\n- GET /api/users : lister\n- POST /api/users : créer\n- GET /api/users/{id} : afficher\n- PUT /api/users/{id} : modifier\n- DELETE /api/users/{id} : supprimer\n\nLes réponses sont en JSON et utilisent les codes HTTP standards.",
                    ],
                    [
                        'title' => 'Authentification par token avec Sanctum',
                        'content' => "Laravel Sanctum gère l'authentification par token de manière simple.\n\nphp artisan install:api\n\nDans votre User : use HasApiTokens;\n\nGénérer un token : \$user->createToken('app')->plainTextToken;\nProtéger une route : Route::middleware('auth:sanctum')->...",
                        'quiz' => [
                            'title' => 'Quiz : APIs REST & Sanctum',
                            'passing_score' => 60,
                            'questions' => [
                                ['text' => 'Quel middleware protège une route API avec Sanctum ?', 'answers' => ['auth:sanctum', 'sanctum:api', 'api:token'], 'correct' => 0],
                                ['text' => 'Quel verbe HTTP supprime une ressource ?', 'answers' => ['GET', 'POST', 'DELETE'], 'correct' => 2],
                                ['text' => 'Une réponse REST est typiquement au format :', 'answers' => ['XML', 'JSON', 'HTML'], 'correct' => 1],
                            ],
                        ],
                    ],
                ],
            ],

            // ── Fatima (Bases de données) ──────────────────────────────────
            [
                'formateur' => 'fatima',
                'title' => 'Bases de données SQL pour débutants',
                'description' => "Maîtrisez le langage SQL pour interroger et modifier vos bases de données relationnelles.\n\nSELECT, WHERE, JOIN, GROUP BY, et la modélisation relationnelle.",
                'category' => 'Bases de données',
                'level' => 'Débutant',
                'tags' => 'database,server,data',
                'chapters' => [
                    [
                        'title' => 'Modèle relationnel et tables',
                        'content' => "Une base relationnelle est composée de tables.\nChaque table contient des lignes (enregistrements) et des colonnes (champs).\n\n- Clé primaire : identifie de manière unique\n- Clé étrangère : relie deux tables",
                    ],
                    [
                        'title' => 'La requête SELECT',
                        'content' => "SELECT colonne1, colonne2 FROM table WHERE condition;\n\nExemple :\nSELECT name, email FROM users WHERE role = 'admin';\n\nOpérateurs : =, <>, >, <, LIKE, IN, BETWEEN, IS NULL.",
                        'quiz' => [
                            'title' => 'Quiz : SELECT',
                            'passing_score' => 50,
                            'questions' => [
                                ['text' => 'Quel mot-clé filtre les lignes en SQL ?', 'answers' => ['WHERE', 'FILTER', 'HAVING'], 'correct' => 0],
                                ['text' => 'Quel opérateur teste un motif de texte ?', 'answers' => ['==', 'LIKE', 'MATCH'], 'correct' => 1],
                            ],
                        ],
                    ],
                    [
                        'title' => 'Les jointures (JOIN)',
                        'content' => "INNER JOIN : lignes communes aux deux tables\nLEFT JOIN : toutes les lignes de gauche + correspondances à droite\n\nSELECT u.name, c.title\nFROM users u\nINNER JOIN courses c ON c.formateur_id = u.id;",
                    ],
                ],
            ],
            [
                'formateur' => 'fatima',
                'title' => 'MongoDB & NoSQL — Introduction',
                'description' => "Découvrez les bases de données NoSQL et travaillez avec MongoDB : documents JSON, collections, requêtes et agrégations.",
                'category' => 'Bases de données',
                'level' => 'Intermédiaire',
                'tags' => 'database,nosql,cloud',
                'chapters' => [
                    [
                        'title' => 'Pourquoi NoSQL ?',
                        'content' => "Les bases NoSQL sont conçues pour :\n- la scalabilité horizontale\n- les données semi-structurées\n- les performances élevées en lecture/écriture\n\nMongoDB stocke des documents BSON (JSON binaire) regroupés en collections.",
                    ],
                    [
                        'title' => 'Requêtes MongoDB',
                        'content' => "db.users.find({ role: 'admin' })\ndb.users.insertOne({ name: 'Salma' })\ndb.users.updateMany({ active: false }, { \$set: { active: true } })\n\nLes index accélèrent les requêtes : db.users.createIndex({ email: 1 })",
                        'quiz' => [
                            'title' => 'Quiz : MongoDB & NoSQL',
                            'passing_score' => 60,
                            'questions' => [
                                ['text' => 'Quel format MongoDB utilise-t-il pour stocker les documents ?', 'answers' => ['JSON', 'BSON', 'XML'], 'correct' => 1],
                                ['text' => 'Quelle méthode insère un seul document ?', 'answers' => ['insert()', 'insertOne()', 'addOne()'], 'correct' => 1],
                                ['text' => 'Une base NoSQL est conçue principalement pour :', 'answers' => ['la scalabilité horizontale', 'les transactions ACID strictes', 'les rapports comptables'], 'correct' => 0],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'formateur' => 'fatima',
                'title' => 'Modélisation Merise & UML',
                'description' => "Apprenez à modéliser un système d'information avant de coder. Diagrammes entité-association (Merise) et diagrammes de classes (UML).",
                'category' => 'Bases de données',
                'level' => 'Débutant',
                'tags' => 'diagram,architecture,design',
                'chapters' => [
                    [
                        'title' => 'Le modèle conceptuel de données (MCD)',
                        'content' => "Le MCD représente les entités et leurs associations :\n- Entité : un concept du métier (Client, Commande, Produit)\n- Association : un lien entre entités (Client *passe* Commande)\n- Cardinalité : 1,1 / 0,1 / 0,N / 1,N",
                    ],
                    [
                        'title' => 'Du MCD au MPD (tables relationnelles)',
                        'content' => "Le passage MCD → MPD suit des règles précises :\n- Une entité devient une table\n- Une association 1:N ajoute une clé étrangère\n- Une association N:N devient une table de jonction",
                        'quiz' => [
                            'title' => 'Quiz : Merise & UML',
                            'passing_score' => 60,
                            'questions' => [
                                ['text' => 'En Merise, une cardinalité 0,N signifie :', 'answers' => ['zéro ou plusieurs', 'au moins un', 'exactement zéro'], 'correct' => 0],
                                ['text' => 'Une association N:N devient en SQL :', 'answers' => ['une colonne unique', 'une table de jonction', 'une vue'], 'correct' => 1],
                                ['text' => 'Le MCD est :', 'answers' => ['un modèle physique', 'un modèle conceptuel', 'un script SQL'], 'correct' => 1],
                            ],
                        ],
                    ],
                ],
            ],

            // ── Ahmed (Frontend JS) ────────────────────────────────────────
            [
                'formateur' => 'ahmed',
                'title' => 'JavaScript moderne (ES6+)',
                'description' => "Maîtrisez les nouveautés de JavaScript : let/const, arrow functions, destructuration, modules, promises et async/await.",
                'category' => 'Développement Web',
                'level' => 'Intermédiaire',
                'tags' => 'javascript,code,laptop',
                'chapters' => [
                    [
                        'title' => 'Let, const et portée des variables',
                        'content' => "let et const remplacent var en JS moderne :\n\nlet x = 5;     // réassignable\nconst PI = 3.14; // constante\n\nIls ont une portée de bloc { ... }, contrairement à var qui a une portée de fonction.",
                    ],
                    [
                        'title' => 'Fonctions fléchées et destructuration',
                        'content' => "const add = (a, b) => a + b;\n\nDestructuration :\nconst { name, email } = user;\nconst [first, ...rest] = [1, 2, 3, 4];",
                    ],
                    [
                        'title' => 'Promises et async/await',
                        'content' => "Une Promise représente une valeur future.\n\nasync function loadUser() {\n  const res = await fetch('/api/me');\n  return res.json();\n}\n\nawait suspend la fonction async jusqu'à résolution de la Promise.",
                        'quiz' => [
                            'title' => 'Quiz : JavaScript moderne',
                            'passing_score' => 60,
                            'questions' => [
                                ['text' => 'Quel mot-clé attend la résolution d\'une Promise ?', 'answers' => ['await', 'wait', 'then'], 'correct' => 0],
                                ['text' => 'Quelle est la portée d\'une variable déclarée avec let ?', 'answers' => ['fonction', 'bloc', 'globale'], 'correct' => 1],
                                ['text' => 'Une fonction async retourne toujours :', 'answers' => ['undefined', 'une Promise', 'une fonction'], 'correct' => 1],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'formateur' => 'ahmed',
                'title' => 'TypeScript — Du JS au typage statique',
                'description' => "TypeScript ajoute un système de types à JavaScript. Détectez les erreurs avant l'exécution et améliorez la maintenabilité.",
                'category' => 'Développement Web',
                'level' => 'Intermédiaire',
                'tags' => 'typescript,code,programming',
                'chapters' => [
                    [
                        'title' => 'Types de base et inférence',
                        'content' => "let age: number = 25;\nlet name: string = 'Salma';\nlet active: boolean = true;\n\nTypeScript infère le type quand il le peut :\nlet x = 10; // x est de type number",
                    ],
                    [
                        'title' => 'Interfaces et generics',
                        'content' => "interface User { id: number; name: string; }\n\nfunction first<T>(items: T[]): T { return items[0]; }\n\nfirst([1,2,3])      // T = number\nfirst(['a','b','c']) // T = string",
                        'quiz' => [
                            'title' => 'Quiz : TypeScript',
                            'passing_score' => 60,
                            'questions' => [
                                ['text' => 'TypeScript est compilé en :', 'answers' => ['JavaScript', 'WebAssembly', 'bytecode'], 'correct' => 0],
                                ['text' => 'Les chevrons < T > en TypeScript servent à :', 'answers' => ['déclarer une variable', 'définir un generic', 'créer un tableau'], 'correct' => 1],
                                ['text' => 'Une interface définit :', 'answers' => ['un fichier', 'un type de structure (forme d\'objet)', 'une fonction asynchrone'], 'correct' => 1],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'formateur' => 'ahmed',
                'title' => 'React 18 — Les fondamentaux',
                'description' => "Construisez des interfaces web modernes avec React : composants, JSX, hooks (useState, useEffect), et gestion d'état.",
                'category' => 'Développement Web',
                'level' => 'Intermédiaire',
                'tags' => 'react,javascript,frontend',
                'chapters' => [
                    [
                        'title' => 'JSX et composants fonctionnels',
                        'content' => "Un composant React est une fonction qui retourne du JSX :\n\nfunction Bouton({ label }) {\n  return <button>{label}</button>;\n}\n\n<Bouton label=\"Cliquer\" />",
                    ],
                    [
                        'title' => 'Hooks : useState et useEffect',
                        'content' => "const [count, setCount] = useState(0);\n\nuseEffect(() => {\n  document.title = `Count: \${count}`;\n}, [count]);\n\nuseState gère l'état local. useEffect déclenche des effets après le rendu.",
                        'quiz' => [
                            'title' => 'Quiz : React Hooks',
                            'passing_score' => 60,
                            'questions' => [
                                ['text' => 'Quel hook gère l\'état local d\'un composant ?', 'answers' => ['useState', 'useEffect', 'useContext'], 'correct' => 0],
                                ['text' => 'useEffect s\'exécute :', 'answers' => ['avant le rendu', 'après le rendu', 'jamais'], 'correct' => 1],
                                ['text' => 'useState retourne :', 'answers' => ['une valeur unique', 'un tableau [valeur, setter]', 'une Promise'], 'correct' => 1],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'formateur' => 'ahmed',
                'title' => 'Vue.js 3 — Framework progressif',
                'description' => "Vue.js est un framework progressif pour construire des interfaces utilisateur. Composition API, directives et réactivité.",
                'category' => 'Développement Web',
                'level' => 'Intermédiaire',
                'tags' => 'vuejs,frontend,web',
                'chapters' => [
                    [
                        'title' => 'Composants à fichier unique (.vue)',
                        'content' => "Un composant Vue regroupe template, script et style :\n\n<template>\n  <h1>{{ titre }}</h1>\n</template>\n<script setup>\n  const titre = ref('Bonjour Vue');\n</script>",
                    ],
                    [
                        'title' => 'Réactivité avec ref et reactive',
                        'content' => "import { ref, reactive } from 'vue';\n\nconst count = ref(0);          // valeur primitive\nconst user = reactive({...}); // objet\n\ncount.value++; // pour ref\nuser.name = 'X'; // direct pour reactive",
                        'quiz' => [
                            'title' => 'Quiz : Vue.js 3',
                            'passing_score' => 60,
                            'questions' => [
                                ['text' => 'Pour lire la valeur d\'un ref dans le script setup, on utilise :', 'answers' => ['.value', '.get()', '$ref'], 'correct' => 0],
                                ['text' => 'reactive() est utilisé pour :', 'answers' => ['les valeurs primitives', 'les objets et tableaux', 'les fonctions'], 'correct' => 1],
                                ['text' => 'Vue.js est qualifié de framework :', 'answers' => ['monolithique', 'progressif', 'natif'], 'correct' => 1],
                            ],
                        ],
                    ],
                ],
            ],

            // ── Leila (Python) ─────────────────────────────────────────────
            [
                'formateur' => 'leila',
                'title' => 'Python pour débutants',
                'description' => "Découvrez Python, le langage idéal pour débuter en programmation. Syntaxe, types, fonctions, conditions, boucles et collections.",
                'category' => 'Programmation',
                'level' => 'Débutant',
                'tags' => 'python,code,snake',
                'chapters' => [
                    [
                        'title' => 'Premiers pas : variables et types',
                        'content' => "name = 'Salma'   # str\nage = 22         # int\nactive = True    # bool\n\nPython est dynamiquement typé. Pas besoin de déclarer le type.\n\nprint(f'Bonjour {name}, vous avez {age} ans')",
                    ],
                    [
                        'title' => 'Listes, dictionnaires et boucles',
                        'content' => "fruits = ['pomme', 'banane', 'cerise']\nfor f in fruits:\n  print(f)\n\nuser = {'name': 'Salma', 'role': 'apprenant'}\nprint(user['name'])",
                    ],
                    [
                        'title' => 'Fonctions et modules',
                        'content' => "def saluer(nom, langue='fr'):\n  if langue == 'fr':\n    return f'Bonjour {nom}'\n  return f'Hello {nom}'\n\nprint(saluer('Salma'))\nprint(saluer('John', 'en'))",
                        'quiz' => [
                            'title' => 'Quiz : Python',
                            'passing_score' => 60,
                            'questions' => [
                                ['text' => 'Quel mot-clé définit une fonction en Python ?', 'answers' => ['function', 'def', 'fn'], 'correct' => 1],
                                ['text' => 'Comment formater une chaîne avec une f-string ?', 'answers' => ["f'Bonjour {nom}'", "\${nom}", "%(nom)s"], 'correct' => 0],
                                ['text' => 'Python est typé :', 'answers' => ['statiquement', 'dynamiquement', 'sans types'], 'correct' => 1],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'formateur' => 'leila',
                'title' => 'Django — Framework Python web',
                'description' => "Django est le framework Python le plus utilisé pour le web. ORM, admin auto-généré, formulaires, authentification.",
                'category' => 'Développement Web',
                'level' => 'Intermédiaire',
                'tags' => 'python,django,web',
                'chapters' => [
                    [
                        'title' => 'Modèles et migrations Django',
                        'content' => "class Article(models.Model):\n  title = models.CharField(max_length=200)\n  body = models.TextField()\n  created = models.DateTimeField(auto_now_add=True)\n\npython manage.py makemigrations\npython manage.py migrate",
                    ],
                    [
                        'title' => 'Vues et URLs',
                        'content' => "def article_list(request):\n  articles = Article.objects.all()\n  return render(request, 'list.html', {'articles': articles})\n\nurlpatterns = [\n  path('articles/', views.article_list),\n]",
                        'quiz' => [
                            'title' => 'Quiz : Django',
                            'passing_score' => 60,
                            'questions' => [
                                ['text' => 'Quel fichier mappe les URLs aux vues en Django ?', 'answers' => ['urls.py', 'routes.py', 'config.py'], 'correct' => 0],
                                ['text' => 'Quelle commande génère les fichiers de migrations Django ?', 'answers' => ['migrate', 'makemigrations', 'createmigrations'], 'correct' => 1],
                                ['text' => 'Une requête ORM Django retourne :', 'answers' => ['un tableau brut', 'un QuerySet', 'un JSON'], 'correct' => 1],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'formateur' => 'leila',
                'title' => 'Algorithmes et structures de données',
                'description' => "Comprendre la complexité, les tableaux, listes chaînées, piles, files, arbres, et les algorithmes de tri et de recherche.",
                'category' => 'Informatique',
                'level' => 'Avancé',
                'tags' => 'algorithm,math,puzzle',
                'chapters' => [
                    [
                        'title' => 'Notation Big-O et complexité',
                        'content' => "La notation O(n) décrit comment le temps d'exécution évolue avec la taille de l'entrée.\n\n- O(1) : constant\n- O(log n) : logarithmique (recherche binaire)\n- O(n) : linéaire\n- O(n²) : quadratique (tri à bulles)",
                    ],
                    [
                        'title' => 'Tris : bulles, insertion, fusion',
                        'content' => "- Tri à bulles : compare et échange paires adjacentes — O(n²)\n- Tri par insertion : insère chaque élément à sa place — O(n²) moyen, O(n) trié\n- Tri fusion : diviser pour régner — O(n log n)",
                        'quiz' => [
                            'title' => 'Quiz : Algorithmes',
                            'passing_score' => 60,
                            'questions' => [
                                ['text' => 'Complexité du tri à bulles dans le pire cas :', 'answers' => ['O(n)', 'O(n²)', 'O(log n)'], 'correct' => 1],
                                ['text' => 'Une recherche binaire nécessite :', 'answers' => ['un tableau trié', 'un tableau non trié', 'aucune condition'], 'correct' => 0],
                                ['text' => 'O(1) signifie :', 'answers' => ['temps constant', 'temps linéaire', 'temps logarithmique'], 'correct' => 0],
                            ],
                        ],
                    ],
                ],
            ],

            // ── Karim (DevOps) ─────────────────────────────────────────────
            [
                'formateur' => 'karim',
                'title' => 'Git & GitHub — Versionnage de code',
                'description' => "Maîtrisez Git pour suivre l'évolution de votre code et collaborer en équipe. Commits, branches, merge, rebase, GitHub.",
                'category' => 'Outils & DevOps',
                'level' => 'Débutant',
                'tags' => 'git,code,terminal',
                'chapters' => [
                    [
                        'title' => 'Premiers commits',
                        'content' => "git init           # initialiser\ngit add .          # stager les fichiers\ngit commit -m 'init' # créer un commit\n\nUn commit est un instantané versionné de votre projet.",
                    ],
                    [
                        'title' => 'Branches et merge',
                        'content' => "git checkout -b feature/new-page\n# ... travail ...\ngit commit -m 'add page'\ngit checkout main\ngit merge feature/new-page\n\nLes branches isolent les travaux en cours.",
                    ],
                    [
                        'title' => 'Travailler avec GitHub',
                        'content' => "git remote add origin https://github.com/user/repo.git\ngit push -u origin main\n\nLes Pull Requests sur GitHub permettent la revue de code et la collaboration.",
                        'quiz' => [
                            'title' => 'Quiz : Git & GitHub',
                            'passing_score' => 60,
                            'questions' => [
                                ['text' => 'Quelle commande publie une branche sur le serveur distant ?', 'answers' => ['git push', 'git upload', 'git send'], 'correct' => 0],
                                ['text' => 'Quelle commande crée et bascule sur une nouvelle branche ?', 'answers' => ['git branch new', 'git checkout -b new', 'git create new'], 'correct' => 1],
                                ['text' => 'Une Pull Request sur GitHub sert à :', 'answers' => ['supprimer du code', 'proposer une fusion de branches', 'cloner un dépôt'], 'correct' => 1],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'formateur' => 'karim',
                'title' => 'Docker pour développeurs',
                'description' => "Conteneurisez vos applications avec Docker. Images, conteneurs, Dockerfile, Docker Compose pour orchestrer plusieurs services.",
                'category' => 'Outils & DevOps',
                'level' => 'Intermédiaire',
                'tags' => 'docker,container,server',
                'chapters' => [
                    [
                        'title' => 'Pourquoi Docker ?',
                        'content' => "Docker isole une application et ses dépendances dans un conteneur.\n\nAvantages :\n- 'Marche sur ma machine' = marche partout\n- Onboarding rapide\n- Reproductibilité",
                    ],
                    [
                        'title' => 'Dockerfile et docker-compose',
                        'content' => "FROM php:8.2-fpm\nRUN apt install -y libpng-dev\nCOPY . /var/www/html\nWORKDIR /var/www/html\n\ndocker-compose orchestre plusieurs conteneurs (app + db + redis...).",
                        'quiz' => [
                            'title' => 'Quiz : Docker',
                            'passing_score' => 60,
                            'questions' => [
                                ['text' => 'Quelle instruction définit l\'image de base dans un Dockerfile ?', 'answers' => ['FROM', 'BASE', 'IMAGE'], 'correct' => 0],
                                ['text' => 'docker-compose sert à :', 'answers' => ['compiler du code', 'orchestrer plusieurs conteneurs', 'créer un dépôt Git'], 'correct' => 1],
                                ['text' => 'Un conteneur Docker est :', 'answers' => ['une machine virtuelle complète', 'une instance isolée d\'une image', 'un fichier compressé'], 'correct' => 1],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'formateur' => 'karim',
                'title' => 'Linux en ligne de commande',
                'description' => "Devenez productif dans le terminal Linux : navigation, manipulation de fichiers, permissions, pipes, redirections et scripts shell.",
                'category' => 'Outils & DevOps',
                'level' => 'Débutant',
                'tags' => 'linux,terminal,server',
                'chapters' => [
                    [
                        'title' => 'Navigation et fichiers',
                        'content' => "pwd       # dossier courant\nls -la    # lister (détaillé)\ncd /etc   # changer de dossier\ncp / mv / rm  # copier / déplacer / supprimer\nmkdir / rmdir  # créer / supprimer dossier",
                    ],
                    [
                        'title' => 'Pipes et redirections',
                        'content' => "cat file.log | grep ERROR | wc -l\n\n- | : envoie la sortie d'une commande à une autre\n- > : redirige vers un fichier (écrase)\n- >> : redirige et ajoute\n- 2> : redirige les erreurs",
                        'quiz' => [
                            'title' => 'Quiz : Linux CLI',
                            'passing_score' => 60,
                            'questions' => [
                                ['text' => 'Quel symbole envoie la sortie d\'une commande à une autre ?', 'answers' => ['|', '>', '&&'], 'correct' => 0],
                                ['text' => 'Quelle commande liste les fichiers d\'un dossier ?', 'answers' => ['ls', 'list', 'dir'], 'correct' => 0],
                                ['text' => 'L\'opérateur > redirige :', 'answers' => ['les erreurs uniquement', 'la sortie standard vers un fichier (écrase)', 'la sortie vers un fichier (ajoute)'], 'correct' => 1],
                            ],
                        ],
                    ],
                ],
            ],

            // ── Sophia (UI/UX) ─────────────────────────────────────────────
            [
                'formateur' => 'sophia',
                'title' => 'HTML & CSS — Bases du web',
                'description' => "Apprenez les fondations du web : structure HTML5, styles CSS3, flexbox, grid, et responsive design.",
                'category' => 'Développement Web',
                'level' => 'Débutant',
                'tags' => 'html,web,design',
                'chapters' => [
                    [
                        'title' => 'Structure HTML5',
                        'content' => "<!DOCTYPE html>\n<html lang=\"fr\">\n<head>\n  <meta charset=\"UTF-8\">\n  <title>Ma page</title>\n</head>\n<body>\n  <h1>Bonjour</h1>\n</body>\n</html>\n\nBalises sémantiques : header, nav, main, article, footer.",
                    ],
                    [
                        'title' => 'CSS : sélecteurs et boîte',
                        'content' => "h1 { color: blue; }              /* tag */\n.titre { font-size: 24px; }      /* class */\n#logo { width: 100px; }          /* id */\n\nBox model : margin → border → padding → content",
                    ],
                    [
                        'title' => 'Flexbox et Grid',
                        'content' => ".container {\n  display: flex;\n  justify-content: space-between;\n  align-items: center;\n}\n\n.grid {\n  display: grid;\n  grid-template-columns: repeat(3, 1fr);\n  gap: 1rem;\n}",
                        'quiz' => [
                            'title' => 'Quiz : HTML & CSS',
                            'passing_score' => 60,
                            'questions' => [
                                ['text' => 'Quelle propriété CSS active Flexbox ?', 'answers' => ['display: block', 'display: flex', 'flex: on'], 'correct' => 1],
                                ['text' => 'Pour 3 colonnes égales avec CSS Grid :', 'answers' => ['grid-template-columns: repeat(3, 1fr)', 'columns: 3', 'grid: 3'], 'correct' => 0],
                                ['text' => 'Le box model d\'un élément contient :', 'answers' => ['margin, border, padding, content', 'width et height seulement', 'flex, grid, block'], 'correct' => 0],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'formateur' => 'sophia',
                'title' => 'Tailwind CSS en pratique',
                'description' => "Tailwind CSS est un framework CSS utility-first. Construisez des interfaces rapides et cohérentes sans écrire de CSS personnalisé.",
                'category' => 'Développement Web',
                'level' => 'Intermédiaire',
                'tags' => 'css,design,web',
                'chapters' => [
                    [
                        'title' => 'Philosophie utility-first',
                        'content' => "Au lieu d'écrire :\n.btn { padding: .5rem 1rem; background: blue; border-radius: .5rem; }\n\nOn compose dans le HTML :\n<button class=\"px-4 py-2 bg-blue-600 rounded-lg\">Cliquer</button>",
                    ],
                    [
                        'title' => 'Responsive design',
                        'content' => "Tailwind utilise des préfixes :\n\n<div class=\"text-sm md:text-base lg:text-lg\">\n  Texte adaptatif\n</div>\n\nBreakpoints : sm (640px), md (768px), lg (1024px), xl (1280px), 2xl (1536px)",
                        'quiz' => [
                            'title' => 'Quiz : Tailwind CSS',
                            'passing_score' => 60,
                            'questions' => [
                                ['text' => 'Quel préfixe Tailwind cible les écrans de 768px et plus ?', 'answers' => ['sm:', 'md:', 'lg:'], 'correct' => 1],
                                ['text' => 'Comment ajouter du padding de 1rem (16px) ?', 'answers' => ['p-4', 'm-4', 'padding-4'], 'correct' => 0],
                                ['text' => 'Tailwind est un framework CSS :', 'answers' => ['component-oriented', 'utility-first', 'classique'], 'correct' => 1],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'formateur' => 'sophia',
                'title' => 'UX/UI Design — Principes & méthode',
                'description' => "Comprenez les principes du design d'expérience utilisateur : recherche, wireframes, prototypes, accessibilité et tests utilisateurs.",
                'category' => 'Design',
                'level' => 'Débutant',
                'tags' => 'design,sketch,creative',
                'chapters' => [
                    [
                        'title' => 'UX vs UI : la différence',
                        'content' => "- UX (User Experience) : comment l'utilisateur ressent l'expérience globale\n- UI (User Interface) : l'apparence et l'interaction\n\nL'UX guide les décisions, l'UI les rend visibles.",
                    ],
                    [
                        'title' => 'Les 10 heuristiques de Nielsen',
                        'content' => "Les 10 règles d'or de l'utilisabilité :\n1. Visibilité de l'état du système\n2. Correspondance avec le monde réel\n3. Contrôle et liberté\n4. Cohérence et standards\n5. Prévention des erreurs\n(... 5 autres ...)",
                        'quiz' => [
                            'title' => 'Quiz : UX/UI Design',
                            'passing_score' => 60,
                            'questions' => [
                                ['text' => 'UX signifie :', 'answers' => ['User Experience', 'User Extension', 'Ultimate X'], 'correct' => 0],
                                ['text' => 'Combien d\'heuristiques Nielsen propose-t-il ?', 'answers' => ['5', '10', '15'], 'correct' => 1],
                                ['text' => 'La différence entre UX et UI est :', 'answers' => ['identique, juste deux noms', 'l\'UX est l\'expérience globale, l\'UI l\'apparence', 'l\'UX concerne l\'apparence'], 'correct' => 1],
                            ],
                        ],
                    ],
                ],
            ],

            // ── Hassan (Sécurité / Architecture) ───────────────────────────
            [
                'formateur' => 'hassan',
                'title' => 'Sécurité web — OWASP Top 10',
                'description' => "Découvrez les 10 failles de sécurité web les plus courantes selon l'OWASP, et comment vous en protéger.",
                'category' => 'Sécurité',
                'level' => 'Avancé',
                'tags' => 'security,lock,hacker',
                'chapters' => [
                    [
                        'title' => 'Injection SQL',
                        'content' => "Une injection SQL se produit quand un utilisateur peut insérer du SQL dans une requête.\n\n❌ Dangereux : SELECT * FROM users WHERE id = \$_GET['id']\n✓ Sécurisé : requête préparée avec paramètres liés (PDO, Eloquent)",
                    ],
                    [
                        'title' => 'XSS (Cross-Site Scripting)',
                        'content' => "XSS injecte du JavaScript malveillant dans une page.\n\n- Échapper systématiquement les sorties HTML\n- Laravel : {{ \$var }} échappe automatiquement\n- {!! \$var !!} N'ÉCHAPPE PAS — à éviter sauf besoin précis",
                    ],
                    [
                        'title' => 'CSRF et protection',
                        'content' => "CSRF (Cross-Site Request Forgery) : un site malveillant force un utilisateur connecté à exécuter une action sur un autre site.\n\nLaravel ajoute un @csrf à tous les formulaires pour générer un token unique par session.",
                        'quiz' => [
                            'title' => 'Quiz : Sécurité Web',
                            'passing_score' => 60,
                            'questions' => [
                                ['text' => 'À quoi sert la directive @csrf dans Laravel ?', 'answers' => ['à crypter les mots de passe', 'à protéger contre les attaques CSRF', 'à valider les emails'], 'correct' => 1],
                                ['text' => 'En Blade, {{ \$var }} :', 'answers' => ['exécute du JavaScript', 'échappe automatiquement le HTML', 'affiche du HTML brut'], 'correct' => 1],
                                ['text' => 'L\'injection SQL est prévenue en utilisant :', 'answers' => ['des concaténations de strings', 'des requêtes préparées avec paramètres liés', 'des cookies sécurisés'], 'correct' => 1],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'formateur' => 'hassan',
                'title' => 'Architecture MVC expliquée',
                'description' => "Comprenez le pattern Model-View-Controller — la base de Laravel, Django, Rails, Spring et la plupart des frameworks web.",
                'category' => 'Architecture',
                'level' => 'Débutant',
                'tags' => 'architecture,design,blueprint',
                'chapters' => [
                    [
                        'title' => 'Les 3 couches : M, V, C',
                        'content' => "- Model : représente les données et la logique métier (User, Course)\n- View : la présentation (HTML, Blade)\n- Controller : reçoit la requête, coordonne Model + View, retourne la réponse\n\nSéparation des responsabilités → code maintenable.",
                    ],
                    [
                        'title' => 'Flux d\'une requête MVC',
                        'content' => "1. Le navigateur envoie une requête (GET /courses)\n2. Le routeur identifie le controller (CourseController@index)\n3. Le controller demande au Model (Course::all())\n4. Le controller passe les données à la View\n5. La View retourne du HTML au navigateur",
                        'quiz' => [
                            'title' => 'Quiz : Architecture MVC',
                            'passing_score' => 60,
                            'questions' => [
                                ['text' => 'Dans le pattern MVC, le Model gère :', 'answers' => ['l\'affichage', 'les données et la logique métier', 'les URLs'], 'correct' => 1],
                                ['text' => 'La View est responsable de :', 'answers' => ['la présentation à l\'utilisateur', 'la connexion à la base', 'la sécurité'], 'correct' => 0],
                                ['text' => 'Le Controller :', 'answers' => ['stocke les données', 'coordonne Model et View', 'compile le CSS'], 'correct' => 1],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'formateur' => 'hassan',
                'title' => 'Méthodes agiles & Scrum',
                'description' => "Comprenez l'agilité, les principes du manifeste agile, et la méthodologie Scrum : sprints, user stories, rituels d'équipe.",
                'category' => 'Méthodologie',
                'level' => 'Débutant',
                'tags' => 'team,meeting,whiteboard',
                'published' => false, // Brouillon — démontre la fonctionnalité brouillon
                'chapters' => [
                    [
                        'title' => 'Le manifeste agile',
                        'content' => "4 valeurs du manifeste agile (2001) :\n- Les individus et leurs interactions, plus que les processus et les outils\n- Des logiciels opérationnels, plus qu'une documentation exhaustive\n- La collaboration avec les clients, plus que la négociation contractuelle\n- L'adaptation au changement, plus que le suivi d'un plan",
                        'quiz' => [
                            'title' => 'Quiz : Agilité & Scrum',
                            'passing_score' => 60,
                            'questions' => [
                                ['text' => 'Combien de valeurs le manifeste agile contient-il ?', 'answers' => ['2', '4', '6'], 'correct' => 1],
                                ['text' => 'Un sprint Scrum dure typiquement :', 'answers' => ['1 jour', '1 à 4 semaines', '6 mois'], 'correct' => 1],
                                ['text' => 'Le rôle qui priorise le backlog produit est :', 'answers' => ['Scrum Master', 'Product Owner', 'Developer'], 'correct' => 1],
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }
}
