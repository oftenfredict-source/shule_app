@php
    $tableId = $tableId ?? 'subjectStatsTable';
    $panelTitle = $panelTitle ?? 'Subject Performance Statistics';
    $schoolTypeLocal = $schoolType ?? 'Secondary';
    $isALevelLocal = (bool) ($isALevelView ?? false);
    $stats = $subjectStats ?? [];
    if (!empty($stats)) {
        ksort($stats);
    }
    $gradesToLoop = ($schoolTypeLocal === 'Primary')
        ? ['A', 'B', 'C', 'D', 'E', 'F']
        : ($isALevelLocal ? ['A', 'B', 'C', 'D', 'E', 'S', 'F'] : ['A', 'B', 'C', 'D', 'F']);
    $ptMap = ($schoolTypeLocal === 'Primary')
        ? ['A' => 5, 'B' => 4, 'C' => 3, 'D' => 2, 'E' => 1, 'F' => 0]
        : ($isALevelLocal
            ? ['A' => 1, 'B' => 2, 'C' => 3, 'D' => 4, 'E' => 5, 'S' => 6, 'F' => 7]
            : ['A' => 1, 'B' => 2, 'C' => 3, 'D' => 4, 'F' => 5]);

    $built = [];
    foreach ($stats as $subjectName => $grades) {
        $sTotal = 0;
        $sPoints = 0;
        foreach ($gradesToLoop as $sg) {
            $c = (int) ($grades[$sg]['total'] ?? 0);
            $sTotal += $c;
            $sPoints += $c * ($ptMap[$sg] ?? 0);
        }
        $sGPANum = $sTotal > 0 ? ($sPoints / $sTotal) : 0.0;
        $sGPA = number_format($sGPANum, 2);

        if ($schoolTypeLocal === 'Primary') {
            if ($sTotal === 0) $subjectGrade = 'Incomplete';
            elseif ($sGPANum >= 4.5) $subjectGrade = 'A';
            elseif ($sGPANum >= 3.5) $subjectGrade = 'B';
            elseif ($sGPANum >= 2.5) $subjectGrade = 'C';
            elseif ($sGPANum >= 1.5) $subjectGrade = 'D';
            elseif ($sGPANum >= 0.5) $subjectGrade = 'E';
            else $subjectGrade = 'F';
        } else {
            if ($sTotal === 0) $subjectGrade = 'Incomplete';
            elseif ($sGPANum <= 1.5) $subjectGrade = 'A';
            elseif ($sGPANum <= 2.5) $subjectGrade = 'B';
            elseif ($sGPANum <= 3.5) $subjectGrade = 'C';
            elseif ($sGPANum <= 4.5) $subjectGrade = 'D';
            elseif ($isALevelLocal && $sGPANum <= 5.5) $subjectGrade = 'E';
            elseif ($isALevelLocal && $sGPANum <= 6.5) $subjectGrade = 'S';
            else $subjectGrade = 'F';
        }

        $remarkClass = 'bg-inc';
        $remarkText = 'Incomplete';
        $competency = 'Incomplete';
        if ($sTotal > 0) {
            if ($schoolTypeLocal === 'Secondary') {
                if ($subjectGrade === 'A') { $remarkClass = 'bg-grade-a'; $remarkText = 'Excellent'; $competency = 'Grade A (Excellent)'; }
                elseif ($subjectGrade === 'B') { $remarkClass = 'bg-pass'; $remarkText = 'Very Good'; $competency = 'Grade B (Very Good)'; }
                elseif ($subjectGrade === 'C') { $remarkClass = 'bg-warning'; $remarkText = 'Good'; $competency = 'Grade C (Good)'; }
                elseif ($subjectGrade === 'D') {
                    $remarkClass = 'bg-orange-bootstrap';
                    $remarkText = $isALevelLocal ? 'Average' : 'Satisfactory';
                    $competency = 'Grade D (' . $remarkText . ')';
                } elseif ($isALevelLocal && $subjectGrade === 'E') {
                    $remarkClass = 'bg-orange-bootstrap'; $remarkText = 'Satisfactory'; $competency = 'Grade E (Satisfactory)';
                } elseif ($isALevelLocal && $subjectGrade === 'S') {
                    $remarkClass = 'bg-orange-bootstrap'; $remarkText = 'Subsidiary'; $competency = 'Grade S (Subsidiary)';
                } elseif ($subjectGrade === 'F') {
                    $remarkClass = 'bg-fail'; $remarkText = 'Fail'; $competency = 'Grade F (Fail)';
                }
            } else {
                if ($subjectGrade === 'Incomplete') {
                    $remarkClass = 'bg-info'; $remarkText = 'Incomplete'; $competency = 'Incomplete';
                } elseif (in_array($subjectGrade, ['A', 'B', 'C', 'D'], true)) {
                    $remarkClass = 'bg-success'; $remarkText = 'Pass'; $competency = 'Grade ' . $subjectGrade . ' (Pass)';
                } else {
                    $remarkClass = 'bg-danger'; $remarkText = 'Fail'; $competency = 'Grade ' . $subjectGrade . ' (Fail)';
                }
            }
        }

        $built[] = [
            'subject' => $subjectName,
            'grades' => $grades,
            'gpa' => $sGPA,
            'gpa_num' => $sGPANum,
            'grade' => $subjectGrade,
            'competency' => $competency,
            'remark_class' => $remarkClass,
            'remark_text' => $remarkText,
        ];
    }

    $ranked = $built;
    usort($ranked, function ($a, $b) use ($schoolTypeLocal) {
        return ($schoolTypeLocal === 'Primary')
            ? ($b['gpa_num'] <=> $a['gpa_num'])
            : ($a['gpa_num'] <=> $b['gpa_num']);
    });
    $rankMap = [];
    $rankTotal = max(1, count($ranked));
    foreach ($ranked as $i => $item) {
        $rankMap[$item['subject']] = ($i + 1) . '/' . $rankTotal;
    }
    $genderFilter = !empty($filters['gender']) && $filters['gender'] != '' ? ucfirst(strtolower($filters['gender'])) : null;
@endphp

<div class="card border-0 shadow-sm sx-subject-stats-panel">
    <div class="card-header bg-primary-custom text-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="mb-0"><i class="bi bi-graph-up-arrow"></i> {{ $panelTitle }}</h5>
        @if(!empty($built))
            <button type="button"
                    class="btn btn-sm btn-light text-danger fw-bold btn-export-subject-stats-pdf"
                    data-table-id="{{ $tableId }}"
                    data-title="{{ $panelTitle }}">
                <i class="bi bi-file-pdf"></i> Download PDF
            </button>
        @endif
    </div>
    <div class="card-body">
        @if(empty($built))
            <div class="alert alert-info mb-0">
                <i class="bi bi-info-circle"></i> Hakuna subject statistics kwa filters ulizochagua. Chagua exam/class kisha Filter results.
            </div>
        @else
            <div class="result-color-def-container mb-3">
                <div class="result-color-def-title">Remark Color Definition</div>
                <div class="result-color-blocks">
                    @if($schoolTypeLocal === 'Secondary')
                        <div class="result-color-block result-color-excellent">A - Excellent</div>
                        <div class="result-color-block result-color-pass">B - Very Good</div>
                        <div class="result-color-block bg-warning text-dark">C - Good</div>
                        <div class="result-color-block bg-orange-bootstrap text-white">D - {{ $isALevelLocal ? 'Average' : 'Satisfactory' }}</div>
                        @if($isALevelLocal)
                            <div class="result-color-block bg-orange-bootstrap text-white">E - Satisfactory</div>
                            <div class="result-color-block bg-orange-bootstrap text-white">S - Subsidiary</div>
                        @endif
                        <div class="result-color-block result-color-fail">F - Fail</div>
                        <div class="result-color-block result-color-inc">Incomplete</div>
                    @else
                        <div class="result-color-block result-color-pass">Pass</div>
                        <div class="result-color-block result-color-fail">Failed</div>
                        <div class="result-color-block result-color-inc">Incomplete</div>
                    @endif
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-sm mb-0" id="{{ $tableId }}">
                    <thead class="bg-primary-custom text-white">
                        <tr>
                            <th>Subject</th>
                            @foreach($gradesToLoop as $g)
                                <th>{{ $g }}</th>
                            @endforeach
                            <th>GPA</th>
                            <th>Rank</th>
                            <th>Competency Level</th>
                            <th>Grade</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($built as $row)
                            <tr>
                                <td><strong>{{ $row['subject'] }}</strong></td>
                                @foreach($gradesToLoop as $grade)
                                    @php
                                        $maleCount = $row['grades'][$grade]['male'] ?? 0;
                                        $femaleCount = $row['grades'][$grade]['female'] ?? 0;
                                        $total = $row['grades'][$grade]['total'] ?? 0;
                                    @endphp
                                    <td>
                                        <div class="text-center">
                                            @if($genderFilter)
                                                <strong>{{ $genderFilter === 'Male' ? $maleCount : $femaleCount }}</strong>
                                            @else
                                                <strong>{{ $total }}</strong>
                                                <br>
                                                <small class="text-muted">M: {{ $maleCount }}, F: {{ $femaleCount }}</small>
                                            @endif
                                        </div>
                                    </td>
                                @endforeach
                                <td class="text-center fw-bold" style="background-color:#f8f9fa;">{{ $row['gpa'] }}</td>
                                <td class="text-center fw-bold">{{ $rankMap[$row['subject']] ?? '-' }}</td>
                                <td class="text-center">{{ $row['competency'] }}</td>
                                <td class="text-center fw-bold">{{ $row['grade'] === 'Incomplete' ? '-' : $row['grade'] }}</td>
                                <td class="text-center colored-remark {{ $row['remark_class'] }}">{{ $row['remark_text'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
