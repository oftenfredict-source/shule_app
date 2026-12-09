<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

function callApi($kernel, string $method, string $uri, ?string $token = null, array $json = []): array
{
    $server = [
        'REQUEST_METHOD' => $method,
        'REQUEST_URI' => $uri,
        'HTTP_ACCEPT' => 'application/json',
        'CONTENT_TYPE' => 'application/json',
    ];
    if ($token) {
        $server['HTTP_AUTHORIZATION'] = 'Bearer '.$token;
    }
    $content = $json ? json_encode($json) : null;
    $request = Illuminate\Http\Request::create($uri, $method, [], [], [], $server, $content);
    $response = $kernel->handle($request);

    return [
        'status' => $response->getStatusCode(),
        'body' => json_decode($response->getContent(), true) ?? $response->getContent(),
    ];
}

$login = callApi($kernel, 'POST', '/api/v1/auth/login', null, [
    'username' => 'TTRN26120113081601',
    'password' => '123456',
    'device_name' => 'seed-scheme-of-work',
]);
$token = $login['body']['token'] ?? ($login['body']['data']['token'] ?? null);
if (!$token) {
    echo json_encode($login['body'], JSON_PRETTY_PRINT)."\n";
    exit(1);
}

$schemeID = 25;

$payload = [
    'learning_objectives' => [
        'Listen to and comprehend simple spoken English in classroom and everyday contexts.',
        'Read short passages fluently and answer comprehension questions accurately.',
        'Write clear, grammatically correct sentences and short paragraphs.',
    ],
    'items' => [
        // January — 3 rows (weeks 2, 3, 4)
        [
            'month' => 'January',
            'row_order' => 1,
            'main_competence' => 'Listening to and understanding simple oral texts',
            'specific_competences' => 'Respond appropriately to greetings and introductions',
            'learning_activities' => 'Role-playing greetings and introducing oneself',
            'specific_activities' => 'Pair dialogues introducing classmates',
            'week' => '2',
            'number_of_periods' => 4,
            'teaching_methods' => 'Role play, pair work',
            'teaching_resources' => 'Audio clips, flashcards',
            'assessment_tools' => 'Oral questions',
            'references' => 'TIE English Form 1, pp. 1–6',
        ],
        [
            'month' => 'January',
            'row_order' => 2,
            'main_competence' => 'Listening to and understanding simple oral texts',
            'specific_competences' => 'Follow simple classroom instructions and requests',
            'learning_activities' => 'Listening and responding to teacher commands',
            'specific_activities' => 'Simon Says and classroom instruction drills',
            'week' => '3',
            'number_of_periods' => 5,
            'teaching_methods' => 'Demonstration, drills',
            'teaching_resources' => 'Instruction charts, textbook',
            'assessment_tools' => 'Observation checklist',
            'references' => 'TIE English Form 1, pp. 7–11',
        ],
        [
            'month' => 'January',
            'row_order' => 3,
            'main_competence' => 'Listening to and understanding simple oral texts',
            'specific_competences' => 'Identify key details from short spoken announcements',
            'learning_activities' => 'Listening to school announcements and noting key facts',
            'specific_activities' => 'Completing a listening comprehension table',
            'week' => '4',
            'number_of_periods' => 4,
            'teaching_methods' => 'Guided listening, group discussion',
            'teaching_resources' => 'Recorded announcements, worksheets',
            'assessment_tools' => 'Short listening quiz',
            'references' => 'TIE English Form 1, pp. 12–14',
        ],

        // February — 3 rows (weeks 1, 2, 3)
        [
            'month' => 'February',
            'row_order' => 1,
            'main_competence' => 'Using tenses in daily communication',
            'specific_competences' => 'Use simple present tense for daily routines',
            'learning_activities' => 'Constructing sentences about daily habits',
            'specific_activities' => 'Writing a 6-sentence routine paragraph',
            'week' => '1',
            'number_of_periods' => 5,
            'teaching_methods' => 'Guided practice, pair work',
            'teaching_resources' => 'Tense charts, chalkboard',
            'assessment_tools' => 'Written exercises',
            'references' => 'TIE English Form 1, pp. 15–20',
        ],
        [
            'month' => 'February',
            'row_order' => 2,
            'main_competence' => 'Using tenses in daily communication',
            'specific_competences' => 'Use present continuous tense for ongoing actions',
            'learning_activities' => 'Describing pictures showing actions in progress',
            'specific_activities' => 'Picture description in groups of four',
            'week' => '2',
            'number_of_periods' => 4,
            'teaching_methods' => 'Picture talk, group work',
            'teaching_resources' => 'Picture cards, worksheets',
            'assessment_tools' => 'Oral and written quiz',
            'references' => 'TIE English Form 1, pp. 21–26',
        ],
        [
            'month' => 'February',
            'row_order' => 3,
            'main_competence' => 'Using tenses in daily communication',
            'specific_competences' => 'Use simple past tense to narrate past events',
            'learning_activities' => 'Retelling weekend or holiday experiences',
            'specific_activities' => 'Writing a short diary entry in past tense',
            'week' => '3',
            'number_of_periods' => 6,
            'teaching_methods' => 'Storytelling, guided writing',
            'teaching_resources' => 'Irregular verb list, sample diaries',
            'assessment_tools' => 'Paragraph marking rubric',
            'references' => 'TIE English Form 1, pp. 27–32',
        ],

        // March — 3 rows (weeks 1, 2, 3)
        [
            'month' => 'March',
            'row_order' => 1,
            'main_competence' => 'Reading for comprehension and vocabulary building',
            'specific_competences' => 'Skim and scan short passages for specific information',
            'learning_activities' => 'Timed skimming and scanning exercises',
            'specific_activities' => 'Finding dates, names, and main ideas in a passage',
            'week' => '1',
            'number_of_periods' => 4,
            'teaching_methods' => 'Guided reading, think-pair-share',
            'teaching_resources' => 'Class readers, handouts',
            'assessment_tools' => 'Comprehension questions',
            'references' => 'TIE English Form 1, pp. 33–39',
        ],
        [
            'month' => 'March',
            'row_order' => 2,
            'main_competence' => 'Reading for comprehension and vocabulary building',
            'specific_competences' => 'Infer meaning of unfamiliar words from context',
            'learning_activities' => 'Contextual guessing and dictionary practice',
            'specific_activities' => 'Vocabulary matching and sentence construction',
            'week' => '2',
            'number_of_periods' => 5,
            'teaching_methods' => 'Group discussion, dictionary drill',
            'teaching_resources' => 'Dictionaries, word cards',
            'assessment_tools' => 'Vocabulary quiz',
            'references' => 'TIE English Form 1, pp. 40–46',
        ],
        [
            'month' => 'March',
            'row_order' => 3,
            'main_competence' => 'Reading for comprehension and vocabulary building',
            'specific_competences' => 'Summarize short stories in own words',
            'learning_activities' => 'Reading a short story and writing a 5-line summary',
            'specific_activities' => 'Peer review of written summaries',
            'week' => '3',
            'number_of_periods' => 5,
            'teaching_methods' => 'Peer review, guided writing',
            'teaching_resources' => 'Storybooks, summary checklist',
            'assessment_tools' => 'End-of-month comprehension test',
            'references' => 'TIE English Form 1, pp. 47–52',
        ],
    ],
];

$update = callApi($kernel, 'POST', '/api/v1/teacher/scheme-of-work/'.$schemeID.'/update', $token, $payload);
echo "UPDATE status={$update['status']}\n";
echo json_encode($update['body'], JSON_PRETTY_PRINT)."\n";

$view = callApi($kernel, 'GET', '/api/v1/teacher/scheme-of-work/'.$schemeID, $token);
$rows = $view['body']['data']['table'] ?? [];
$byMonth = [];
foreach ($rows as $r) {
    $m = $r['month'] ?? '?';
    $byMonth[$m]['rows'] = ($byMonth[$m]['rows'] ?? 0) + 1;
    $byMonth[$m]['periods'] = ($byMonth[$m]['periods'] ?? 0) + (int) ($r['number_of_periods'] ?? 0);
}
echo "VIEW status={$view['status']} total_rows=".count($rows)."\n";
echo json_encode($byMonth, JSON_PRETTY_PRINT)."\n";
