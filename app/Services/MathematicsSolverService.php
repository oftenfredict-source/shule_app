<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Wolfram|Alpha Full Results API client.
 *
 * @see https://products.wolframalpha.com/api/documentation
 */
class MathematicsSolverService
{
    public const TOPICS = [
        'Algebra',
        'Calculus',
        'Geometry',
        'Trigonometry',
        'Statistics',
        'Arithmetic',
        'Other',
    ];

    /**
     * @return array{
     *   ok: bool,
     *   status: string,
     *   message: string,
     *   result_summary: ?string,
     *   steps_text: ?string,
     *   pods: array<int, array<string, mixed>>,
     *   assumptions: array<int, array<string, mixed>>,
     *   warnings: array<int, string>,
     *   didyoumeans: array<int, string>,
     *   wolfram_success: ?string,
     *   wolfram_error: ?string,
     *   response_ms: int
     * }
     */
    public function solve(string $question, ?string $topic = null, ?string $latex = null): array
    {
        $started = microtime(true);
        $question = trim($question);
        $latex = $latex !== null ? trim($latex) : null;

        if ($question === '' && ($latex === null || $latex === '')) {
            return $this->failure('invalid', 'Please enter a mathematical question.', (int) ((microtime(true) - $started) * 1000));
        }

        if (mb_strlen($question) > 1000 || ($latex && mb_strlen($latex) > 2000)) {
            return $this->failure('invalid', 'Question is too long.', (int) ((microtime(true) - $started) * 1000));
        }

        $appId = (string) config('services.wolfram.app_id');
        $apiUrl = rtrim((string) config('services.wolfram.api_url', 'https://api.wolframalpha.com/v2/query'), '?&');
        $timeout = max(5, (int) config('services.wolfram.timeout', 25));
        $units = (string) config('services.wolfram.units', 'metric');
        if (!in_array($units, ['metric', 'nonmetric'], true)) {
            $units = 'metric';
        }

        if ($appId === '') {
            return $this->failure(
                'error',
                'Mathematics solver is not configured. Ask your administrator to set WOLFRAM_APP_ID.',
                (int) ((microtime(true) - $started) * 1000)
            );
        }

        // Docs: presentation LaTeX / MathML are accepted as input for math queries.
        $input = $this->buildInput($question, $topic, $latex);

        $primary = $this->queryApi($apiUrl, $appId, [
            'input' => $input,
            'output' => 'json',
            'format' => 'plaintext,image,mathml',
            'units' => $units,
            // Docs timeout parameters
            'scantimeout' => (string) min(8.0, max(3.0, $timeout * 0.4)),
            'podtimeout' => (string) min(8.0, max(4.0, $timeout * 0.4)),
            'formattimeout' => (string) min(12.0, max(8.0, $timeout * 0.5)),
            'parsetimeout' => (string) min(8.0, max(5.0, $timeout * 0.3)),
            'totaltimeout' => (string) min(20.0, max(10.0, (float) $timeout)),
            // Docs: reinterpret helps otherwise-ununderstood queries
            'reinterpret' => 'true',
        ], $timeout);

        $ms = (int) ((microtime(true) - $started) * 1000);

        if (!$primary['transport_ok']) {
            return $this->failure($primary['status'], $primary['message'], $ms, null, $primary['message']);
        }

        $queryResult = $primary['queryresult'];
        $success = $this->isTrue($queryResult['success'] ?? false);
        $errorFlag = $this->isTrue($queryResult['error'] ?? false)
            || (is_array($queryResult['error'] ?? null) && !empty($queryResult['error']));
        $errorMsg = is_array($queryResult['error'] ?? null)
            ? (string) ($queryResult['error']['msg'] ?? 'Wolfram|Alpha reported an error.')
            : null;

        $warnings = $this->extractWarnings($queryResult);
        $didyoumeans = $this->extractDidYouMeans($queryResult);
        $assumptions = $this->extractAssumptions($queryResult);

        if ($errorFlag && !$success) {
            return array_merge(
                $this->failure('error', $errorMsg ?: 'Wolfram|Alpha could not process this question.', $ms, 'false', $errorMsg),
                compact('assumptions', 'warnings', 'didyoumeans')
            );
        }

        if (!$success) {
            $tips = [];
            if (!empty($queryResult['tips']['text'])) {
                $tips[] = (string) $queryResult['tips']['text'];
            }
            foreach ($didyoumeans as $dym) {
                $tips[] = 'Did you mean: ' . $dym . '?';
            }
            if (!empty($queryResult['languagemsg']['english'])) {
                $tips[] = (string) $queryResult['languagemsg']['english'];
            }

            $message = $tips
                ? implode(' ', array_slice($tips, 0, 3))
                : 'No mathematical interpretation was found. Rephrase the question or check the expression.';

            return array_merge(
                $this->failure('invalid', $message, $ms, 'false'),
                compact('assumptions', 'warnings', 'didyoumeans')
            );
        }

        $pods = $this->normalizePods($queryResult['pods'] ?? []);
        [$summary, $steps] = $this->extractSummaryAndSteps($pods);

        // Docs: use each state's `input` attribute for podstate (preferred over bare state names).
        $stepState = $this->findStepByStepStateInput($queryResult['pods'] ?? []);
        if (($steps === null || trim($steps) === '') && $stepState) {
            $follow = $this->queryApi($apiUrl, $appId, [
                'input' => $input,
                'output' => 'json',
                'format' => 'plaintext,image,mathml',
                'units' => $units,
                'podstate' => $stepState,
                'totaltimeout' => (string) min(20.0, max(10.0, (float) $timeout)),
                'reinterpret' => 'true',
            ], $timeout);

            if ($follow['transport_ok'] && !empty($follow['queryresult']['pods'])) {
                $stepPods = $this->normalizePods($follow['queryresult']['pods']);
                $pods = $this->mergePods($pods, $stepPods);
                [, $steps] = $this->extractSummaryAndSteps($pods);
            }
        }

        $ms = (int) ((microtime(true) - $started) * 1000);

        if (($summary === null || trim($summary) === '') && empty($pods)) {
            return array_merge(
                $this->failure('invalid', 'No solution content was returned for this question.', $ms, 'true'),
                compact('assumptions', 'warnings', 'didyoumeans')
            );
        }

        $timedOutNote = trim((string) ($queryResult['timedout'] ?? ''));
        if ($timedOutNote !== '') {
            $warnings[] = 'Some result topics timed out on Wolfram|Alpha (' . $timedOutNote . '). Showing available pods.';
        }

        return [
            'ok' => true,
            'status' => 'success',
            'message' => 'Solution ready.',
            'result_summary' => $summary,
            'steps_text' => $steps,
            'pods' => $pods,
            'assumptions' => $assumptions,
            'warnings' => $warnings,
            'didyoumeans' => $didyoumeans,
            'wolfram_success' => 'true',
            'wolfram_error' => null,
            'response_ms' => $ms,
        ];
    }

    /**
     * @param  array<string, scalar>  $params
     * @return array{transport_ok:bool,status:string,message:string,queryresult:array}
     */
    private function queryApi(string $apiUrl, string $appId, array $params, int $httpTimeout): array
    {
        try {
            $response = Http::timeout($httpTimeout)
                ->acceptJson()
                ->get($apiUrl, array_merge(['appid' => $appId], $params));
        } catch (Throwable $e) {
            Log::warning('Wolfram|Alpha Full Results request failed', ['message' => $e->getMessage()]);
            $isTimeout = stripos($e->getMessage(), 'timed out') !== false
                || stripos($e->getMessage(), 'timeout') !== false
                || stripos($e->getMessage(), 'cURL error 28') !== false;

            return [
                'transport_ok' => false,
                'status' => $isTimeout ? 'timeout' : 'error',
                'message' => $isTimeout
                    ? 'The mathematics solver timed out. Please try a simpler question or try again.'
                    : 'Could not reach the mathematics solver. Please try again shortly.',
                'queryresult' => [],
            ];
        }

        if (in_array($response->status(), [401, 403], true)) {
            return [
                'transport_ok' => false,
                'status' => 'error',
                'message' => 'Mathematics solver credentials were rejected. Check WOLFRAM_APP_ID.',
                'queryresult' => [],
            ];
        }

        if (!$response->successful()) {
            return [
                'transport_ok' => false,
                'status' => 'error',
                'message' => 'Mathematics solver returned an unexpected response (' . $response->status() . ').',
                'queryresult' => [],
            ];
        }

        $payload = $response->json();
        $queryResult = is_array($payload) ? ($payload['queryresult'] ?? null) : null;
        if (!is_array($queryResult)) {
            return [
                'transport_ok' => false,
                'status' => 'error',
                'message' => 'Mathematics solver returned invalid or incomplete data.',
                'queryresult' => [],
            ];
        }

        return [
            'transport_ok' => true,
            'status' => 'success',
            'message' => 'ok',
            'queryresult' => $queryResult,
        ];
    }

    private function buildInput(string $question, ?string $topic, ?string $latex): string
    {
        // Prefer presentation LaTeX from MathLive when present (supported by Full Results API).
        if ($latex !== null && $latex !== '') {
            return $latex;
        }

        $question = trim($question);
        $topic = $topic ? trim($topic) : null;

        // Optional natural-language topic hint for free-form text questions.
        if ($topic && in_array($topic, self::TOPICS, true) && $topic !== 'Other' && $topic !== 'Arithmetic') {
            if (!preg_match('/\b' . preg_quote($topic, '/') . '\b/i', $question)) {
                return $topic . ': ' . $question;
            }
        }

        return $question;
    }

    /**
     * Find podstate input for step-by-step using the official `state.input` attribute.
     *
     * @param  mixed  $pods
     */
    private function findStepByStepStateInput($pods): ?string
    {
        if (!is_array($pods)) {
            return null;
        }
        if (isset($pods['title']) || isset($pods['id'])) {
            $pods = [$pods];
        }

        foreach ($pods as $pod) {
            if (!is_array($pod)) {
                continue;
            }
            $states = $pod['states'] ?? null;
            if (!$states) {
                continue;
            }

            // JSON can be {state: {...}} or {state: [..]} or sometimes flat states list.
            $stateList = $states['state'] ?? $states;
            if (isset($stateList['name']) || isset($stateList['input'])) {
                $stateList = [$stateList];
            }
            if (!is_array($stateList)) {
                continue;
            }

            foreach ($stateList as $state) {
                if (!is_array($state)) {
                    continue;
                }
                $name = strtolower((string) ($state['name'] ?? ''));
                $input = (string) ($state['input'] ?? '');
                if ($input !== '' && (str_contains($name, 'step-by-step') || str_contains($name, 'step by step') || str_contains(strtolower($input), 'step-by-step'))) {
                    return $input;
                }
            }
        }

        return null;
    }

    /**
     * @param  mixed  $pods
     * @return array<int, array<string, mixed>>
     */
    private function normalizePods($pods): array
    {
        if (!is_array($pods)) {
            return [];
        }
        if (isset($pods['title']) || isset($pods['id'])) {
            $pods = [$pods];
        }

        $normalized = [];
        foreach ($pods as $pod) {
            if (!is_array($pod)) {
                continue;
            }

            $subpodsRaw = $pod['subpods'] ?? [];
            if (isset($subpodsRaw['plaintext']) || isset($subpodsRaw['img']) || isset($subpodsRaw['mathml'])) {
                $subpodsRaw = [$subpodsRaw];
            }
            if (!is_array($subpodsRaw)) {
                $subpodsRaw = [];
            }

            $subpods = [];
            foreach ($subpodsRaw as $sub) {
                if (!is_array($sub)) {
                    continue;
                }
                $img = $sub['img'] ?? null;
                $subpods[] = [
                    'title' => (string) ($sub['title'] ?? ''),
                    'plaintext' => isset($sub['plaintext']) ? (string) $sub['plaintext'] : null,
                    'mathml' => isset($sub['mathml']) ? (string) $sub['mathml'] : null,
                    'image' => is_array($img) ? [
                        'src' => (string) ($img['src'] ?? ''),
                        'alt' => (string) ($img['alt'] ?? ''),
                        'title' => (string) ($img['title'] ?? ''),
                        'width' => $img['width'] ?? null,
                        'height' => $img['height'] ?? null,
                    ] : null,
                ];
            }

            $states = [];
            $statesRaw = $pod['states']['state'] ?? ($pod['states'] ?? []);
            if (isset($statesRaw['name']) || isset($statesRaw['input'])) {
                $statesRaw = [$statesRaw];
            }
            if (is_array($statesRaw)) {
                foreach ($statesRaw as $state) {
                    if (!is_array($state)) {
                        continue;
                    }
                    $states[] = [
                        'name' => (string) ($state['name'] ?? ''),
                        'input' => (string) ($state['input'] ?? ''),
                    ];
                }
            }

            $normalized[] = [
                'id' => (string) ($pod['id'] ?? ''),
                'title' => (string) ($pod['title'] ?? 'Result'),
                'scanner' => (string) ($pod['scanner'] ?? ''),
                'position' => (int) ($pod['position'] ?? 0),
                'primary' => $this->isTrue($pod['primary'] ?? false),
                'subpods' => $subpods,
                'states' => $states,
            ];
        }

        usort($normalized, fn ($a, $b) => ($a['position'] <=> $b['position']));

        return $normalized;
    }

    /**
     * @param  array<int, array<string, mixed>>  $base
     * @param  array<int, array<string, mixed>>  $extra
     * @return array<int, array<string, mixed>>
     */
    private function mergePods(array $base, array $extra): array
    {
        $ids = collect($base)->pluck('id')->filter()->all();
        foreach ($extra as $pod) {
            $id = $pod['id'] ?? '';
            if ($id !== '' && in_array($id, $ids, true)) {
                foreach ($base as $i => $existing) {
                    if (($existing['id'] ?? '') === $id) {
                        $base[$i] = $pod;
                    }
                }
                continue;
            }
            $base[] = $pod;
            if ($id !== '') {
                $ids[] = $id;
            }
        }

        return $base;
    }

    /**
     * @param  array<int, array<string, mixed>>  $pods
     * @return array{0:?string,1:?string}
     */
    private function extractSummaryAndSteps(array $pods): array
    {
        $summary = null;
        $stepChunks = [];

        foreach ($pods as $pod) {
            $title = strtolower((string) ($pod['title'] ?? ''));
            $id = strtolower((string) ($pod['id'] ?? ''));
            $isSteps = str_contains($title, 'step')
                || str_contains($id, 'step');

            foreach ($pod['subpods'] as $sub) {
                $text = trim((string) ($sub['plaintext'] ?? ''));
                if ($text === '') {
                    continue;
                }

                $subTitle = strtolower((string) ($sub['title'] ?? ''));
                $subIsSteps = $isSteps || str_contains($subTitle, 'step');

                if ($subIsSteps) {
                    $stepChunks[] = (($sub['title'] ?? '') !== '' ? $sub['title'] . "\n" : '') . $text;
                    continue;
                }

                if ($summary === null && (
                    ($pod['primary'] ?? false)
                    || in_array($title, [
                        'result', 'exact result', 'solution', 'solutions',
                        'derivative', 'indefinite integral', 'definite integral',
                        'expanded form', 'alternate form',
                    ], true)
                )) {
                    $summary = $text;
                } elseif ($summary === null && $title !== 'input interpretation' && $title !== 'input') {
                    $summary = $text;
                }
            }
        }

        return [$summary, !empty($stepChunks) ? implode("\n\n", $stepChunks) : null];
    }

    /**
     * @return array<int, string>
     */
    private function extractWarnings(array $queryResult): array
    {
        $out = [];
        $warnings = $queryResult['warnings'] ?? null;
        if (!$warnings || !is_array($warnings)) {
            return $out;
        }

        foreach (['spellcheck', 'delimiters', 'translation', 'reinterpret'] as $key) {
            $node = $warnings[$key] ?? null;
            if (!$node) {
                continue;
            }
            $list = isset($node[0]) ? $node : [$node];
            foreach ($list as $item) {
                if (!is_array($item)) {
                    continue;
                }
                if (!empty($item['text'])) {
                    $out[] = (string) $item['text'];
                } elseif (!empty($item['word']) && !empty($item['suggestion'])) {
                    $out[] = 'Spelling: "' . $item['word'] . '" → "' . $item['suggestion'] . '"';
                }
            }
        }

        return array_values(array_unique($out));
    }

    /**
     * @return array<int, string>
     */
    private function extractDidYouMeans(array $queryResult): array
    {
        $out = [];
        $dym = $queryResult['didyoumeans'] ?? null;
        if (!$dym) {
            return $out;
        }

        if (isset($dym['val'])) {
            return [(string) $dym['val']];
        }

        // Sometimes wrapped: didyoumeans.didyoumean
        $list = $dym['didyoumean'] ?? $dym;
        if (isset($list['val'])) {
            $list = [$list];
        }
        if (!is_array($list)) {
            return $out;
        }

        foreach ($list as $item) {
            if (is_array($item) && !empty($item['val'])) {
                $out[] = (string) $item['val'];
            }
        }

        return $out;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function extractAssumptions(array $queryResult): array
    {
        $out = [];
        $assumptions = $queryResult['assumptions'] ?? null;
        if (!$assumptions || !is_array($assumptions)) {
            return $out;
        }

        $list = $assumptions['assumption'] ?? $assumptions;
        if (isset($list['type']) || isset($list['word'])) {
            $list = [$list];
        }
        if (!is_array($list)) {
            return $out;
        }

        foreach ($list as $assumption) {
            if (!is_array($assumption)) {
                continue;
            }
            $valuesRaw = $assumption['value'] ?? [];
            if (isset($valuesRaw['name']) || isset($valuesRaw['desc'])) {
                $valuesRaw = [$valuesRaw];
            }
            $values = [];
            if (is_array($valuesRaw)) {
                foreach ($valuesRaw as $value) {
                    if (!is_array($value)) {
                        continue;
                    }
                    $values[] = [
                        'name' => (string) ($value['name'] ?? ''),
                        'desc' => (string) ($value['desc'] ?? ''),
                        'input' => (string) ($value['input'] ?? ''),
                    ];
                }
            }

            $out[] = [
                'type' => (string) ($assumption['type'] ?? ''),
                'word' => (string) ($assumption['word'] ?? ''),
                'template' => (string) ($assumption['template'] ?? ''),
                'values' => $values,
            ];
        }

        return $out;
    }

    private function isTrue(mixed $value): bool
    {
        return $value === true || $value === 'true' || $value === 1 || $value === '1';
    }

    private function failure(
        string $status,
        string $message,
        int $ms,
        ?string $wolframSuccess = null,
        ?string $wolframError = null
    ): array {
        return [
            'ok' => false,
            'status' => $status,
            'message' => $message,
            'result_summary' => null,
            'steps_text' => null,
            'pods' => [],
            'assumptions' => [],
            'warnings' => [],
            'didyoumeans' => [],
            'wolfram_success' => $wolframSuccess,
            'wolfram_error' => $wolframError ?: ($status === 'success' ? null : $message),
            'response_ms' => $ms,
        ];
    }
}
