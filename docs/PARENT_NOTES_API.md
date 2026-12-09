# Parent Notes — Mobile API

Web UI: `http://{HOST}/parentNotes`  
Mobile base: `{HOST}/api/v1/parent`  
Auth: `Authorization: Bearer {token}` (parent only)

---

## 0. Headers

| Header | Value |
|---|---|
| `Authorization` | `Bearer <token>` |
| `Accept` | `application/json` |

Never send `parentID` / `schoolID`.

---

## 1. Flow (Child → Subject → View / Download)

```text
1. Select Child:
   GET /notes
      → children[] (studentID, full_name, class_label)

2. Select Subject (shows note count + teacher per subject):
   GET /notes/students/{studentID}/subjects
      → subjects[] (notes_count, subject_name, subject_code, teacher_name, unread_count)

3. View Subject's Notes:
   GET /notes/students/{studentID}/subjects/{classSubjectID}
      → notes[] (noteID, title, original_filename, file_kind, teacher_name, view_url, download_url)

4. Open / Save file:
   View inline:  GET /files/notes/{noteID}?inline=1
   Download:     GET /files/notes/{noteID}
```

*(All `/notes/*` endpoints automatically filter to `kind=note`.)*

---

## 2. Step 1 — Children List

`GET /notes`

```json
{
  "success": true,
  "data": {
    "children": [
      {
        "studentID": 8606,
        "full_name": "Christina Okello",
        "class_label": "FORM ONE - FORM ONE A"
      }
    ]
  }
}
```

---

## 3. Step 2 — Child's Subjects (with counts & teacher)

`GET /notes/students/{studentID}/subjects`

```json
{
  "success": true,
  "student": {
    "studentID": 8606,
    "full_name": "Christina Okello",
    "class_label": "FORM ONE FORM ONE A"
  },
  "subjects": [
    {
      "class_subjectID": 1576,
      "subject_name": "Biology",
      "subject_code": "BIO",
      "teacher_name": "Asha Mwangi",
      "notes_count": 0,
      "unread_count": 0
    },
    {
      "class_subjectID": 1573,
      "subject_name": "Mathematics",
      "subject_code": "MATH",
      "teacher_name": "Asha Mwangi",
      "notes_count": 1,
      "unread_count": 0
    }
  ]
}
```

---

## 4. Step 3 — Subject's Notes

`GET /notes/students/{studentID}/subjects/{classSubjectID}`

```json
{
  "success": true,
  "subject_name": "Mathematics",
  "notes": [
    {
      "noteID": 1,
      "title": "Algebra Basics",
      "kind": "note",
      "class_subjectID": 1573,
      "original_filename": "algebra_basics.pdf",
      "file_kind": "PDF",
      "file_size": 124500,
      "subject_name": "Mathematics",
      "teacher_name": "Asha Mwangi",
      "created_at": "09/12/2026 10:00",
      "view_url": "http://{HOST}/api/v1/parent/files/notes/1?inline=1",
      "download_url": "http://{HOST}/api/v1/parent/files/notes/1",
      "can_manage": false
    }
  ]
}
```

---

## 5. Step 4 — View / Download File

- **View inline:** `GET /files/notes/{noteID}?inline=1`
- **Download:** `GET /files/notes/{noteID}`

---

## 6. cURL

```bash
# Children
curl -s "http://192.168.100.113:5000/api/v1/parent/notes" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"

# Child subjects
curl -s "http://192.168.100.113:5000/api/v1/parent/notes/students/8606/subjects" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"

# Subject notes
curl -s "http://192.168.100.113:5000/api/v1/parent/notes/students/8606/subjects/1573" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"
```
