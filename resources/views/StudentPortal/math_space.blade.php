@extends('StudentPortal.layout')
@section('title', 'Math Space')

@section('content')
<div class="sp-page-head">
    <h1>Mathematics Calculation Space</h1>
    <p>Calculator plus Wolfram|Alpha solver for {{ $classLabel }} — Algebra, Calculus, Geometry, Trigonometry, Statistics and more.</p>
</div>

<div class="sx-math-space">
    <div class="sx-math-tabs" role="tablist">
        <button type="button" class="sx-math-tab is-active" data-tab="solver" role="tab" aria-selected="true">Math Solver</button>
        <button type="button" class="sx-math-tab" data-tab="calculator" role="tab" aria-selected="false">Calculator</button>
    </div>

    {{-- ── Wolfram Solver ── --}}
    <div class="sx-math-tab-panel is-active" id="mathTabSolver" data-panel="solver">
        <div class="sx-math-grid sx-math-grid--solver">
            <section class="sx-math-card" aria-label="Mathematics solver">
                <header class="sx-math-card-head">
                    <h2>Ask a mathematics question</h2>
                    <span class="sx-math-pill">Wolfram|Alpha</span>
                </header>

                <label class="sx-math-label" for="mathTopic">Topic</label>
                <select id="mathTopic" class="sx-math-select">
                    <option value="">Any topic</option>
                    @foreach(($mathTopics ?? []) as $topic)
                        <option value="{{ $topic }}">{{ $topic }}</option>
                    @endforeach
                </select>

                <label class="sx-math-label" for="mathQuestionText">Question (text)</label>
                <textarea id="mathQuestionText" class="sx-math-input" rows="2" placeholder="e.g. solve 2x + 5 = 17, integrate x^2, derivative of sin(x), mean of 2,4,6,8"></textarea>

                <label class="sx-math-label">Equation editor (MathLive)</label>
                <div class="sx-math-mathlive-wrap">
                    <math-field id="mathLiveField" virtual-keyboard-mode="manual"> </math-field>
                </div>
                <p class="sx-math-help">Use the editor for fractions, powers, integrals and symbols. Text and equation are both sent to the solver.</p>

                <div class="sx-math-workspace-actions">
                    <button type="button" class="sx-math-primary-btn" id="mathSolveApiBtn">
                        <i class="fa fa-magic" aria-hidden="true"></i> Solve with Wolfram|Alpha
                    </button>
                    <button type="button" class="sx-math-ghost-btn" id="mathClearSolverBtn">Clear</button>
                </div>
            </section>

            <section class="sx-math-card" aria-label="Solution">
                <header class="sx-math-card-head">
                    <h2>Solution</h2>
                    <span class="sx-math-pill" id="mathSolveStatusPill">Ready</span>
                </header>
                <div id="mathSolveOutput" class="sx-math-solve-output">
                    <div class="sx-math-workspace-hint">
                        Enter a question or build an equation, then tap <strong>Solve</strong>.
                        Step-by-step solutions appear when Wolfram|Alpha provides them.
                    </div>
                </div>
            </section>

            <section class="sx-math-card sx-math-history" aria-label="Saved attempts">
                <header class="sx-math-card-head">
                    <h2>Your recent attempts</h2>
                    <button type="button" class="sx-math-ghost-btn" id="mathRefreshHistoryBtn">Refresh</button>
                </header>
                <ul class="sx-math-attempt-list" id="mathAttemptList">
                    @forelse(($recentMathAttempts ?? []) as $attempt)
                        <li>
                            <button type="button" class="sx-math-attempt-item" data-attempt-id="{{ $attempt->id }}">
                                <span class="sx-math-attempt-q">{{ \Illuminate\Support\Str::limit($attempt->question_text, 90) }}</span>
                                <span class="sx-math-attempt-meta">
                                    <span class="sx-math-attempt-status is-{{ $attempt->status }}">{{ $attempt->status }}</span>
                                    @if($attempt->topic)<span>{{ $attempt->topic }}</span>@endif
                                    <span>{{ optional($attempt->created_at)->format('d M H:i') }}</span>
                                </span>
                            </button>
                        </li>
                    @empty
                        <li class="sx-math-history-empty">No saved attempts yet.</li>
                    @endforelse
                </ul>
            </section>
        </div>
    </div>

    {{-- ── Local calculator (existing) ── --}}
    <div class="sx-math-tab-panel" id="mathTabCalculator" data-panel="calculator" hidden>
        <div class="sx-math-toolbar">
            <div class="sx-math-mode" role="group" aria-label="Angle mode">
                <button type="button" class="sx-math-mode-btn is-active" data-angle="deg" id="mathModeDeg">DEG</button>
                <button type="button" class="sx-math-mode-btn" data-angle="rad" id="mathModeRad">RAD</button>
            </div>
            <div class="sx-math-toolbar-actions">
                <button type="button" class="sx-math-ghost-btn" id="mathClearHistory">Clear history</button>
                <button type="button" class="sx-math-ghost-btn" id="mathClearScratch">Clear pad</button>
            </div>
        </div>

        <div class="sx-math-grid">
            <section class="sx-math-card sx-math-calc" aria-label="Scientific calculator">
                <header class="sx-math-card-head">
                    <h2>Scientific Calculator</h2>
                    <span class="sx-math-pill">Local</span>
                </header>

                <div class="sx-math-display" aria-live="polite">
                    <div class="sx-math-expr" id="mathExpr">0</div>
                    <div class="sx-math-result" id="mathResult"></div>
                </div>

                <div class="sx-math-keys" id="mathKeys">
                    <button type="button" data-act="fn" data-fn="sin">sin</button>
                    <button type="button" data-act="fn" data-fn="cos">cos</button>
                    <button type="button" data-act="fn" data-fn="tan">tan</button>
                    <button type="button" data-act="insert" data-val="π">π</button>
                    <button type="button" data-act="insert" data-val="e">e</button>

                    <button type="button" data-act="fn" data-fn="asin">sin⁻¹</button>
                    <button type="button" data-act="fn" data-fn="acos">cos⁻¹</button>
                    <button type="button" data-act="fn" data-fn="atan">tan⁻¹</button>
                    <button type="button" data-act="insert" data-val="^">xʸ</button>
                    <button type="button" data-act="fn" data-fn="sqrt">√</button>

                    <button type="button" data-act="fn" data-fn="ln">ln</button>
                    <button type="button" data-act="fn" data-fn="log">log</button>
                    <button type="button" data-act="fn" data-fn="abs">|x|</button>
                    <button type="button" data-act="fact">n!</button>
                    <button type="button" data-act="inv">1/x</button>

                    <button type="button" class="sx-math-muted" data-act="clear">AC</button>
                    <button type="button" class="sx-math-muted" data-act="back">⌫</button>
                    <button type="button" class="sx-math-op" data-act="insert" data-val="%">%</button>
                    <button type="button" class="sx-math-op" data-act="insert" data-val="÷">÷</button>
                    <button type="button" class="sx-math-op" data-act="insert" data-val="(">(</button>

                    <button type="button" data-act="insert" data-val="7">7</button>
                    <button type="button" data-act="insert" data-val="8">8</button>
                    <button type="button" data-act="insert" data-val="9">9</button>
                    <button type="button" class="sx-math-op" data-act="insert" data-val="×">×</button>
                    <button type="button" class="sx-math-op" data-act="insert" data-val=")">)</button>

                    <button type="button" data-act="insert" data-val="4">4</button>
                    <button type="button" data-act="insert" data-val="5">5</button>
                    <button type="button" data-act="insert" data-val="6">6</button>
                    <button type="button" class="sx-math-op" data-act="insert" data-val="−">−</button>
                    <button type="button" class="sx-math-op" data-act="ans">Ans</button>

                    <button type="button" data-act="insert" data-val="1">1</button>
                    <button type="button" data-act="insert" data-val="2">2</button>
                    <button type="button" data-act="insert" data-val="3">3</button>
                    <button type="button" class="sx-math-op" data-act="insert" data-val="+">+</button>
                    <button type="button" class="sx-math-eq" data-act="equals">=</button>

                    <button type="button" class="sx-math-zero" data-act="insert" data-val="0">0</button>
                    <button type="button" data-act="insert" data-val=".">.</button>
                    <button type="button" class="sx-math-op" data-act="neg">+/−</button>
                </div>
            </section>

            <section class="sx-math-card sx-math-workspace" aria-label="Expression workspace">
                <header class="sx-math-card-head">
                    <h2>Expression Workspace</h2>
                    <span class="sx-math-pill">Type &amp; solve</span>
                </header>

                <label class="sx-math-label" for="mathWorkspaceInput">Enter an expression</label>
                <textarea id="mathWorkspaceInput" class="sx-math-input" rows="3" placeholder="Examples: (3+5)×2 , sqrt(144) , sin(30) , 2^8"></textarea>

                <div class="sx-math-workspace-actions">
                    <button type="button" class="sx-math-primary-btn" id="mathSolveBtn">Calculate</button>
                    <button type="button" class="sx-math-ghost-btn" id="mathUseCalcBtn">Send to calculator</button>
                </div>

                <div class="sx-math-workspace-out" id="mathWorkspaceOut">
                    <div class="sx-math-workspace-hint">Result appears here after you calculate.</div>
                </div>

                <div class="sx-math-quick">
                    <span class="sx-math-quick-label">Quick inserts</span>
                    <div class="sx-math-quick-row" id="mathQuickInserts">
                        <button type="button" data-insert="sqrt(">√(</button>
                        <button type="button" data-insert="^2">²</button>
                        <button type="button" data-insert="^3">³</button>
                        <button type="button" data-insert="π">π</button>
                        <button type="button" data-insert="sin(">sin(</button>
                        <button type="button" data-insert="cos(">cos(</button>
                        <button type="button" data-insert="tan(">tan(</button>
                        <button type="button" data-insert="log(">log(</button>
                        <button type="button" data-insert="ln(">ln(</button>
                    </div>
                </div>

                <label class="sx-math-label" for="mathScratch">Working-out pad</label>
                <textarea id="mathScratch" class="sx-math-scratch" rows="8" placeholder="Write steps, formulas, or notes while solving…"></textarea>
            </section>

            <section class="sx-math-card sx-math-history" aria-label="Calculation history">
                <header class="sx-math-card-head">
                    <h2>Local history</h2>
                    <span class="sx-math-pill">Session</span>
                </header>
                <ul class="sx-math-history-list" id="mathHistoryList">
                    <li class="sx-math-history-empty">No calculations yet.</li>
                </ul>
            </section>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/mathlive@0.105.3/mathlive-static.css">
<script src="https://cdn.jsdelivr.net/npm/mathlive@0.105.3/mathlive.min.js"></script>
<script>
window.MathJax = {
    tex: { inlineMath: [['\\(', '\\)'], ['$', '$']], displayMath: [['\\[', '\\]'], ['$$', '$$']] },
    options: { skipHtmlTags: ['script', 'noscript', 'style', 'textarea', 'pre', 'code', 'math-field'] }
};
</script>
<script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js" async></script>

<script>
(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const solveUrl = @json(route('student_portal.math.solve'));
    const historyUrl = @json(route('student_portal.math.history'));
    const attemptUrlBase = @json(url('student-portal/math-space/attempts'));

    /* Tabs */
    document.querySelectorAll('.sx-math-tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
            const name = tab.getAttribute('data-tab');
            document.querySelectorAll('.sx-math-tab').forEach(function (t) {
                t.classList.toggle('is-active', t === tab);
                t.setAttribute('aria-selected', t === tab ? 'true' : 'false');
            });
            document.querySelectorAll('.sx-math-tab-panel').forEach(function (panel) {
                const on = panel.getAttribute('data-panel') === name;
                panel.classList.toggle('is-active', on);
                panel.hidden = !on;
            });
        });
    });

    function escapeHtml(s) {
        return String(s ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function typeset(el) {
        if (window.MathJax && MathJax.typesetPromise) {
            return MathJax.typesetPromise([el]).catch(function () {});
        }
        return Promise.resolve();
    }

    function setStatusPill(text, kind) {
        const pill = document.getElementById('mathSolveStatusPill');
        if (!pill) return;
        pill.textContent = text;
        pill.className = 'sx-math-pill' + (kind ? ' is-' + kind : '');
    }

    function latexToPlainHint(latex) {
        if (!latex) return '';
        return String(latex)
            .replace(/\\frac\{([^{}]+)\}\{([^{}]+)\}/g, '($1)/($2)')
            .replace(/\\sqrt\{([^{}]+)\}/g, 'sqrt($1)')
            .replace(/\\cdot/g, '*')
            .replace(/\\times/g, '*')
            .replace(/\\div/g, '/')
            .replace(/\\pi/g, 'pi')
            .replace(/\\left|\\right/g, '')
            .replace(/[{}]/g, '')
            .replace(/\\\\/g, ' ')
            .replace(/\\/g, '')
            .trim();
    }

    function buildQuestionPayload() {
        const text = (document.getElementById('mathQuestionText').value || '').trim();
        const mf = document.getElementById('mathLiveField');
        let latex = '';
        try { latex = (mf && mf.value ? String(mf.value).trim() : ''); } catch (e) {}
        const topic = document.getElementById('mathTopic').value || null;

        // Prefer sending LaTeX separately; API accepts presentation LaTeX per Wolfram docs.
        let question = text;
        if (!question && latex) {
            question = latexToPlainHint(latex) || latex;
        }
        return { question: question, question_latex: latex || null, topic: topic };
    }

    function renderPods(pods) {
        if (!Array.isArray(pods) || !pods.length) return '';
        return pods.map(function (pod) {
            const subs = (pod.subpods || []).map(function (sub) {
                let body = '';
                if (sub.mathml) {
                    body += '<div class="sx-math-pod-mathml">' + sub.mathml + '</div>';
                }
                if (sub.plaintext) {
                    body += '<pre class="sx-math-pod-text">' + escapeHtml(sub.plaintext) + '</pre>';
                }
                if (sub.image && sub.image.src) {
                    body += '<div class="sx-math-pod-img"><img src="' + escapeHtml(sub.image.src) + '" alt="' + escapeHtml(sub.image.alt || pod.title || 'Result') + '" loading="lazy"></div>';
                }
                return '<div class="sx-math-subpod">' +
                    (sub.title ? '<div class="sx-math-subpod-title">' + escapeHtml(sub.title) + '</div>' : '') +
                    body + '</div>';
            }).join('');
            return '<article class="sx-math-pod">' +
                '<h3>' + escapeHtml(pod.title || 'Result') + '</h3>' +
                subs +
                '</article>';
        }).join('');
    }

    function renderMetaNotes(data) {
        let html = '';
        const warnings = data.warnings || [];
        const didyoumeans = data.didyoumeans || [];
        const assumptions = data.assumptions || [];
        if (warnings.length) {
            html += '<div class="sx-math-solution-block"><h3>Warnings</h3><ul class="sx-math-note-list">' +
                warnings.map(function (w) { return '<li>' + escapeHtml(w) + '</li>'; }).join('') +
                '</ul></div>';
        }
        if (didyoumeans.length) {
            html += '<div class="sx-math-solution-block"><h3>Did you mean?</h3><ul class="sx-math-note-list">' +
                didyoumeans.map(function (w) { return '<li>' + escapeHtml(w) + '</li>'; }).join('') +
                '</ul></div>';
        }
        if (assumptions.length) {
            html += '<div class="sx-math-solution-block"><h3>Assumptions</h3><ul class="sx-math-note-list">';
            assumptions.forEach(function (a) {
                const current = (a.values && a.values[0] && a.values[0].desc) ? a.values[0].desc : '';
                const word = a.word ? ('"' + a.word + '"') : (a.type || 'Assumption');
                html += '<li><strong>' + escapeHtml(word) + '</strong>' +
                    (current ? ': ' + escapeHtml(current) : '') + '</li>';
            });
            html += '</ul></div>';
        }
        return html;
    }

    function renderSolution(data) {
        const out = document.getElementById('mathSolveOutput');
        if (!data || !data.success) {
            setStatusPill(data?.status || 'error', data?.status || 'error');
            out.innerHTML = '<div class="sx-math-workspace-error">' + escapeHtml(data?.message || 'Solve failed') + '</div>' + renderMetaNotes(data || {});
            return;
        }

        setStatusPill('Solved', 'success');
        let html = renderMetaNotes(data);
        if (data.result_summary) {
            html += '<div class="sx-math-solution-block"><h3>Result</h3><pre class="sx-math-pod-text">' + escapeHtml(data.result_summary) + '</pre></div>';
        }
        if (data.steps_text) {
            html += '<div class="sx-math-solution-block"><h3>Step-by-step</h3><pre class="sx-math-pod-text sx-math-steps">' + escapeHtml(data.steps_text) + '</pre></div>';
        }
        html += '<div class="sx-math-solution-block"><h3>Detailed pods</h3>' + renderPods(data.pods || []) + '</div>';
        if (data.response_ms != null) {
            html += '<div class="sx-math-solve-meta">Solved in ' + escapeHtml(String(data.response_ms)) + ' ms · Full Results API</div>';
        }
        out.innerHTML = html || '<div class="sx-math-workspace-hint">No displayable content.</div>';
        typeset(out);
    }

    function renderAttemptList(attempts) {
        const list = document.getElementById('mathAttemptList');
        if (!attempts || !attempts.length) {
            list.innerHTML = '<li class="sx-math-history-empty">No saved attempts yet.</li>';
            return;
        }
        list.innerHTML = attempts.map(function (a) {
            const q = escapeHtml((a.question_text || '').slice(0, 90));
            const when = a.created_at ? escapeHtml(String(a.created_at).replace('T', ' ').slice(0, 16)) : '';
            return '<li><button type="button" class="sx-math-attempt-item" data-attempt-id="' + a.id + '">' +
                '<span class="sx-math-attempt-q">' + q + '</span>' +
                '<span class="sx-math-attempt-meta">' +
                '<span class="sx-math-attempt-status is-' + escapeHtml(a.status || '') + '">' + escapeHtml(a.status || '') + '</span>' +
                (a.topic ? '<span>' + escapeHtml(a.topic) + '</span>' : '') +
                '<span>' + when + '</span></span></button></li>';
        }).join('');
    }

    async function loadHistory() {
        try {
            const res = await fetch(historyUrl, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            });
            const data = await res.json();
            if (data.success) renderAttemptList(data.attempts || []);
        } catch (e) {}
    }

    document.getElementById('mathSolveApiBtn').addEventListener('click', async function () {
        const payload = buildQuestionPayload();
        if (!payload.question) {
            renderSolution({ success: false, status: 'invalid', message: 'Enter a question or equation first.' });
            return;
        }

        setStatusPill('Solving…', 'pending');
        document.getElementById('mathSolveOutput').innerHTML = '<div class="sx-math-workspace-hint">Contacting mathematics solver…</div>';
        document.getElementById('mathSolveApiBtn').disabled = true;

        try {
            const res = await fetch(solveUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify(payload)
            });
            const data = await res.json().catch(function () {
                return { success: false, status: 'error', message: 'Invalid server response.' };
            });
            renderSolution(data);
            loadHistory();
        } catch (e) {
            renderSolution({ success: false, status: 'error', message: 'Network error while solving. Please try again.' });
        } finally {
            document.getElementById('mathSolveApiBtn').disabled = false;
        }
    });

    document.getElementById('mathClearSolverBtn').addEventListener('click', function () {
        document.getElementById('mathQuestionText').value = '';
        document.getElementById('mathTopic').value = '';
        const mf = document.getElementById('mathLiveField');
        try { if (mf) mf.value = ''; } catch (e) {}
        setStatusPill('Ready');
        document.getElementById('mathSolveOutput').innerHTML =
            '<div class="sx-math-workspace-hint">Enter a question or build an equation, then tap <strong>Solve</strong>.</div>';
    });

    document.getElementById('mathRefreshHistoryBtn').addEventListener('click', loadHistory);

    document.getElementById('mathAttemptList').addEventListener('click', async function (e) {
        const btn = e.target.closest('[data-attempt-id]');
        if (!btn) return;
        const id = btn.getAttribute('data-attempt-id');
        setStatusPill('Loading…', 'pending');
        try {
            const res = await fetch(attemptUrlBase + '/' + id, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            });
            const data = await res.json();
            if (!data.success || !data.attempt) {
                renderSolution({ success: false, status: 'error', message: data.message || 'Attempt not found.' });
                return;
            }
            const a = data.attempt;
            document.getElementById('mathQuestionText').value = a.question_text || '';
            if (a.topic) document.getElementById('mathTopic').value = a.topic;
            const mf = document.getElementById('mathLiveField');
            try { if (mf && a.question_latex) mf.value = a.question_latex; } catch (err) {}
            const packed = a.pods_json || {};
            const pods = Array.isArray(packed) ? packed : (packed.pods || []);
            renderSolution({
                success: a.status === 'success',
                status: a.status,
                message: a.wolfram_error || (a.status === 'success' ? 'Saved solution' : 'Saved attempt'),
                result_summary: a.result_summary,
                steps_text: a.steps_text,
                pods: pods,
                assumptions: packed.assumptions || [],
                warnings: packed.warnings || [],
                didyoumeans: packed.didyoumeans || [],
                response_ms: a.response_ms
            });
        } catch (err) {
            renderSolution({ success: false, status: 'error', message: 'Could not load attempt.' });
        }
    });

    /* ───────── Local calculator (unchanged behaviour) ───────── */
    const STORAGE_KEY = 'sx_math_space_v1';
    const exprEl = document.getElementById('mathExpr');
    const resultEl = document.getElementById('mathResult');
    const historyEl = document.getElementById('mathHistoryList');
    const workspaceInput = document.getElementById('mathWorkspaceInput');
    const workspaceOut = document.getElementById('mathWorkspaceOut');
    const scratchEl = document.getElementById('mathScratch');

    let expression = '0';
    let justEvaluated = false;
    let lastAnswer = 0;
    let angleMode = 'deg';
    let history = [];

    try {
        const saved = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
        if (Array.isArray(saved.history)) history = saved.history.slice(0, 40);
        if (typeof saved.scratch === 'string') scratchEl.value = saved.scratch;
        if (saved.angleMode === 'rad' || saved.angleMode === 'deg') angleMode = saved.angleMode;
    } catch (e) {}

    function persist() {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify({
                history: history.slice(0, 40),
                scratch: scratchEl.value || '',
                angleMode: angleMode
            }));
        } catch (e) {}
    }

    function setAngleMode(mode) {
        angleMode = mode === 'rad' ? 'rad' : 'deg';
        document.getElementById('mathModeDeg').classList.toggle('is-active', angleMode === 'deg');
        document.getElementById('mathModeRad').classList.toggle('is-active', angleMode === 'rad');
        persist();
    }
    setAngleMode(angleMode);

    function updateDisplay() { exprEl.textContent = expression || '0'; }

    function formatNumber(n) {
        if (!Number.isFinite(n)) return String(n);
        const abs = Math.abs(n);
        if (abs !== 0 && (abs >= 1e10 || abs < 1e-6)) {
            return n.toExponential(8).replace(/(\.\d*?)0+e/, '$1e').replace(/\.e/, 'e');
        }
        let s = Number(n.toPrecision(12)).toString();
        if (s.indexOf('e') === -1 && s.indexOf('.') !== -1) s = s.replace(/\.?0+$/, '');
        return s;
    }

    function factorial(n) {
        if (!Number.isInteger(n) || n < 0 || n > 170) throw new Error('Factorial needs an integer 0–170');
        let r = 1;
        for (let i = 2; i <= n; i++) r *= i;
        return r;
    }

    function toRad(x) { return angleMode === 'deg' ? (x * Math.PI / 180) : x; }
    function fromRad(x) { return angleMode === 'deg' ? (x * 180 / Math.PI) : x; }

    function preprocess(raw) {
        let s = String(raw || '').trim();
        if (!s) throw new Error('Enter an expression');
        s = s.replace(/(\d+(?:\.\d+)?)\s*%\s*of\s*(\d+(?:\.\d+)?)/gi, '(($1)/100)*($2)');
        s = s.replace(/×/g, '*').replace(/÷/g, '/').replace(/−/g, '-')
            .replace(/π/gi, 'PI').replace(/\be\b/g, 'E').replace(/\^/g, '**')
            .replace(/√\s*\(/g, 'sqrt(').replace(/√\s*([0-9.]+)/g, 'sqrt($1)')
            .replace(/(\d+(?:\.\d+)?)\s*%(?!\s*of)/g, '($1/100)')
            .replace(/(\d+)\s*!/g, 'fact($1)');
        if (/\b(window|document|Function|eval|globalThis|constructor)\b/i.test(s)) throw new Error('Expression not allowed');
        if (/[^0-9+\-*/().,\sA-Za-z_]/.test(s.replace(/\*\*/g, ''))) throw new Error('Invalid characters in expression');
        return s;
    }

    function evaluateExpression(raw) {
        const expr = preprocess(raw);
        const helpers = {
            PI: Math.PI, E: Math.E, abs: Math.abs, sqrt: Math.sqrt, pow: Math.pow, exp: Math.exp,
            floor: Math.floor, ceil: Math.ceil, round: Math.round, min: Math.min, max: Math.max,
            ln: Math.log, log: function (x) { return Math.log(x) / Math.LN10; },
            sin: function (x) { return Math.sin(toRad(x)); },
            cos: function (x) { return Math.cos(toRad(x)); },
            tan: function (x) { return Math.tan(toRad(x)); },
            asin: function (x) { return fromRad(Math.asin(x)); },
            acos: function (x) { return fromRad(Math.acos(x)); },
            atan: function (x) { return fromRad(Math.atan(x)); },
            fact: factorial, Ans: lastAnswer
        };
        const names = Object.keys(helpers);
        const values = names.map(function (k) { return helpers[k]; });
        const fn = Function.apply(null, names.concat(['"use strict"; return (' + expr + ');']));
        const value = fn.apply(null, values);
        if (typeof value !== 'number' || !Number.isFinite(value)) throw new Error('Could not calculate that expression');
        return value;
    }

    function pushHistory(expr, value) {
        history.unshift({ expr: expr, value: formatNumber(value), at: Date.now() });
        history = history.slice(0, 40);
        renderHistory();
        persist();
    }

    function renderHistory() {
        if (!history.length) {
            historyEl.innerHTML = '<li class="sx-math-history-empty">No calculations yet.</li>';
            return;
        }
        historyEl.innerHTML = history.map(function (item, idx) {
            return '<li class="sx-math-history-item"><button type="button" class="sx-math-history-reuse" data-idx="' + idx + '">' +
                '<span class="sx-math-history-expr">' + escapeHtml(item.expr) + '</span>' +
                '<span class="sx-math-history-val">= ' + escapeHtml(item.value) + '</span></button></li>';
        }).join('');
    }

    function appendToken(token) {
        if (justEvaluated) {
            if (/[0-9.]/.test(token) || token === 'π' || token === 'e') expression = token === '.' ? '0.' : token;
            else if (/[+\-×÷^%]/.test(token)) expression = formatNumber(lastAnswer) + token;
            else expression = (token === '(' ? token : formatNumber(lastAnswer) + token);
            justEvaluated = false; resultEl.textContent = ''; updateDisplay(); return;
        }
        if (expression === '0' && /^[1-9]$/.test(token)) expression = token;
        else if (expression === '0' && token === '.') expression = '0.';
        else if (expression === '0' && (token === 'π' || token === 'e' || token === '(')) expression = token;
        else expression += token;
        resultEl.textContent = ''; updateDisplay();
    }

    function wrapFn(name) {
        if (justEvaluated) expression = name + '(' + formatNumber(lastAnswer) + ')';
        else if (/^-?\d+(?:\.\d+)?$/.test(expression) || expression === 'π' || expression === 'e') expression = name + '(' + expression + ')';
        else if (expression === '0') expression = name + '(';
        else expression += name + '(';
        justEvaluated = false; resultEl.textContent = ''; updateDisplay();
    }

    function doEquals() {
        try {
            const value = evaluateExpression(expression);
            lastAnswer = value;
            resultEl.textContent = '= ' + formatNumber(value);
            pushHistory(expression, value);
            expression = formatNumber(value);
            justEvaluated = true;
            updateDisplay();
        } catch (err) {
            resultEl.textContent = err.message || 'Error';
        }
    }

    document.getElementById('mathKeys').addEventListener('click', function (e) {
        const btn = e.target.closest('button[data-act]');
        if (!btn) return;
        const act = btn.getAttribute('data-act');
        if (act === 'insert') { appendToken(btn.getAttribute('data-val')); return; }
        if (act === 'fn') { wrapFn(btn.getAttribute('data-fn')); return; }
        if (act === 'fact') {
            expression = (justEvaluated || /^-?\d+$/.test(expression) ? (justEvaluated ? String(Math.round(lastAnswer)) : expression) : expression) + '!';
            if (!(justEvaluated || /^-?\d+!$/.test(expression) || /!$/.test(expression))) {}
            justEvaluated = false; resultEl.textContent = ''; updateDisplay(); return;
        }
        if (act === 'inv') {
            const base = justEvaluated || /^-?\d+(?:\.\d+)?$/.test(expression) ? (justEvaluated ? formatNumber(lastAnswer) : expression) : null;
            expression = base !== null ? ('1/(' + base + ')') : (expression + '1/(');
            justEvaluated = false; resultEl.textContent = ''; updateDisplay(); return;
        }
        if (act === 'neg') {
            if (justEvaluated) { lastAnswer = -lastAnswer; expression = formatNumber(lastAnswer); updateDisplay(); return; }
            if (/^-?\d+(?:\.\d+)?$/.test(expression)) expression = expression.charAt(0) === '-' ? expression.slice(1) || '0' : ('-' + expression);
            else expression = '-(' + expression + ')';
            updateDisplay(); return;
        }
        if (act === 'ans') { appendToken(formatNumber(lastAnswer)); return; }
        if (act === 'clear') { expression = '0'; justEvaluated = false; resultEl.textContent = ''; updateDisplay(); return; }
        if (act === 'back') {
            if (justEvaluated) { expression = '0'; justEvaluated = false; resultEl.textContent = ''; }
            else expression = expression.length <= 1 ? '0' : expression.slice(0, -1);
            updateDisplay(); return;
        }
        if (act === 'equals') doEquals();
    });

    document.getElementById('mathModeDeg').addEventListener('click', function () { setAngleMode('deg'); });
    document.getElementById('mathModeRad').addEventListener('click', function () { setAngleMode('rad'); });
    document.getElementById('mathSolveBtn').addEventListener('click', function () {
        try {
            const raw = workspaceInput.value;
            const value = evaluateExpression(raw);
            lastAnswer = value;
            workspaceOut.innerHTML = '<div class="sx-math-workspace-expr">' + escapeHtml(raw.trim()) + '</div><div class="sx-math-workspace-result">= ' + escapeHtml(formatNumber(value)) + '</div>';
            pushHistory(raw.trim(), value);
            expression = formatNumber(value); justEvaluated = true; resultEl.textContent = '= ' + formatNumber(value); updateDisplay();
        } catch (err) {
            workspaceOut.innerHTML = '<div class="sx-math-workspace-error">' + escapeHtml(err.message || 'Error') + '</div>';
        }
    });
    document.getElementById('mathUseCalcBtn').addEventListener('click', function () {
        const raw = (workspaceInput.value || '').trim();
        if (!raw) return;
        expression = raw; justEvaluated = false; resultEl.textContent = ''; updateDisplay();
    });
    document.getElementById('mathQuickInserts').addEventListener('click', function (e) {
        const btn = e.target.closest('button[data-insert]');
        if (!btn) return;
        const insert = btn.getAttribute('data-insert');
        const start = workspaceInput.selectionStart || workspaceInput.value.length;
        const end = workspaceInput.selectionEnd || start;
        const val = workspaceInput.value;
        workspaceInput.value = val.slice(0, start) + insert + val.slice(end);
        workspaceInput.focus();
        workspaceInput.setSelectionRange(start + insert.length, start + insert.length);
    });
    historyEl.addEventListener('click', function (e) {
        const btn = e.target.closest('.sx-math-history-reuse');
        if (!btn) return;
        const item = history[parseInt(btn.getAttribute('data-idx'), 10)];
        if (!item) return;
        expression = item.expr; justEvaluated = false; resultEl.textContent = '';
        workspaceInput.value = item.expr; updateDisplay();
    });
    document.getElementById('mathClearHistory').addEventListener('click', function () { history = []; renderHistory(); persist(); });
    document.getElementById('mathClearScratch').addEventListener('click', function () { scratchEl.value = ''; persist(); });
    scratchEl.addEventListener('input', function () { persist(); });

    renderHistory();
    updateDisplay();
})();
</script>
@endsection
