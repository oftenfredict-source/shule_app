# Teacher Notes — Mobile API

Web UI: `/teacherSubjects` → **select subject** → **Notes**  
(Past Papers use the same endpoints with `kind=past_paper` or `/past-papers/*`.)  
Mobile base: `{HOST}/api/v1/teacher`  
Auth: `Authorization: Bearer {token}` (teacher only)

Same logic as the website modal (`SubjectNoteController`): PDF/DOC/DOCX notes per subject, optional multi-upload, optional apply-to-all streams.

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
1. GET /subject-notes/subjects
      → picker (subject + class + notes_count)
2. Teacher selects one → keep class_subjectID
3. GET /subject-notes?class_subjectID={id}
   or  GET /subjects/{classSubjectID}/notes
4. Upload / edit / delete / view / download
```

Without `class_subjectID`, list returns **422** `error_code: "subject_required"`.

Default `kind` is **`note`**. For Past Papers use `?kind=past_paper` or the `/past-papers` aliases.

---

## 2. Endpoints

All paths relative to `/api/v1/teacher`.

### 2.1 Select subject (picker)

`GET /subject-notes/subjects`  
Past Papers: `GET /past-papers/subjects` or `GET /subject-notes/subjects?kind=past_paper`

**200**

```json
{
  "success": true,
  "kind": "note",
  "message": "Select a subject to manage Notes",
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
      "notes_count": 2,
      "kind": "note"
    }
  ]
}
```

| Field | Use |
|---|---|
| `class_subjectID` | Required on later calls |
| `subject_name` + `class_label` | Picker row |
| `notes_count` | Badge for this kind in the selected academic year |

---

### 2.2 List notes for subject

`GET /subject-notes?class_subjectID={id}`  
Alias: `GET /subjects/{classSubjectID}/notes`  
Optional: `&kind=past_paper`

**200**

```json
{
  "success": true,
  "kind": "note",
  "class_subjectID": 318,
  "subject_name": "Biology",
  "apply_to_all_available": true,
  "streams_label": "Form 2 A, B",
  "streams": [
    { "class_subjectID": 318, "subclass_name": "A", "is_current": true }
  ],
  "notes": [
    {
      "noteID": 15,
      "title": "Chapter 1–3 summary",
      "kind": "note",
      "class_subjectID": 318,
      "original_filename": "bio_ch1.pdf",
      "mime_type": "application/pdf",
      "file_kind": "PDF",
      "file_size": 204800,
      "subject_name": "Biology",
      "teacher_name": "Asha Mwangi",
      "created_at": "07/12/2026 09:10",
      "view_url": "https://host/api/v1/teacher/subject-notes/15/view",
      "download_url": "https://host/api/v1/teacher/subject-notes/15/download",
      "can_manage": true
    }
  ]
}
```

`apply_to_all_available` — teacher teaches the same subject on more than one stream; upload may set `apply_to_all=1`.

| HTTP | Meaning |
|---|---|
| `422` | Subject not selected |
| `403` | Subject not taught by this teacher |

---

### 2.3 Upload (create)

`POST /subject-notes` · `multipart/form-data`  
Past Papers: `POST /past-papers` or add `kind=past_paper`

**Single file**

| Field | Required | Notes |
|---|---|---|
| `class_subjectID` | **yes** | From picker |
| `title` | yes | Topic / title |
| `file` | yes | pdf / doc / docx · max **50 MB** |
| `kind` | no | `note` (default) or `past_paper` |
| `apply_to_all` | no | `1` / `true` to copy to sibling streams |

**Multi file** (same as web “add another”)

| Field | Required |
|---|---|
| `class_subjectID` | yes |
| `titles[]` | yes (one per file) |
| `files[]` | yes |
| `kind` / `apply_to_all` | optional |

**200**

```json
{
  "success": true,
  "message": "Note saved successfully",
  "streams_label": "Form 2 - A",
  "note": { "noteID": 15, "title": "…", "view_url": "…", "…": "…" },
  "notes": [ { "noteID": 15, "…": "…" } ]
}
```

| HTTP | When |
|---|---|
| `403` | Not this teacher’s subject |
| `422` | Validation / no academic year / empty title |
| `500` | Upload failed |

---

### 2.4 Update

`POST /subject-notes/{noteID}` · `multipart/form-data`

| Field | Required |
|---|---|
| `title` | yes |
| `file` | no (replace only if sent) |

**200** `{ "success": true, "message": "Note updated successfully", "note": {…} }`

---

### 2.5 Delete

`DELETE /subject-notes/{noteID}`

**200** `{ "success": true, "message": "Note deleted successfully" }`

---

### 2.6 View / download

| Purpose | Endpoint |
|---|---|
| Inline | `GET /subject-notes/{noteID}/view` |
| Download | `GET /subject-notes/{noteID}/download` |

Binary file + Bearer token. Not JSON.

---

## 3. Past Papers

Full hand-off: **`docs/TEACHER_PAST_PAPERS_API.md`** (`/past-papers/*`, `kind` forced by path).

---

## 4. UI mapping

| Web | API |
|---|---|
| Subject card → Notes | `GET /subject-notes/subjects` then list |
| My notes list | `GET /subject-notes?class_subjectID=` |
| Upload + Save | `POST /subject-notes` |
| Apply to all streams | `apply_to_all=1` |
| Edit / Delete / View | update / delete / view_url |

---

## 5. Quick test

```bash
TOKEN='…'
BASE='http://192.168.100.113:5000/api/v1/teacher'

curl -s -H "Authorization: Bearer $TOKEN" "$BASE/subject-notes/subjects"

CS=318
curl -s -H "Authorization: Bearer $TOKEN" \
  "$BASE/subject-notes?class_subjectID=$CS"

curl -s -H "Authorization: Bearer $TOKEN" \
  -F "class_subjectID=$CS" -F "title=Chapter 1 notes" \
  -F "file=@/path/to/notes.pdf" \
  "$BASE/subject-notes"
```

Related: `docs/TEACHER_MOBILE_API.md` · Home Package: `docs/TEACHER_HOME_PACKAGE_API.md` · Parent: `docs/PARENT_MOBILE_API.md`.
