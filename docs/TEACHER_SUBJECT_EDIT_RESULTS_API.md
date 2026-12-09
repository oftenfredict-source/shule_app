# Teacher Edit Results (My Subjects) — Mobile API

Web UI: `/teacherSubjects` → **select subject** → **Edit Result**  
Mobile base: `{HOST}/api/v1/teacher`  
Auth: `Authorization: Bearer {token}` (teacher only)

Same subject-first modal as **Add Result**, but marks are **loaded first**, then updated.  
Web calls `editResults(classSubjectID)` → `addResults(classSubjectID, true)`.

Gate: school `result_button_status` / `capabilities.can_add_results`. Hide Edit Result when `can_add_results === false`.  
Only exams with `enter_result` stay editable (same as website).

Related Add flow: **`docs/TEACHER_SUBJECT_ADD_RESULTS_API.md`**.  
Related View flow: **`docs/TEACHER_SUBJECT_VIEW_RESULTS_API.md`**.

---

## 0. Headers

| Header | Value |
|---|---|
| `Authorization` | `Bearer <token>` |
| `Accept` | `application/json` |
| `Content-Type` | `application/json` (or form fields for save) |

Never send `teacherID` / `schoolID`.

---

## 1. Required flow — select subject first

```text
1. GET /subject-results/edit/subjects
      → picker (only if can_add_results)
2. Teacher selects class_subjectID
3. GET /subject-results/edit/hub?class_subjectID={id}
      → duo papers + examinations (has_results / results_count)
4. If is_duo: pick componentID from my_papers
5. GET /subject-students?class_subjectID={id}
      → students (only can_enter_result for marks)
6. User picks exam_id from hub.examinations (prefer has_results=true)
7. GET /subject-results/edit/marks?class_subjectID={id}&examID={examID}
      → fill form with existing marks
8. Optional: exam attendance lock for Absent students
9. Optional Excel: template / parse / upload
10. POST /subject-results/save  (same as Add Result)
```

Without `class_subjectID` on hub/marks → **422** `subject_required`.  
Without `examID` on marks → **422** `exam_required`.

---

## 2. Endpoints

All paths relative to `/api/v1/teacher`.

### 2.1 Select subject (picker)

`GET /subject-results/edit/subjects`

Same payload as Add Result subjects, with `mode: "edit"`.

**200**

```json
{
  "success": true,
  "mode": "edit",
  "can_add_results": true,
  "result_button_status": true,
  "message": "Select a subject to edit results",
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

If `can_add_results` is false, hide Edit Result for the whole school.

---

### 2.2 Edit hub (papers + exams + has_results)

`GET /subject-results/edit/hub?class_subjectID={id}`  
Alias: `GET /subjects/{classSubjectID}/edit-results-hub`

**200**

```json
{
  "success": true,
  "mode": "edit",
  "can_add_results": true,
  "class_subjectID": 1573,
  "subject_name": "Biology",
  "is_duo": false,
  "my_papers": [],
  "all_papers": [],
  "examinations": [
    {
      "exam_id": 166,
      "exam_name": "Form One Terminal Demo 2026",
      "year": 2026,
      "year_label": "2026",
      "enter_result": true,
      "exam_category": "school_exams",
      "term": "second_term",
      "is_term_closed": false,
      "has_results": true,
      "results_count": 12,
      "editable": true,
      "start_date": "2026-06-01",
      "end_date": "2026-06-12"
    }
  ],
  "next_steps": {
    "students": "GET /subject-students?class_subjectID=1573",
    "existing_marks": "GET /subject-results/edit/marks?class_subjectID=1573&examID={examID}",
    "excel_template": "GET /subjects/1573/results/{examID}/template",
    "excel_parse": "POST /results/parse-excel",
    "excel_upload": "POST /results/upload-excel",
    "save": "POST /subject-results/save"
  },
  "message": "Subject edit-results hub ready — load existing marks after picking an exam"
}
```

| Field | UI |
|---|---|
| `is_duo` / `my_papers` | Paper picker before exam (web DUO flow) |
| `examinations` | Entry-open exams (`enter_result`), sorted with `has_results` first |
| `has_results` / `results_count` | Prefer these for Edit; empty exams still allowed |
| `editable` | `enter_result && !is_term_closed` |
| `is_term_closed` | Disable editing if true |

For **View Results** (closed exams too):  
`GET /subjects/{classSubjectID}/examinations?for_view=1`

---

### 2.3 Students for the form

`GET /subject-students?class_subjectID={id}`  

See **`docs/TEACHER_SUBJECT_STUDENTS_API.md`**.

Only show mark inputs when `can_enter_result === true`. Grey out inactive enrollments.

---

### 2.4 Load existing marks (required for Edit)

`GET /subject-results/edit/marks?class_subjectID={id}&examID={examID}`  

Aliases:
- `GET /subjects/{classSubjectID}/results/{examID}/edit`
- `GET /subjects/{classSubjectID}/results/{examID}` (Teaching API shape)

Optional query: `componentID` (duo), `test_week` (weekly/monthly tests).

**200**

```json
{
  "success": true,
  "mode": "edit",
  "class_subjectID": 1573,
  "examID": 166,
  "componentID": null,
  "test_week": null,
  "results": [
    {
      "studentID": 901,
      "student_id": 901,
      "student_name": "Jane Doe",
      "admission_number": "F1-001",
      "marks": 72,
      "grade": "B",
      "remark": "",
      "result_id": 501,
      "exam_id": 166
    }
  ],
  "total_results": 1,
  "message": "Existing marks loaded — edit then save"
}
```

If `total_results === 0`, form starts empty (same as Add Result for that exam).

---

### 2.5 Save (same as Add Result / website)

`POST /subject-results/save`

```json
{
  "class_subjectID": 1573,
  "examID": 166,
  "componentID": null,
  "test_week": null,
  "all_subclasses": 0,
  "results": [
    { "studentID": 901, "marks": 80, "grade": "A", "remark": "" },
    { "studentID": 902, "marks": 55, "grade": "C", "remark": "" }
  ]
}
```

`results` may also be a **JSON string** (large classes).

| Field | Notes |
|---|---|
| `componentID` | Required for duo when teacher edits one paper |
| `test_week` | Weekly/monthly tests period label when exam needs it |
| Marks | Respect paper `max_marks` for duo; else typically 0–100 |

**200** success. **409** week/test already locked. **422** validation. **403** entry closed / unauthorized.

Alternate: `POST /results/save` (snake_case Teaching API). Prefer **`/subject-results/save`**.

---

### 2.6 Excel Import/Export (Edit)

Same helpers as Add Result (enabled when exam allows direct marks / `allow_no_format`):

| Action | Endpoint |
|---|---|
| Template (export blank/filled template) | `GET /subjects/{classSubjectID}/results/{examID}/template` |
| Parse only (fill form, do not save) | `POST /results/parse-excel` (multipart) |
| Upload/save | `POST /results/upload-excel` |

Multipart fields for parse/upload: `class_subject_id`, `exam_id`, `excel_file` (`.xlsx` / `.xls`).

---

## 3. UI mapping

| Web | API |
|---|---|
| Edit Result button | Show if `can_add_results` |
| Subject card | `GET /subject-results/edit/subjects` |
| Open modal | `GET /subject-results/edit/hub?class_subjectID=` |
| Duo paper select | `my_papers[].componentID` |
| Exam select | `examinations[].exam_id` (prefer `has_results`) |
| Prefill marks | `GET /subject-results/edit/marks?...` |
| Student grid | `GET /subject-students` |
| Save | `POST /subject-results/save` |
| Excel Export / Import | template / parse-excel / upload-excel |

---

## 4. Add vs Edit

| | Add Result | Edit Result |
|---|---|---|
| Subjects | `/subject-results/subjects` | `/subject-results/edit/subjects` |
| Hub | `/subject-results/hub` | `/subject-results/edit/hub` (+ `has_results`) |
| Load marks | optional | **required** before editing |
| Save | `/subject-results/save` | same |
| Gate | `enter_result` | same |

---

## 5. Quick test

```bash
TOKEN='…'
BASE='http://192.168.100.113:5000/api/v1/teacher'

curl -s -H "Authorization: Bearer $TOKEN" "$BASE/subject-results/edit/subjects"

CS=1573
EXAM=166
curl -s -H "Authorization: Bearer $TOKEN" \
  "$BASE/subject-results/edit/hub?class_subjectID=$CS"

curl -s -H "Authorization: Bearer $TOKEN" \
  "$BASE/subject-results/edit/marks?class_subjectID=$CS&examID=$EXAM"

curl -s -H "Authorization: Bearer $TOKEN" -H "Content-Type: application/json" \
  -d '{"class_subjectID":1573,"examID":166,"results":[{"studentID":901,"marks":80}]}' \
  "$BASE/subject-results/save"
```

Related: `docs/TEACHER_SUBJECT_ADD_RESULTS_API.md` · `docs/TEACHER_SUBJECT_VIEW_RESULTS_API.md` · `docs/TEACHER_SUBJECT_STUDENTS_API.md` · `docs/TEACHER_EXAM_API.md` · `docs/TEACHER_MOBILE_API.md`.
