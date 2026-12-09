# Teacher View Results (My Subjects) — Mobile API

Web UI: `/teacherSubjects` → **select subject** → **View Results**  
Mobile base: `{HOST}/api/v1/teacher`  
Auth: `Authorization: Bearer {token}` (teacher only)

Read-only results viewer (same as website `viewResults(classSubjectID)`).  
Uses `for_view=1` exams so **closed-entry** exams with saved marks still appear.

Unlike Add/Edit, View Results stays available even when `result_button_status` / Add Result is disabled.

Related:
- Add: **`docs/TEACHER_SUBJECT_ADD_RESULTS_API.md`**
- Edit: **`docs/TEACHER_SUBJECT_EDIT_RESULTS_API.md`**

---

## 0. Headers

| Header | Value |
|---|---|
| `Authorization` | `Bearer <token>` |
| `Accept` | `application/json` |

Never send `teacherID` / `schoolID`.

---

## 1. Required flow — select subject first

```text
1. GET /subject-results/view/subjects
      → picker
2. Teacher selects class_subjectID
3. GET /subject-results/view/hub?class_subjectID={id}
      → academic year label + terms + examinations (for_view)
4. Optional: filter examinations by term (first_term / second_term)
5. User picks exam_id
6. Optional: test_week for weekly/monthly tests
7. GET /subject-results/view/marks?class_subjectID={id}&examID={examID}
      → read-only marks table
8. Optional: GET /subjects/{id}/results/{examID}/pdf
```

Without `class_subjectID` on hub/marks → **422** `subject_required`.  
Without `examID` on marks → **422** `exam_required`.

---

## 2. Endpoints

All paths relative to `/api/v1/teacher`.

### 2.1 Select subject (picker)

`GET /subject-results/view/subjects`

**200**

```json
{
  "success": true,
  "mode": "view",
  "can_view_results": true,
  "can_add_results": true,
  "result_button_status": true,
  "message": "Select a subject to view results",
  "subjects": [
    {
      "class_subjectID": 1573,
      "subjectID": 247,
      "subject_name": "Biology",
      "subject_code": "BIO",
      "class_label": "Form 2 - A",
      "classID": 9,
      "subclassID": 21,
      "is_duo_subject": false,
      "my_papers": [],
      "can_add_results": true
    }
  ]
}
```

Always show View Results when the teacher has subjects (`can_view_results: true`).  
`can_add_results` is informational only on this screen.

---

### 2.2 View hub (year + terms + exams)

`GET /subject-results/view/hub?class_subjectID={id}`  
Alias: `GET /subjects/{classSubjectID}/view-results-hub`

**200**

```json
{
  "success": true,
  "mode": "view",
  "can_view_results": true,
  "class_subjectID": 1573,
  "subject_name": "Biology",
  "class_name": "FORM ONE",
  "is_a_level": false,
  "header_academic_yearID": 26,
  "header_academic_year_ids": [26],
  "header_academic_year_label": "2026",
  "terms": ["first_term", "second_term"],
  "is_duo": false,
  "my_papers": [],
  "all_papers": [],
  "examinations": [
    {
      "exam_id": 166,
      "examID": 166,
      "exam_name": "Form One Terminal Demo 2026",
      "year": 2026,
      "year_label": "2026",
      "term": "second_term",
      "enter_result": true,
      "is_term_closed": false,
      "exam_category": "school_exams",
      "has_results": true,
      "results_count": 12,
      "read_only": true,
      "start_date": "2026-06-01",
      "end_date": "2026-06-12"
    }
  ],
  "next_steps": {
    "filter_term": "Client filter examinations[].term (first_term / second_term)",
    "marks": "GET /subject-results/view/marks?class_subjectID=1573&examID={examID}",
    "pdf": "GET /subjects/1573/results/{examID}/pdf"
  },
  "message": "Subject view-results hub ready — pick an exam to load marks (read-only)"
}
```

| Field | UI (website) |
|---|---|
| `header_academic_year_label` | Read-only Academic Year box |
| `terms` / `examinations[].term` | Term filter dropdown |
| `examinations` | Exam select (`for_view=1`) |
| `has_results` / `results_count` | Prefer exams with marks |
| `read_only` | Always true on this screen |

Exams may include those with `enter_result=false` if marks were already saved (same as website View Results).

---

### 2.3 Load marks (read-only)

`GET /subject-results/view/marks?class_subjectID={id}&examID={examID}`  

Aliases:
- `GET /subjects/{classSubjectID}/results/{examID}/view`
- `GET /subjects/{classSubjectID}/results/{examID}` (Teaching API)

Optional query: `test_week`, `componentID`, `all_subclasses=1`.

**200**

```json
{
  "success": true,
  "mode": "view",
  "read_only": true,
  "class_subjectID": 1573,
  "examID": 166,
  "class_name": "FORM ONE",
  "is_a_level": false,
  "has_ca": false,
  "is_duo": false,
  "duo_papers": [],
  "paper_max_total": null,
  "available_test_weeks": [],
  "attendance": {},
  "attendance_has_records": false,
  "results": [
    {
      "studentID": 901,
      "student_id": 901,
      "student_name": "Jane Doe",
      "admission_number": "F1-001",
      "examination_number": "1234/0001",
      "gender": "Female",
      "marks": 72,
      "exam_marks": 72,
      "ca_marks": 0,
      "total_marks": 72,
      "avg_marks": 72,
      "grade": "B",
      "remark": "Good",
      "paper_marks": null,
      "result_id": 501
    }
  ],
  "total_results": 1,
  "next_steps": {
    "pdf": "GET /subjects/1573/results/166/pdf"
  },
  "message": "Results loaded (read-only)"
}
```

| Field | UI |
|---|---|
| `is_duo` / `duo_papers` / `paper_marks` | Duo multi-paper view table |
| `has_ca` / `ca_marks` / `exam_marks` | CA + exam columns when enabled |
| `available_test_weeks` | Week/period filter for tests |
| `attendance` | Absent badges (if recorded) |

Do **not** call save from this screen.

---

### 2.4 Export PDF

`GET /subjects/{classSubjectID}/results/{examID}/pdf`  

Optional: `?test_week=Week of 2026-06-01 to 2026-06-07`

Returns PDF bytes (`Content-Type: application/pdf`).

Also available without exam when website allows, but mobile should pass `examID` after selection.

---

## 3. UI mapping

| Web | API |
|---|---|
| View Results button | Always show if teacher has subjects |
| Subject card | `GET /subject-results/view/subjects` |
| Open modal | `GET /subject-results/view/hub?class_subjectID=` |
| Academic year label | `header_academic_year_label` |
| Term filter | Client filter on `examinations[].term` |
| Exam select | `examinations[].exam_id` |
| Week select (tests) | `test_week` + `available_test_weeks` |
| Results table | `GET /subject-results/view/marks?...` |
| PDF button | `GET /subjects/{id}/results/{examID}/pdf` |

---

## 4. View vs Add vs Edit

| | View | Add | Edit |
|---|---|---|---|
| Subjects | `/subject-results/view/subjects` | `/subject-results/subjects` | `/subject-results/edit/subjects` |
| Hub | `/subject-results/view/hub` (`for_view`) | `/subject-results/hub` (`enter_result`) | `/subject-results/edit/hub` |
| Marks | `/subject-results/view/marks` (read-only) | optional | required then save |
| Save | — | `/subject-results/save` | `/subject-results/save` |
| Gate | always viewable | `can_add_results` | `can_add_results` + `enter_result` |

---

## 5. Quick test

```bash
TOKEN='…'
BASE='http://192.168.100.113:5000/api/v1/teacher'

curl -s -H "Authorization: Bearer $TOKEN" "$BASE/subject-results/view/subjects"

CS=1573
EXAM=166
curl -s -H "Authorization: Bearer $TOKEN" \
  "$BASE/subject-results/view/hub?class_subjectID=$CS"

curl -s -H "Authorization: Bearer $TOKEN" \
  "$BASE/subject-results/view/marks?class_subjectID=$CS&examID=$EXAM"

curl -s -H "Authorization: Bearer $TOKEN" -o results.pdf \
  "$BASE/subjects/$CS/results/$EXAM/pdf"
```

Related: `docs/TEACHER_SUBJECT_ADD_RESULTS_API.md` · `docs/TEACHER_SUBJECT_EDIT_RESULTS_API.md` · `docs/TEACHER_TEACHING_API.md` · `docs/TEACHER_MOBILE_API.md`.
