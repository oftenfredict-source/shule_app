# Teacher Past Papers — Mobile API

Web UI: `/teacherSubjects` → **select subject** → **Past Papers**  
Mobile base: `{HOST}/api/v1/teacher`  
Auth: `Authorization: Bearer {token}` (teacher only)

Same storage as Notes (`subject_notes` with `kind=past_paper`). Path `/past-papers/*` forces that kind — do **not** mix with Notes files in the same list.

Related Notes API: `docs/TEACHER_SUBJECT_NOTES_API.md`

---

## 0. Headers

| Header | Value |
|---|---|
| `Authorization` | `Bearer <token>` |
| `Accept` | `application/json` |
| `Accept-Language` | `en` or `sw` |
| `Content-Type` | `multipart/form-data` for upload/update with file |

Never send `teacherID` / `schoolID`.

---

## 1. Required flow — select subject first

```text
1. GET /past-papers/subjects
      → picker (subject + class + notes_count for past papers)
2. Teacher selects one → keep class_subjectID
3. GET /past-papers?class_subjectID={id}
   or  GET /subjects/{classSubjectID}/past-papers
4. Upload / edit / delete / view / download
```

Without `class_subjectID`, list returns **422** `error_code: "subject_required"`.

---

## 2. Endpoints

All paths relative to `/api/v1/teacher`.

### 2.1 Select subject (picker)

`GET /past-papers/subjects`

**200**

```json
{
  "success": true,
  "kind": "past_paper",
  "message": "Select a subject to manage Past Papers",
  "subjects": [
    {
      "class_subjectID": 318,
      "subjectID": 44,
      "subject_name": "Biology",
      "subject_code": "BIO",
      "class_label": "Form 2 - A",
      "classID": 9,
      "subclassID": 21,
      "level": "O_Level",
      "notes_count": 1,
      "kind": "past_paper"
    }
  ]
}
```

`notes_count` here = number of **past papers** for that subject in the selected academic year.

---

### 2.2 List past papers for subject

`GET /past-papers?class_subjectID={id}`  
Alias: `GET /subjects/{classSubjectID}/past-papers`

**200**

```json
{
  "success": true,
  "kind": "past_paper",
  "class_subjectID": 318,
  "subject_name": "Biology",
  "apply_to_all_available": true,
  "streams_label": "Form 2 A, B",
  "streams": [],
  "notes": [
    {
      "noteID": 22,
      "title": "Midterm 2025 Paper 1",
      "kind": "past_paper",
      "class_subjectID": 318,
      "original_filename": "bio_midterm_p1.pdf",
      "mime_type": "application/pdf",
      "file_kind": "PDF",
      "file_size": 512000,
      "subject_name": "Biology",
      "teacher_name": "Asha Mwangi",
      "created_at": "07/12/2026 10:05",
      "view_url": "https://host/api/v1/teacher/past-papers/22/view",
      "download_url": "https://host/api/v1/teacher/past-papers/22/download",
      "can_manage": true
    }
  ]
}
```

The array is still named `notes` (shared payload with Notes). Filter client-side by `kind: "past_paper"` if needed — list endpoints already return only past papers when using `/past-papers`.

| HTTP | Meaning |
|---|---|
| `422` | Subject not selected |
| `403` | Subject not taught by this teacher |

---

### 2.3 Upload (create)

`POST /past-papers` · `multipart/form-data`

**Single file**

| Field | Required | Notes |
|---|---|---|
| `class_subjectID` | **yes** | From picker |
| `title` | yes | e.g. exam name / year / paper |
| `file` | yes | pdf / doc / docx · max **50 MB** |
| `apply_to_all` | no | `1` / `true` → copy to sibling streams |

**Multi file**

| Field | Required |
|---|---|
| `class_subjectID` | yes |
| `titles[]` | yes (one per file) |
| `files[]` | yes |
| `apply_to_all` | optional |

Do **not** send `kind` on `/past-papers` — the path sets `past_paper`.

**200**

```json
{
  "success": true,
  "message": "Past paper saved successfully",
  "streams_label": "Form 2 - A",
  "note": { "noteID": 22, "kind": "past_paper", "view_url": "…", "…": "…" },
  "notes": [ { "noteID": 22, "…": "…" } ]
}
```

| HTTP | When |
|---|---|
| `403` | Not this teacher’s subject |
| `422` | Validation / no academic year / empty title |
| `500` | Upload failed |

---

### 2.4 Update

`POST /past-papers/{noteID}` · `multipart/form-data`

| Field | Required |
|---|---|
| `title` | yes |
| `file` | no (replace only if sent) |

**200** `{ "success": true, "message": "Past paper updated successfully", "note": {…} }`  
**404** if not owned / missing

---

### 2.5 Delete

`DELETE /past-papers/{noteID}`

**200** `{ "success": true, "message": "Past paper deleted successfully" }`

---

### 2.6 View / download

| Purpose | Endpoint |
|---|---|
| Inline | `GET /past-papers/{noteID}/view` |
| Download | `GET /past-papers/{noteID}/download` |

Binary file + Bearer token. Not JSON.  
(`view_url` / `download_url` from the list already point here.)

---

## 3. UI mapping

| Web | API |
|---|---|
| Subject card → Past Papers | `GET /past-papers/subjects` then list |
| My past papers | `GET /past-papers?class_subjectID=` |
| Upload + Save | `POST /past-papers` |
| Apply to all streams | `apply_to_all=1` |
| Edit / Delete / View | update / delete / view_url |

---

## 4. Quick test

```bash
TOKEN='…'
BASE='http://192.168.100.113:5000/api/v1/teacher'

curl -s -H "Authorization: Bearer $TOKEN" "$BASE/past-papers/subjects"

CS=318
curl -s -H "Authorization: Bearer $TOKEN" \
  "$BASE/past-papers?class_subjectID=$CS"

curl -s -H "Authorization: Bearer $TOKEN" \
  -F "class_subjectID=$CS" -F "title=Midterm 2025 Paper 1" \
  -F "file=@/path/to/paper.pdf" \
  "$BASE/past-papers"
```

Related: `docs/TEACHER_MOBILE_API.md` · Notes: `docs/TEACHER_SUBJECT_NOTES_API.md` · Parent consume: `docs/PARENT_MOBILE_API.md`.
